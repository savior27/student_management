<?php
require_once "includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_discipline'])) {
    $student_id = $_POST['student_id'];
    $date = $_POST['date'];
    $description = $_POST['description'];
    
    $stmt = $conn->prepare("INSERT INTO discipline (student_id, date, description) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $student_id, $date, $description);
    if ($stmt->execute()) {
        $msg = "Discipline record added successfully!";
    } else {
        $err = "Failed to add record.";
    }
}

// Fetch all students for the dropdown
$students_result = $conn->query("SELECT id, name, grade, section FROM students ORDER BY grade ASC, section ASC, name ASC");

// Fetch discipline history
$history_query = "SELECT d.id, d.date, d.description, s.name, s.grade, s.section 
                  FROM discipline d 
                  JOIN students s ON d.student_id = s.id 
                  ORDER BY d.date DESC";
$history_result = $conn->query($history_query);
?>

<div class="topbar">
    <h1>Discipline Management</h1>
</div>

<?php if (isset($msg)) echo "<div class='alert' style='background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>$msg</div>"; ?>
<?php if (isset($err)) echo "<div class='alert' style='background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>$err</div>"; ?>

<div class="card" style="margin-bottom: 20px;">
    <h2>Add Discipline Record</h2>
    <form method="post" action="discipline.php" class="inline-form mb-20">
        <select name="student_id" class="form-control" required style="flex: 1; min-width: 200px;">
            <option value="">Select Student</option>
            <?php while ($s = $students_result->fetch_assoc()): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?> (Grade <?= $s['grade'] ?><?= $s['section'] ?>)</option>
            <?php endwhile; ?>
        </select>
        <input type="date" name="date" class="form-control" required style="flex: 1; min-width: 150px;">
        <input type="text" name="description" class="form-control" placeholder="Description of Incident" required style="flex: 2; min-width: 250px;">
        <button type="submit" name="add_discipline" class="btn btn-primary">Add Record</button>
    </form>
</div>

<div class="card">
    <h2>Discipline History</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Student Name</th>
                    <th>Class</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($history_result->num_rows > 0): ?>
                    <?php while ($h = $history_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $h['date'] ?></td>
                            <td><?= htmlspecialchars($h['name']) ?></td>
                            <td><?= $h['grade'] ?><?= $h['section'] ?></td>
                            <td><?= htmlspecialchars($h['description']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">No discipline records found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
