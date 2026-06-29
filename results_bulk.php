<?php
require_once "includes/header.php";

$subjects=["Math","English","Biology","Chemistry","Physics","History","Geography","Civics","ICT","PE","Art","Amharic"];
$msg = "";
if(is_teacher()) {
    $sel_grade = get_assigned_grade();
    $sel_section = get_assigned_section();
} else {
    $sel_grade = $_GET['grade'] ?? '';
    $sel_section = $_GET['section'] ?? '';
}
$sel_sem = $_GET['semester'] ?? 'Semester 1';
$sel_year = $_GET['academic_year'] ?? '2023-2024';

// Check approval status
$is_approved = false;
if($sel_grade && $sel_section) {
    $stmt_chk = $conn->prepare("SELECT status FROM results_approvals WHERE grade=? AND section=? AND semester=? AND academic_year=?");
    $stmt_chk->bind_param("ssss", $sel_grade, $sel_section, $sel_sem, $sel_year);
    $stmt_chk->execute();
    $res_chk = $stmt_chk->get_result();
    if($res_chk->num_rows > 0 && $res_chk->fetch_assoc()['status'] === 'Approved') {
        $is_approved = true;
    }
}

if(isset($_POST['save_results']) || isset($_POST['approve_results'])){
    if(is_admin() || !$is_approved) {
        $post_sem = $_POST['semester'];
        $post_year = $_POST['academic_year'];
        foreach($_POST['scores'] as $student_id => $student_scores){
            foreach($subjects as $sub){
                if(isset($student_scores[$sub]) && $student_scores[$sub] !== ""){
                    $score = $student_scores[$sub];
                    $stmt = $conn->prepare("INSERT INTO results(student_id,subject,score,semester,academic_year) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE score=VALUES(score)");
                    $stmt->bind_param("isiss", $student_id, $sub, $score, $post_sem, $post_year);
                    $stmt->execute();
                }
            }
        }
        
        if(isset($_POST['approve_results']) && is_teacher()) {
            $user_id = $_SESSION['user_id'] ?? 0;
            $stmt_app = $conn->prepare("INSERT INTO results_approvals(grade, section, semester, academic_year, status, approved_by_id) VALUES(?,?,?,?,'Approved',?) ON DUPLICATE KEY UPDATE status='Approved', approved_by_id=VALUES(approved_by_id), approved_at=CURRENT_TIMESTAMP");
            $stmt_app->bind_param("ssssi", $sel_grade, $sel_section, $post_sem, $post_year, $user_id);
            $stmt_app->execute();
            $is_approved = true;
            $msg = "<div class='alert' style='background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>Results Approved and Submitted to Admin!</div>";
        } else {
            $msg = "<div class='alert' style='background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>Results saved successfully for $post_sem ($post_year)!</div>";
        }
    } else {
        $msg = "<div class='alert' style='background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>Cannot save. Results have already been approved.</div>";
    }
}

?>

<div class="topbar">
    <h1>Bulk Results Entry</h1>
</div>

<?= $msg ?>

<div class="card">
    <form method="get" class="inline-form mb-20">
        <select name="academic_year" class="form-control" required>
            <option value="2023-2024" <?= $sel_year=='2023-2024'?'selected':'' ?>>2023-2024</option>
            <option value="2024-2025" <?= $sel_year=='2024-2025'?'selected':'' ?>>2024-2025</option>
        </select>
        <select name="semester" class="form-control" required>
            <option value="Semester 1" <?= $sel_sem=='Semester 1'?'selected':'' ?>>Semester 1</option>
            <option value="Semester 2" <?= $sel_sem=='Semester 2'?'selected':'' ?>>Semester 2</option>
        </select>
        <?php if(is_teacher()): ?>
            <input type="text" class="form-control" value="Grade <?= get_assigned_grade() ?>" disabled>
            <input type="hidden" name="grade" value="<?= get_assigned_grade() ?>">
            <input type="text" class="form-control" value="Section <?= get_assigned_section() ?>" disabled>
            <input type="hidden" name="section" value="<?= get_assigned_section() ?>">
        <?php else: ?>
        <select name="grade" class="form-control" required>
            <option value="">Select Grade</option>
            <option value="9" <?= $sel_grade=='9'?'selected':'' ?>>Grade 9</option>
            <option value="10" <?= $sel_grade=='10'?'selected':'' ?>>Grade 10</option>
            <option value="11" <?= $sel_grade=='11'?'selected':'' ?>>Grade 11</option>
            <option value="12" <?= $sel_grade=='12'?'selected':'' ?>>Grade 12</option>
        </select>
        <select name="section" class="form-control" required>
            <option value="">Select Section</option>
            <option value="A" <?= $sel_section=='A'?'selected':'' ?>>A</option>
            <option value="B" <?= $sel_section=='B'?'selected':'' ?>>B</option>
            <option value="C" <?= $sel_section=='C'?'selected':'' ?>>C</option>
            <option value="D" <?= $sel_section=='D'?'selected':'' ?>>D</option>
            <option value="E" <?= $sel_section=='E'?'selected':'' ?>>E</option>
        </select>
        <?php endif; ?>
        <button type="submit" class="btn btn-secondary">Load Class</button>
    </form>
</div>

<?php if($sel_grade && $sel_section): ?>
    <?php
    $res = $conn->query("SELECT * FROM students WHERE grade='$sel_grade' AND section='$sel_section' ORDER BY name");
    if($res->num_rows > 0):
        
        // Pre-fetch all results for these students for the selected term
        $safe_sem = $conn->real_escape_string($sel_sem);
        $safe_year = $conn->real_escape_string($sel_year);
        $res_scores = $conn->query("SELECT r.student_id, r.subject, r.score FROM results r JOIN students s ON r.student_id=s.id WHERE s.grade='$sel_grade' AND s.section='$sel_section' AND r.semester='$safe_sem' AND r.academic_year='$safe_year'");
        $existing_scores = [];
        while($r = $res_scores->fetch_assoc()){
            $existing_scores[$r['student_id']][$r['subject']] = $r['score'];
        }
    ?>
    <div class="card">
        <h2>Enter Results for <?= $sel_grade.$sel_section ?> (<?= htmlspecialchars("$sel_sem, $sel_year") ?>)</h2>
        <?php if($is_approved): ?>
            <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.2); padding: 10px; border-radius: 8px; margin-bottom: 15px;">
                <i class="fa-solid fa-check-circle"></i> These results have been approved and are locked.
            </div>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="semester" value="<?= htmlspecialchars($sel_sem) ?>">
            <input type="hidden" name="academic_year" value="<?= htmlspecialchars($sel_year) ?>">
            <div class="table-wrapper mb-20" style="max-height: 60vh; overflow-y: auto;">
                <table>
                    <thead>
                        <tr>
                            <th style="position: sticky; left: 0; background: #0f172a; z-index: 2;">Student Name</th>
                            <?php foreach($subjects as $sub): ?>
                                <th><?= substr($sub, 0, 3) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($s = $res->fetch_assoc()): ?>
                        <tr>
                            <td style="position: sticky; left: 0; background: #1e293b; z-index: 1; border-right: 2px solid var(--border-color);">
                                <strong><?= htmlspecialchars($s['name']) ?></strong>
                            </td>
                            <?php foreach($subjects as $sub): 
                                $val = $existing_scores[$s['id']][$sub] ?? '';
                            ?>
                            <td>
                                <?php $disabled_attr = (is_teacher() && $is_approved) ? 'readonly style="background: rgba(0,0,0,0.2);"' : ''; ?>
                                <input type="number" name="scores[<?= $s['id'] ?>][<?= $sub ?>]" value="<?= $val ?>" class="form-control" style="width: 70px; padding: 5px;" <?= $disabled_attr ?>>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php if(!is_teacher() || !$is_approved): ?>
            <div style="display: flex; gap: 10px;">
                <button type="submit" name="save_results" class="btn btn-secondary">Save Draft</button>
                <?php if(is_teacher()): ?>
                    <button type="submit" name="approve_results" class="btn btn-primary" onclick="return confirm('Are you sure? Once approved, you cannot change these results.')">Approve & Submit to Admin</button>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </form>
    </div>
    <?php else: ?>
        <p>No students found in this section.</p>
    <?php endif; ?>
<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
