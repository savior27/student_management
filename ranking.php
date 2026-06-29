<?php
require_once "includes/header.php";

$sel_grade = $_GET['grade'] ?? '';
$sel_section = $_GET['section'] ?? '';

?>

<div class="topbar">
    <h1>Student Ranking</h1>
</div>

<div class="card">
    <form method="get" class="inline-form mb-20">
        <select name="grade" class="form-control" required>
            <option value="">Select Grade</option>
            <option value="9" <?= $sel_grade=='9'?'selected':'' ?>>Grade 9</option>
            <option value="10" <?= $sel_grade=='10'?'selected':'' ?>>Grade 10</option>
            <option value="11" <?= $sel_grade=='11'?'selected':'' ?>>Grade 11</option>
            <option value="12" <?= $sel_grade=='12'?'selected':'' ?>>Grade 12</option>
        </select>
        <select name="section" class="form-control">
            <option value="">All Sections (Grade Rank)</option>
            <option value="A" <?= $sel_section=='A'?'selected':'' ?>>A</option>
            <option value="B" <?= $sel_section=='B'?'selected':'' ?>>B</option>
            <option value="C" <?= $sel_section=='C'?'selected':'' ?>>C</option>
            <option value="D" <?= $sel_section=='D'?'selected':'' ?>>D</option>
            <option value="E" <?= $sel_section=='E'?'selected':'' ?>>E</option>
        </select>
        <button type="submit" class="btn btn-secondary">Get Ranking</button>
    </form>
</div>

<?php if($sel_grade): ?>
    <?php
    $query = "SELECT s.id, s.name, s.grade, s.section, s.photo, COALESCE(SUM(r.score), 0) as total_score
              FROM students s
              LEFT JOIN results r ON s.id = r.student_id
              WHERE s.grade='$sel_grade'";
    if($sel_section) {
        $query .= " AND s.section='$sel_section'";
    }
    $query .= " GROUP BY s.id ORDER BY total_score DESC";
    
    $res = $conn->query($query);
    $rank = 1;
    ?>
    <div class="card">
        <h2>Ranking for Grade <?= $sel_grade ?><?= $sel_section ? " Section $sel_section" : "" ?></h2>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Photo</th>
                        <th>Student Name</th>
                        <th>Class</th>
                        <th>Total Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($res->num_rows > 0): ?>
                        <?php while($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><strong>#<?= $rank++ ?></strong></td>
                            <td><img src="uploads/<?= $row['photo'] ?>" style="width:40px;height:40px;border-radius:50%;"></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= $row['grade'].$row['section'] ?></td>
                            <td><?= $row['total_score'] ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" style="text-align:center;">No students found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
