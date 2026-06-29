<?php
$conn = new mysqli("localhost", "root", "", "students_resultchecker");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// The existing unique key is likely on (student_id, subject) or just student_id
// Let's drop it and recreate it.
try {
    $conn->query("ALTER TABLE results DROP INDEX student_id");
} catch(Exception $e) {}

try {
    $conn->query("ALTER TABLE results DROP INDEX student_id_subject");
} catch(Exception $e) {}

try {
    $conn->query("ALTER TABLE results DROP INDEX unique_result");
} catch(Exception $e) {}

$q = "ALTER TABLE results ADD UNIQUE KEY unique_history (student_id, subject, semester, academic_year)";
if ($conn->query($q)) echo "Success KEY"; else echo "Error KEY: " . $conn->error;
?>
