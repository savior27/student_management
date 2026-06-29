<?php
require_once "auth.php";
require_once "includes/db.php";

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class and Section Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-graduation-cap"></i> <span>Limmu Shay</span>
        </div>
        <div style="padding: 10px 20px; font-size: 0.8rem; color: var(--text-muted); border-bottom: 1px solid var(--border-color); margin-bottom: 10px;">
            <?= htmlspecialchars($_SESSION['user_name'] ?? 'User') ?><br>
            <strong style="color: var(--primary-color);"><?= is_admin() ? 'Administrator' : 'Teacher ('.get_assigned_grade().get_assigned_section().')' ?></strong>
        </div>
        <ul class="nav-links">
            <?php if(is_admin()): ?>
            <li><a href="dashboard.php" class="<?= $current_page=='dashboard.php'?'active':'' ?>"><i class="fa-solid fa-house"></i> <span>Dashboard</span></a></li>
            <?php endif; ?>
            
            <li><a href="students.php" class="<?= $current_page=='students.php'?'active':'' ?>"><i class="fa-solid fa-user-graduate"></i> <span>Students</span></a></li>
            <li><a href="results_bulk.php" class="<?= $current_page=='results_bulk.php'?'active':'' ?>"><i class="fa-solid fa-chart-line"></i> <span>Results</span></a></li>
            
            <?php if(is_admin()): ?>
            <li><a href="teachers.php" class="<?= $current_page=='teachers.php'?'active':'' ?>"><i class="fa-solid fa-chalkboard-user"></i> <span>Teachers</span></a></li>
            <li><a href="classes.php" class="<?= $current_page=='classes.php'?'active':'' ?>"><i class="fa-solid fa-layer-group"></i> <span>Classes & Sections</span></a></li>
            <li><a href="attendance.php" class="<?= $current_page=='attendance.php'?'active':'' ?>"><i class="fa-solid fa-clipboard-user"></i> <span>Attendance</span></a></li>
            <li><a href="discipline.php" class="<?= $current_page=='discipline.php'?'active':'' ?>"><i class="fa-solid fa-scale-balanced"></i> <span>Discipline Management</span></a></li>
            <li><a href="graduation.php" class="<?= $current_page=='graduation.php'?'active':'' ?>"><i class="fa-solid fa-award"></i> <span>Graduation</span></a></li>
            <li><a href="reports.php" class="<?= $current_page=='reports.php'?'active':'' ?>"><i class="fa-solid fa-file-pdf"></i> <span>Reports</span></a></li>
            <li><a href="honor_roll.php" class="<?= $current_page=='honor_roll.php'?'active':'' ?>"><i class="fa-solid fa-medal"></i> <span>Honor Roll</span></a></li>
            <li><a href="users.php" class="<?= $current_page=='users.php'?'active':'' ?>"><i class="fa-solid fa-users-gear"></i> <span>Users & Roles</span></a></li>
            <li><a href="settings.php" class="<?= $current_page=='settings.php'?'active':'' ?>"><i class="fa-solid fa-gear"></i> <span>Settings</span></a></li>
            <?php endif; ?>
            
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span></a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
