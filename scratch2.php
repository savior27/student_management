<?php
$conn = new mysqli("localhost", "root", "", "students_resultchecker");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);
$q = "ALTER TABLE results ADD COLUMN academic_year VARCHAR(20) DEFAULT '2023-2024'";
if ($conn->query($q)) echo "Success AY"; else echo "Error AY: " . $conn->error;
?>
