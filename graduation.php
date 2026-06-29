<?php
require_once "includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['graduate_student'])) {
    $student_id = $_POST['student_id'];
    
    // Update student's grade to 'Graduated'
    // To accommodate this, we might just set grade to 'Graduated'. 
    // Since grade might be a string in the DB.
    $stmt = $conn->prepare("UPDATE students SET grade='Graduated' WHERE id=?");
    $stmt->bind_param("i", $student_id);
    if ($stmt->execute()) {
        $msg = "Student successfully graduated!";
    } else {
        $err = "Failed to graduate student.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['graduate_all'])) {
    $stmt = $conn->prepare("UPDATE students SET grade='Graduated' WHERE grade='12'");
    if ($stmt->execute()) {
        $msg = "All Grade 12 students successfully graduated!";
    } else {
        $err = "Failed to graduate students.";
    }
}

// Fetch Grade 12 students
$grade12_query = "SELECT * FROM students WHERE grade='12' ORDER BY section ASC, name ASC";
$grade12_result = $conn->query($grade12_query);

// Fetch already graduated students
$graduated_query = "SELECT * FROM students WHERE grade='Graduated' ORDER BY name ASC";
$graduated_result = $conn->query($graduated_query);
?>

<div class="topbar">
    <h1>Graduation Management</h1>
</div>

<?php if (isset($msg)) echo "<div class='alert' style='background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>$msg</div>"; ?>
<?php if (isset($err)) echo "<div class='alert' style='background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>$err</div>"; ?>

<div class="card" style="margin-bottom: 20px;">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Current Grade 12 Students</h2>
        <form method="post" action="graduation.php" onsubmit="return confirm('Are you sure you want to graduate ALL Grade 12 students?');">
            <button type="submit" name="graduate_all" class="btn btn-primary" style="background-color: #28a745;">Graduate All Grade 12</button>
        </form>
    </div>
    <div class="table-wrapper" style="margin-top: 15px;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Section</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($grade12_result->num_rows > 0): ?>
                    <?php while ($s = $grade12_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $s['id'] ?></td>
                            <td><?= htmlspecialchars($s['name']) ?></td>
                            <td><?= $s['section'] ?></td>
                            <td>
                                <form method="post" action="graduation.php" style="display:inline;" onsubmit="return confirm('Graduate <?= htmlspecialchars($s['name']) ?>?');">
                                    <input type="hidden" name="student_id" value="<?= $s['id'] ?>">
                                    <button type="submit" name="graduate_student" class="btn btn-primary" style="padding: 5px 10px; font-size: 12px; background-color: #28a745;">Graduate</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">No Grade 12 students found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h2>Graduated Alumni</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Previous Section</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($graduated_result->num_rows > 0): ?>
                    <?php while ($s = $graduated_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $s['id'] ?></td>
                            <td><?= htmlspecialchars($s['name']) ?></td>
                            <td><?= $s['section'] ?></td>
                            <td>
                                <a href="certificate.php?id=<?= $s['id'] ?>" target="_blank" class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;"><i class="fa-solid fa-file-certificate"></i> View Certificate</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">No graduated students yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
