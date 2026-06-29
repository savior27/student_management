<?php
require_once "includes/header.php";

$name = $_GET['name'] ?? '';
$grade = $_GET['grade'] ?? '';
$sel_sem = $_GET['semester'] ?? 'Semester 1';
$sel_year = $_GET['academic_year'] ?? '2023-2024';

$stmt = $conn->prepare("SELECT * FROM students WHERE name=? AND grade=?");
$stmt->bind_param("ss", $name, $grade);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

// Helper for Grading
function getLetterGrade($mark) {
    if($mark >= 90) return 'A';
    if($mark >= 80) return 'A-';
    if($mark >= 70) return 'B+';
    if($mark >= 60) return 'B';
    if($mark >= 50) return 'B-';
    return 'Failed';
}

// Helper for Competition Ranking
function getCompetitionRank($conn, $student_id, $grade, $section = null, $semester, $year) {
    $safe_grade = $conn->real_escape_string($grade);
    $safe_sem = $conn->real_escape_string($semester);
    $safe_year = $conn->real_escape_string($year);
    
    $query = "SELECT s.id, COALESCE(AVG(r.score), 0) as avg_score 
              FROM students s 
              LEFT JOIN results r ON s.id = r.student_id AND r.semester='$safe_sem' AND r.academic_year='$safe_year'
              WHERE s.grade='$safe_grade'";
    if ($section) {
        $safe_section = $conn->real_escape_string($section);
        $query .= " AND s.section='$safe_section'";
    }
    $query .= " GROUP BY s.id ORDER BY avg_score DESC";
    
    $res = $conn->query($query);
    $rank = 1;
    $actual_rank = 1;
    $prev_score = -1;
    $total_students = $res->num_rows;
    $student_rank = "-";
    
    while($row = $res->fetch_assoc()) {
        $curr_score = round($row['avg_score'], 2);
        if ($curr_score != $prev_score && $prev_score != -1) {
            $actual_rank = $rank;
        }
        if ($row['id'] == $student_id) {
            $student_rank = $actual_rank;
        }
        $prev_score = $curr_score;
        $rank++;
    }
    return [$student_rank, $total_students];
}

$school_name = "My School";
$res_school = $conn->query("SELECT setting_value FROM settings WHERE setting_key='school_name'");
if ($res_school && $res_school->num_rows > 0) {
    $school_name = $res_school->fetch_assoc()['setting_value'];
}
?>

<style>
/* Print Styles for Report Card */
@media print {
    body { background: #fff !important; }
    .sidebar, .topbar, .btn, .filter-form { display: none !important; }
    .main-content { margin: 0 !important; padding: 0 !important; }
    .report-card { box-shadow: none !important; border: 2px solid #333 !important; border-radius: 0 !important; }
}

.report-card { background: var(--card-bg); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); border: 1px solid var(--card-border); border-radius: 12px; box-shadow: var(--shadow-lg); padding: 40px; max-width: 900px; margin: 0 auto; color: var(--text-main); position: relative; }
.rc-header { text-align: center; border-bottom: 3px double #ccc; padding-bottom: 20px; margin-bottom: 30px; position: relative; }
.rc-header h1 { margin: 0; font-size: 2.2rem; color: var(--text-main); text-transform: uppercase; letter-spacing: 2px; }
.rc-header h3 { margin: 5px 0 0 0; color: var(--text-muted); font-weight: 500; }
.qr-code { position: absolute; top: 0; right: 0; }
.rc-student-info { display: flex; justify-content: space-between; margin-bottom: 30px; }
.rc-student-details { flex: 1; font-size: 1.1rem; line-height: 1.8; }
.rc-student-photo img { width: 120px; height: 120px; border-radius: 10px; border: 3px solid #e2e8f0; object-fit: cover; }
.rc-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
.rc-table th, .rc-table td { border: 1px solid var(--border-color); padding: 12px 15px; text-align: center; }
.rc-table th { background: rgba(15, 23, 42, 0.8); color: var(--text-muted); font-weight: bold; text-transform: uppercase; font-size: 0.9rem; }
.rc-table td.subject-name { text-align: left; font-weight: 600; }
.rc-summary-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px; }
.rc-box { border: 1px solid var(--border-color); border-radius: 8px; padding: 15px; background: rgba(30, 41, 59, 0.5); }
.rc-box h4 { margin: 0 0 10px 0; color: var(--text-muted); font-size: 0.9rem; text-transform: uppercase; border-bottom: 1px solid var(--border-color); padding-bottom: 5px; }
.rc-footer { display: flex; justify-content: space-between; margin-top: 50px; padding-top: 20px; border-top: 1px solid #cbd5e1; }
.rc-signature { text-align: center; width: 250px; }
.rc-signature-line { border-bottom: 1px solid var(--border-color); height: 40px; margin-bottom: 5px; }
.filter-form { background: var(--card-bg); border: 1px solid var(--card-border); padding: 15px; border-radius: 8px; margin-bottom: 20px; box-shadow: var(--shadow-sm); display: flex; gap: 10px; align-items: center; justify-content: center; flex-wrap: wrap; }
</style>

<div class="topbar">
    <h1>Student Result</h1>
    <?php if($student): ?>
    <button onclick="window.print()" class="btn btn-primary"><i class="fa-solid fa-print"></i> Print Report Card</button>
    <?php endif; ?>
</div>

<?php if($student): ?>
    <form method="get" class="filter-form">
        <input type="hidden" name="name" value="<?= htmlspecialchars($name) ?>">
        <input type="hidden" name="grade" value="<?= htmlspecialchars($grade) ?>">
        <select name="academic_year" class="form-control">
            <option value="2023-2024" <?= $sel_year=='2023-2024'?'selected':'' ?>>2023-2024</option>
            <option value="2024-2025" <?= $sel_year=='2024-2025'?'selected':'' ?>>2024-2025</option>
        </select>
        <select name="semester" class="form-control">
            <option value="Semester 1" <?= $sel_sem=='Semester 1'?'selected':'' ?>>Semester 1</option>
            <option value="Semester 2" <?= $sel_sem=='Semester 2'?'selected':'' ?>>Semester 2</option>
        </select>
        <button type="submit" class="btn btn-secondary">View History</button>
    </form>

    <?php
    // Fetch Results
    $safe_sem = $conn->real_escape_string($sel_sem);
    $safe_year = $conn->real_escape_string($sel_year);
    $res = $conn->query("SELECT subject, score FROM results WHERE student_id=".$student['id']." AND semester='$safe_sem' AND academic_year='$safe_year'");
    $subjects = [];
    $total_marks = 0;
    $highest_score = -1;
    $lowest_score = 101;
    $best_subject = '-';
    $weakest_subject = '-';
    $needs_improvement = [];

    while($r = $res->fetch_assoc()){
        $score = (float)$r['score'];
        $subjects[] = ['name' => $r['subject'], 'score' => $score];
        $total_marks += $score;
        
        if($score > $highest_score) { $highest_score = $score; $best_subject = $r['subject']; }
        if($score < $lowest_score) { $lowest_score = $score; $weakest_subject = $r['subject']; }
        if($score < 60) { $needs_improvement[] = $r['subject']; }
    }

    $num_subjects = count($subjects);
    $average = $num_subjects > 0 ? ($total_marks / $num_subjects) : 0;
    $average_fmt = number_format($average, 2);
    $overall_grade = getLetterGrade($average);
    $pass_fail = $average >= 50 ? 'Passed' : 'Failed';
    $pf_color = $average >= 50 ? 'green' : 'red';

    // Rankings
    list($class_rank, $class_total) = getCompetitionRank($conn, $student['id'], $student['grade'], $student['section'], $sel_sem, $sel_year);
    list($grade_rank, $grade_total) = getCompetitionRank($conn, $student['id'], $student['grade'], null, $sel_sem, $sel_year);
    
    // QR Code URL
    $qr_data = urlencode("Student ID: {$student['id']} | Name: {$student['name']} | Avg: {$average_fmt}% | $sel_sem $sel_year");
    $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=" . $qr_data;
    ?>

    <div class="report-card">
        <div class="rc-header">
            <h1><?= htmlspecialchars($school_name) ?></h1>
            <h3>Official Student Report Card</h3>
            <div class="qr-code">
                <img src="<?= $qr_url ?>" alt="Verification QR Code" title="Scan to verify">
            </div>
        </div>

        <div class="rc-student-info">
            <div class="rc-student-details">
                <strong>Student ID:</strong> <?= htmlspecialchars($student['id']) ?><br>
                <strong>Full Name:</strong> <?= htmlspecialchars($student['name']) ?><br>
                <strong>Gender:</strong> <?= htmlspecialchars($student['gender'] ?? 'N/A') ?><br>
                <strong>Grade Level:</strong> <?= htmlspecialchars($student['grade']) ?><br>
                <strong>Section:</strong> <?= htmlspecialchars($student['section']) ?><br>
                <strong>Academic Term:</strong> <?= htmlspecialchars("$sel_sem, $sel_year") ?>
            </div>
            <div class="rc-student-photo">
                <img src="uploads/<?= $student['photo'] ?>" alt="Student Photo">
            </div>
        </div>

        <table class="rc-table">
            <thead>
                <tr>
                    <th class="subject-name">Subject</th>
                    <th>Marks</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php if($num_subjects > 0): ?>
                    <?php foreach($subjects as $sub): ?>
                    <tr>
                        <td class="subject-name"><?= htmlspecialchars($sub['name']) ?></td>
                        <td><?= $sub['score'] ?></td>
                        <td><?= getLetterGrade($sub['score']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="3">No results entered for this student in this term.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="rc-summary-grid">
            <div class="rc-box">
                <h4>Academic Summary</h4>
                <strong>Total Marks:</strong> <?= $total_marks ?><br>
                <strong>Average Mark:</strong> <?= $average_fmt ?>%<br>
                <strong>Final Grade:</strong> <strong><?= $overall_grade ?></strong><br>
                <strong>Status:</strong> <span style="color: <?= $pf_color ?>; font-weight: bold; text-transform: uppercase;"><?= $pass_fail ?></span>
            </div>
            <div class="rc-box">
                <h4>Rankings</h4>
                <strong>Class Rank:</strong> <?= $class_rank ?> / <?= $class_total ?><br>
                <strong>Overall Grade Rank:</strong> <?= $grade_rank ?> / <?= $grade_total ?><br>
            </div>
            <div class="rc-box">
                <h4>Performance Analysis</h4>
                <strong>Best Subject:</strong> <?= htmlspecialchars($best_subject) ?> (<?= $highest_score ?>)<br>
                <strong>Weakest Subject:</strong> <?= htmlspecialchars($weakest_subject) ?> (<?= $lowest_score ?>)<br>
            </div>
            <div class="rc-box">
                <h4>Improvement Recommendation</h4>
                <?php if(empty($needs_improvement)): ?>
                    <span style="color: green; font-weight: bold;">Excellent Performance!</span> All subjects are above 60.
                <?php else: ?>
                    <span style="color: red;">Needs Improvement in:</span><br>
                    <ul style="margin: 5px 0 0 20px; padding: 0;">
                        <?php foreach($needs_improvement as $ni): ?>
                            <li><?= htmlspecialchars($ni) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="rc-footer">
            <div>
                <strong>Date Generated:</strong><br>
                <?= date('F j, Y, g:i a') ?>
            </div>
            <div class="rc-signature">
                <div class="rc-signature-line"></div>
                <strong>Principal's Signature</strong>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="card" style="text-align: center; max-width: 500px; margin: 0 auto;">
        <p style="color: red; font-size: 1.2rem;">No student found with the provided name and grade.</p>
        <a href="search.php" class="btn btn-secondary mt-20">Go Back to Search</a>
    </div>
<?php endif; ?>

<?php require_once "includes/footer.php"; ?>