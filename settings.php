<?php
require_once "includes/header.php";

// Ensure settings table exists
$conn->query("CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value VARCHAR(255)
)");

// Initialize default settings if not exists
$conn->query("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES ('school_name', 'My School Name')");
$conn->query("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES ('academic_year', '2026-2027')");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_settings'])) {
    $school_name = $_POST['school_name'];
    $academic_year = $_POST['academic_year'];
    
    $stmt1 = $conn->prepare("UPDATE settings SET setting_value=? WHERE setting_key='school_name'");
    $stmt1->bind_param("s", $school_name);
    $stmt1->execute();

    $stmt2 = $conn->prepare("UPDATE settings SET setting_value=? WHERE setting_key='academic_year'");
    $stmt2->bind_param("s", $academic_year);
    $stmt2->execute();
    
    $msg = "Settings updated successfully!";
}

// Fetch current settings
$res = $conn->query("SELECT * FROM settings");
$settings = [];
while ($row = $res->fetch_assoc()) {
    $settings[$row['setting_key']] = $row['setting_value'];
}
?>

<div class="topbar">
    <h1>System Settings</h1>
</div>

<?php if (isset($msg)) echo "<div class='alert' style='background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>$msg</div>"; ?>
<?php if (isset($err)) echo "<div class='alert' style='background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;'>$err</div>"; ?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2>General Settings</h2>
    <form method="post" action="settings.php">
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">School Name</label>
            <input type="text" name="school_name" class="form-control" value="<?= htmlspecialchars($settings['school_name'] ?? '') ?>" required>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; font-weight: bold; margin-bottom: 5px;">Academic Year</label>
            <input type="text" name="academic_year" class="form-control" value="<?= htmlspecialchars($settings['academic_year'] ?? '') ?>" required>
        </div>
        
        <button type="submit" name="save_settings" class="btn btn-primary" style="width: 100%;">Save Changes</button>
    </form>
</div>

<?php require_once "includes/footer.php"; ?>
