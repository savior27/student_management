<?php
require_once "includes/header.php";

$query = "SELECT grade, section, 
          COUNT(*) as total,
          SUM(CASE WHEN gender='Male' THEN 1 ELSE 0 END) as male,
          SUM(CASE WHEN gender='Female' THEN 1 ELSE 0 END) as female
          FROM students 
          GROUP BY grade, section 
          ORDER BY grade, section";
$res = $conn->query($query);
?>

<div class="topbar">
    <h1>Class & Section Statistics</h1>
</div>

<div class="card">
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Class (Grade + Section)</th>
                    <th>Total Students</th>
                    <th>Male Students</th>
                    <th>Female Students</th>
                </tr>
            </thead>
            <tbody>
                <?php if($res->num_rows > 0): ?>
                    <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><strong><?= $row['grade'].$row['section'] ?></strong></td>
                        <td><?= $row['total'] ?></td>
                        <td><?= $row['male'] ?></td>
                        <td><?= $row['female'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;">No data available</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
