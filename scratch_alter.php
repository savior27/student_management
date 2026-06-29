<?php
$conn = new mysqli("localhost", "root", "", "students_resultchecker");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$queries = [
    "ALTER TABLE results ADD COLUMN academic_year VARCHAR(20) DEFAULT '2023-2024'"
];

foreach ($queries as $q) {
    try {
        if ($conn->query($q)) {
            echo "Success: $q\n";
        } else {
            echo "Error: " . $conn->error . "\n";
        }
    } catch (Exception $e) {
        echo "Exception: " . $e->getMessage() . "\n";
    }
}
echo "Done.";
?>
