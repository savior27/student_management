<?php
$conn = new mysqli("localhost", "root", "", "students_resultchecker");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Rename admin table to users
$conn->query("RENAME TABLE admin TO users");

// Add columns to users
$conn->query("ALTER TABLE users ADD COLUMN role VARCHAR(20) DEFAULT 'admin'");
$conn->query("ALTER TABLE users ADD COLUMN name VARCHAR(100) NULL");
$conn->query("ALTER TABLE users ADD COLUMN assigned_grade VARCHAR(10) NULL");
$conn->query("ALTER TABLE users ADD COLUMN assigned_section VARCHAR(10) NULL");

// Update existing admin user
$conn->query("UPDATE users SET role='admin', name='Administrator' WHERE username='admin'");

// Create results_approvals table
$sql = "CREATE TABLE IF NOT EXISTS results_approvals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    grade VARCHAR(10) NOT NULL,
    section VARCHAR(10) NOT NULL,
    semester VARCHAR(20) NOT NULL,
    academic_year VARCHAR(20) NOT NULL,
    status VARCHAR(20) DEFAULT 'Approved',
    approved_by_id INT NULL,
    approved_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY class_term (grade, section, semester, academic_year)
)";
$conn->query($sql);

echo "Database upgraded successfully!";
?>
