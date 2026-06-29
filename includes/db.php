<?php
$conn = new mysqli('localhost','root','','students_resultchecker');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
