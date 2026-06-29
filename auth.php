<?php
session_start();

// Fallback for old sessions
if(isset($_SESSION['admin_logged_in']) && !isset($_SESSION['user_role'])) {
    $_SESSION['user_role'] = 'admin';
}

if(!isset($_SESSION['user_role']) && !isset($_SESSION['teacher_logged_in']) && !isset($_SESSION['admin_logged_in'])){
    header("Location: login.php");
    exit;
}

function is_admin() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') || isset($_SESSION['admin_logged_in']);
}

function is_teacher() {
    return (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'teacher') || isset($_SESSION['teacher_logged_in']);
}

function get_assigned_grade() {
    return $_SESSION['assigned_grade'] ?? '';
}

function get_assigned_section() {
    return $_SESSION['assigned_section'] ?? '';
}

function require_admin() {
    if(!is_admin()) {
        header("Location: students.php");
        exit;
    }
}
?>