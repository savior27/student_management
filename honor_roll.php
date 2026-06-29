<?php
require_once "includes/header.php";

$sel_sem = $_GET['semester'] ?? 'Semester 1';
$sel_year = $_GET['academic_year'] ?? '2023-2024';
$sel_grade = $_GET['grade'] ?? '';

$safe_sem = $conn->real_escape_string($sel_sem);
$safe_year = $conn->real_escape_string($sel_year);

$query = "SELECT s.id, s.name, s.grade, s.section, s.gender, s.photo, COALESCE(AVG(r.score), 0) as avg_score
          FROM students s
          JOIN results r ON s.id = r.student_id AND r.semester='$safe_sem' AND r.academic_year='$safe_year'
          WHERE s.grade != 'Graduated' ";

if ($sel_grade) {
    $safe_grade = $conn->real_escape_string($sel_grade);
    $query .= " AND s.grade='$safe_grade' ";
}

$query .= " GROUP BY s.id HAVING avg_score >= 90 ORDER BY avg_score DESC";

$res = $conn->query($query);
$honor_roll = [];
if($res){
    while($row = $res->fetch_assoc()){
        $honor_roll[] = $row;
    }
}
?>

<div class="topbar">
    <h1>Honor Roll - Academic Excellence</h1>
</div>

<div class="card mb-20">
    <form method="get" class="inline-form mb-20">
        <select name="academic_year" class="form-control" onchange="this.form.submit()">
            <option value="2023-2024" <?= $sel_year=='2023-2024'?'selected':'' ?>>2023-2024</option>
            <option value="2024-2025" <?= $sel_year=='2024-2025'?'selected':'' ?>>2024-2025</option>
        </select>
        <select name="semester" class="form-control" onchange="this.form.submit()">
            <option value="Semester 1" <?= $sel_sem=='Semester 1'?'selected':'' ?>>Semester 1</option>
            <option value="Semester 2" <?= $sel_sem=='Semester 2'?'selected':'' ?>>Semester 2</option>
        </select>
        <select name="grade" class="form-control" onchange="this.form.submit()">
            <option value="">All Grades</option>
            <option value="9" <?= $sel_grade=='9'?'selected':'' ?>>Grade 9</option>
            <option value="10" <?= $sel_grade=='10'?'selected':'' ?>>Grade 10</option>
            <option value="11" <?= $sel_grade=='11'?'selected':'' ?>>Grade 11</option>
            <option value="12" <?= $sel_grade=='12'?'selected':'' ?>>Grade 12</option>
        </select>
        <button type="button" onclick="window.print()" class="btn btn-primary ml-auto"><i class="fa-solid fa-print"></i> Print Honor Roll</button>
    </form>
</div>

<div class="card">
    <h2 style="text-align: center; color: #1e293b; margin-bottom: 20px;">
        <i class="fa-solid fa-medal" style="color: gold;"></i> Academic Excellence List (>= 90%)
    </h2>
    
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Photo</th>
                    <th>Student Name</th>
                    <th>Grade & Section</th>
                    <th>Average Score</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($honor_roll) > 0): ?>
                    <?php $rank = 1; foreach($honor_roll as $student): ?>
                    <tr>
                        <td style="font-weight: bold; color: #64748b;">#<?= $rank++ ?></td>
                        <td>
                            <?php if($student['photo']): ?>
                                <img src="uploads/<?= $student['photo'] ?>" alt="Photo" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                            <?php else: ?>
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: #e2e8f0; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: #64748b;">N/A</div>
                            <?php endif; ?>
                        </td>
                        <td style="font-weight: bold; font-size: 1.1rem; color: #1e293b;">
                            <?= htmlspecialchars($student['name']) ?>
                        </td>
                        <td><?= htmlspecialchars($student['grade'] . $student['section']) ?></td>
                        <td>
                            <span style="background: #10b981; color: white; padding: 5px 10px; border-radius: 15px; font-weight: bold;">
                                <?= number_format($student['avg_score'], 2) ?>%
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 20px; color: #64748b;">
                            No students found with an average of 90% or higher for the selected criteria.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
