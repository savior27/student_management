<?php
require_once "includes/header.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_teacher'])) {
    $name = $_POST['name'];
    $subject = $_POST['subject'];
    $phone = $_POST['phone'];
    
    $stmt = $conn->prepare("INSERT INTO teachers (name, subject, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $subject, $phone);
    if ($stmt->execute()) {
        $msg = "Teacher added successfully!";
    } else {
        $err = "Failed to add teacher.";
    }
}

// Fetch all teachers
$teachers_query = "SELECT * FROM teachers ORDER BY name ASC";
$teachers_result = $conn->query($teachers_query);
?>

<div class="topbar">
    <h1>Teachers Management</h1>
</div>

<?php if (isset($msg)) echo "<div class='alert' style='background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>$msg</div>"; ?>
<?php if (isset($err)) echo "<div class='alert' style='background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>$err</div>"; ?>

<div class="card" style="margin-bottom: 20px;">
    <h2>Add New Teacher</h2>
    <form method="post" action="teachers.php" class="inline-form mb-20">
        <input type="text" name="name" class="form-control" placeholder="Full Name" required style="flex: 1; min-width: 200px;">
        <input type="text" name="subject" class="form-control" placeholder="Main Subject (e.g. Math)" required style="flex: 1; min-width: 150px;">
        <input type="text" name="phone" class="form-control" placeholder="Phone Number" style="flex: 1; min-width: 150px;">
        <button type="submit" name="add_teacher" class="btn btn-primary">Add Teacher</button>
    </form>
</div>

<div class="card">
    <h2>All Teachers</h2>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Subject</th>
                    <th>Phone</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($teachers_result->num_rows > 0): ?>
                    <?php while ($t = $teachers_result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><?= htmlspecialchars($t['name']) ?></td>
                            <td><?= htmlspecialchars($t['subject']) ?></td>
                            <td><?= htmlspecialchars($t['phone']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center;">No teachers found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
