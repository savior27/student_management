<?php
$conn = new mysqli('localhost','root','','students_resultchecker');
$res = $conn->query('SHOW TABLES');
while($row = $res->fetch_row()) {
    echo "Table: ".$row[0]."\n";
    $res2 = $conn->query('DESCRIBE '.$row[0]);
    while($col = $res2->fetch_assoc()) {
        echo "  - ".$col['Field']." (".$col['Type'].")\n";
    }
}
?>
