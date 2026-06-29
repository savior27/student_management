<?php
require_once "includes/header.php";

// Ensure teacher_attendance table exists
$conn->query("CREATE TABLE IF NOT EXISTS teacher_attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    date DATE NOT NULL,
    status ENUM('Present','Absent','Late') NOT NULL,
    UNIQUE KEY(teacher_id, date)
)");

$msg = "";
$search_name = $_GET['search_name'] ?? '';
$sel_date = $_GET['date'] ?? date('Y-m-d');

if(isset($_POST['save_attendance'])){
    $date = $_POST['date'];
    foreach($_POST['status'] as $teacher_id => $status){
        $stmt = $conn->prepare("INSERT INTO teacher_attendance (teacher_id, date, status) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status=VALUES(status)");
        $stmt->bind_param("iss", $teacher_id, $date, $status);
        $stmt->execute();
    }
    $msg = "<div class='alert' style='background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>Teacher attendance saved successfully for $date!</div>";
}
?>

<div class="topbar">
    <h1>Teacher Attendance Management</h1>
</div>

<?= $msg ?>

<div class="card">
    <form method="get" class="inline-form mb-20">
        <div style="flex: 1; min-width: 250px;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Search by Teacher Name:</label>
            <input type="text" name="search_name" class="form-control" placeholder="Leave empty to show all" value="<?= htmlspecialchars($search_name) ?>">
        </div>
        <div style="flex: 1; min-width: 200px;">
            <label style="font-weight: 600; display: block; margin-bottom: 5px;">Select Date:</label>
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($sel_date) ?>" required>
        </div>
        <div style="display: flex; align-items: flex-end; padding-bottom: 2px;">
            <button type="submit" class="btn btn-secondary" style="height: 44px;"><i class="fa-solid fa-search"></i> Search Teachers</button>
        </div>
    </form>
</div>

<?php
// Query to fetch teachers based on search
$query = "SELECT * FROM teachers";
if(!empty($search_name)) {
    $safe_search = $conn->real_escape_string($search_name);
    $query .= " WHERE name LIKE '%$safe_search%'";
}
$query .= " ORDER BY name ASC";

$res = $conn->query($query);

if($res->num_rows > 0):
    // Fetch existing attendance for this date
    $att_query = $conn->query("SELECT teacher_id, status FROM teacher_attendance WHERE date='$sel_date'");
    $existing = [];
    while($row = $att_query->fetch_assoc()){
        $existing[$row['teacher_id']] = $row['status'];
    }
?>
<div class="card">
    <h2>Mark Attendance for <?= htmlspecialchars($sel_date) ?></h2>
    <form method="post">
        <input type="hidden" name="date" value="<?= htmlspecialchars($sel_date) ?>">
        <div class="table-wrapper mb-20">
            <table>
                <thead>
                    <tr>
                        <th>Teacher Name</th>
                        <th>Subject</th>
                        <th>Phone</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($t = $res->fetch_assoc()): 
                        $curr_status = $existing[$t['id']] ?? 'Present';
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($t['name']) ?></strong></td>
                        <td><?= htmlspecialchars($t['subject']) ?></td>
                        <td><?= htmlspecialchars($t['phone']) ?></td>
                        <td>
                            <select name="status[<?= $t['id'] ?>]" class="form-control" style="width: auto;">
                                <option value="Present" <?= $curr_status=='Present'?'selected':'' ?>>Present</option>
                                <option value="Absent" <?= $curr_status=='Absent'?'selected':'' ?>>Absent</option>
                            </select>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <button type="submit" name="save_attendance" class="btn btn-primary"><i class="fa-solid fa-save"></i> Save Attendance</button>
    </form>
</div>
<?php else: ?>
    <div class="card">
        <p style="text-align: center; color: var(--text-muted);">No teachers found matching your search.</p>
    </div>
<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
