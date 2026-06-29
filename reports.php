<?php
require_once "includes/header.php";

$sel_type = $_GET['type'] ?? 'grade';
$sel_grade = $_GET['grade'] ?? '';
$sel_section = $_GET['section'] ?? '';

?>
<style>
@media print {
    .sidebar, .topbar, form, .btn { display: none !important; }
    .main-content { margin-left: 0 !important; padding: 0 !important; }
    .card { box-shadow: none !important; border: none !important; }
    body { background: #fff !important; }
}
.stat-box {
    background: rgba(30, 41, 59, 0.5); /* Slate 800 with opacity */
    border: 1px solid var(--border-color);
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    margin-bottom: 20px;
}
.stat-box h3 { margin: 0 0 10px 0; color: var(--text-muted); font-size: 1rem; text-transform: uppercase; }
.stat-box .value { font-size: 2rem; font-weight: bold; color: var(--primary-color); }
</style>

<div class="topbar">
    <h1>Reports & Statistics</h1>
</div>

<div class="card">
    <form method="get" class="inline-form mb-20">
        <select name="type" class="form-control" onchange="this.form.submit()" style="min-width: 200px;">
            <option value="grade" <?= $sel_type=='grade'?'selected':'' ?>>Grade Report</option>
            <option value="section" <?= $sel_type=='section'?'selected':'' ?>>Section Report</option>
            <option value="top_students" <?= $sel_type=='top_students'?'selected':'' ?>>Top Students Report</option>
            <option value="statistics" <?= $sel_type=='statistics'?'selected':'' ?>>School Statistics Dashboard</option>
        </select>
        
        <?php if($sel_type == 'grade' || $sel_type == 'section'): ?>
            <select name="grade" class="form-control" required>
                <option value="">Select Grade</option>
                <option value="9" <?= $sel_grade=='9'?'selected':'' ?>>Grade 9</option>
                <option value="10" <?= $sel_grade=='10'?'selected':'' ?>>Grade 10</option>
                <option value="11" <?= $sel_grade=='11'?'selected':'' ?>>Grade 11</option>
                <option value="12" <?= $sel_grade=='12'?'selected':'' ?>>Grade 12</option>
            </select>
        <?php endif; ?>
        
        <?php if($sel_type == 'section'): ?>
            <select name="section" class="form-control" required>
                <option value="">Select Section</option>
                <option value="A" <?= $sel_section=='A'?'selected':'' ?>>A</option>
                <option value="B" <?= $sel_section=='B'?'selected':'' ?>>B</option>
                <option value="C" <?= $sel_section=='C'?'selected':'' ?>>C</option>
                <option value="D" <?= $sel_section=='D'?'selected':'' ?>>D</option>
                <option value="E" <?= $sel_section=='E'?'selected':'' ?>>E</option>
            </select>
        <?php endif; ?>
        
        <button type="submit" class="btn btn-secondary">Generate Report</button>
    </form>
</div>

<?php 
// ---------------------------------------------------------
// GRADE OR SECTION REPORT
// ---------------------------------------------------------
if(($sel_type=='grade' || $sel_type=='section') && $sel_grade): 
    $query = "SELECT s.id, s.name, s.grade, s.section, s.gender, COALESCE(SUM(r.score), 0) as total_score, COALESCE(AVG(r.score), 0) as avg_score
              FROM students s
              LEFT JOIN results r ON s.id = r.student_id
              WHERE s.grade='$sel_grade'";
    if($sel_type=='section' && $sel_section) {
        $query .= " AND s.section='$sel_section'";
        $title = "Section Report - Grade $sel_grade$sel_section";
    } else {
        $title = "Grade Report - Grade $sel_grade";
    }
    $query .= " GROUP BY s.id ORDER BY s.section, s.name";
    $res = $conn->query($query);
    
    // Compute Averages
    $all_students = [];
    $sum_avg = 0;
    $passed = 0;
    $failed = 0;
    $highest = -1;
    $lowest = 101;
    
    while($row = $res->fetch_assoc()) {
        $all_students[] = $row;
        $a = $row['avg_score'];
        $sum_avg += $a;
        if($a >= 50) $passed++; else $failed++;
        if($a > $highest) $highest = $a;
        if($a < $lowest && $a > 0) $lowest = $a;
    }
    if($lowest == 101) $lowest = 0;
    $total_s = count($all_students);
    $class_avg = $total_s > 0 ? ($sum_avg / $total_s) : 0;
    $pass_rate = $total_s > 0 ? ($passed / $total_s) * 100 : 0;
?>
    <div class="card" id="report-area">
        <div class="flex justify-between align-center mb-20">
            <h2><?= $title ?></h2>
            <div class="flex gap-10">
                <button onclick="exportTableToCSV('report.csv')" class="btn btn-secondary" style="background: #10b981;"><i class="fa-solid fa-file-csv"></i> Export CSV</button>
                <button onclick="window.print()" class="btn btn-primary"><i class="fa-solid fa-print"></i> Print Report</button>
            </div>
        </div>
        
        <?php if($total_s > 0): ?>
        <div class="grid-cards" style="grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); margin-bottom: 20px;">
            <div class="stat-box" style="padding: 10px;">
                <h3 style="font-size: 0.8rem;">Class Average</h3>
                <div class="value" style="font-size: 1.5rem;"><?= number_format($class_avg, 2) ?>%</div>
            </div>
            <div class="stat-box" style="padding: 10px;">
                <h3 style="font-size: 0.8rem;">Highest Avg</h3>
                <div class="value" style="font-size: 1.5rem;"><?= number_format($highest, 2) ?>%</div>
            </div>
            <div class="stat-box" style="padding: 10px;">
                <h3 style="font-size: 0.8rem;">Lowest Avg</h3>
                <div class="value" style="font-size: 1.5rem;"><?= number_format($lowest, 2) ?>%</div>
            </div>
            <div class="stat-box" style="padding: 10px;">
                <h3 style="font-size: 0.8rem;">Passed</h3>
                <div class="value" style="font-size: 1.5rem; color: green;"><?= $passed ?></div>
            </div>
            <div class="stat-box" style="padding: 10px;">
                <h3 style="font-size: 0.8rem;">Failed</h3>
                <div class="value" style="font-size: 1.5rem; color: red;"><?= $failed ?></div>
            </div>
            <div class="stat-box" style="padding: 10px;">
                <h3 style="font-size: 0.8rem;">Pass Rate</h3>
                <div class="value" style="font-size: 1.5rem;"><?= number_format($pass_rate, 1) ?>%</div>
            </div>
        </div>
        <?php endif; ?>

        <div class="table-wrapper">
            <table id="dataTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student Name</th>
                        <th>Gender</th>
                        <th>Class</th>
                        <th>Total Score</th>
                        <th>Average</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($total_s > 0): ?>
                        <?php foreach($all_students as $row): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['gender']) ?></td>
                            <td><?= $row['grade'].$row['section'] ?></td>
                            <td><?= $row['total_score'] ?></td>
                            <td><?= number_format($row['avg_score'], 2) ?>%</td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center;">No data found</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
    function downloadCSV(csv, filename) {
        var csvFile;
        var downloadLink;
        csvFile = new Blob([csv], {type: "text/csv"});
        downloadLink = document.createElement("a");
        downloadLink.download = filename;
        downloadLink.href = window.URL.createObjectURL(csvFile);
        downloadLink.style.display = "none";
        document.body.appendChild(downloadLink);
        downloadLink.click();
    }

    function exportTableToCSV(filename) {
        var csv = [];
        var rows = document.querySelectorAll("#dataTable tr");
        for (var i = 0; i < rows.length; i++) {
            var row = [], cols = rows[i].querySelectorAll("td, th");
            for (var j = 0; j < cols.length; j++) 
                row.push('"' + cols[j].innerText.replace(/"/g, '""') + '"');
            csv.push(row.join(","));
        }
        downloadCSV(csv.join("\n"), filename);
    }
    </script>

<?php 
// ---------------------------------------------------------
// TOP STUDENTS OR STATISTICS REPORT
// ---------------------------------------------------------
elseif($sel_type == 'top_students' || $sel_type == 'statistics'): 
    // Fetch all active students and their averages, sorted highest to lowest
    $query = "SELECT s.id, s.name, s.grade, s.section, COALESCE(AVG(r.score), 0) as avg_score 
              FROM students s 
              LEFT JOIN results r ON s.id = r.student_id 
              WHERE s.grade != 'Graduated' 
              GROUP BY s.id 
              ORDER BY avg_score DESC";
    $res = $conn->query($query);
    
    $students = [];
    $total_passed = 0;
    $total_failed = 0;
    $highest_avg = 0;
    $lowest_avg = 100;
    
    while($row = $res->fetch_assoc()) {
        $avg = (float)$row['avg_score'];
        $students[] = $row;
        
        if ($avg >= 50) $total_passed++;
        else $total_failed++;
        
        if ($avg > $highest_avg) $highest_avg = $avg;
        if ($avg < $lowest_avg && $avg > 0) $lowest_avg = $avg; // Ignore 0 for lowest if possible unless all are 0
    }
    if($lowest_avg == 100 && count($students) == 0) $lowest_avg = 0;
    
    $total_students = count($students);
    $pass_rate = $total_students > 0 ? ($total_passed / $total_students) * 100 : 0;
    
    if($sel_type == 'top_students'):
        // Process Top Students
        $top_10 = array_slice($students, 0, 10);
        $top_per_grade = [];
        $top_per_section = [];
        
        foreach($students as $s) {
            if(!isset($top_per_grade[$s['grade']])) $top_per_grade[$s['grade']] = [];
            if(count($top_per_grade[$s['grade']]) < 10) $top_per_grade[$s['grade']][] = $s;
            
            $sec_key = $s['grade'].$s['section'];
            if(!isset($top_per_section[$sec_key])) $top_per_section[$sec_key] = [];
            if(count($top_per_section[$sec_key]) < 10) $top_per_section[$sec_key][] = $s;
        }
        ksort($top_per_grade);
        ksort($top_per_section);
?>
    <div class="card" id="report-area">
        <div class="flex justify-between align-center mb-20">
            <h2>School-Wide Top Students Report</h2>
            <button onclick="window.print()" class="btn btn-primary"><i class="fa-solid fa-print"></i> Print Report</button>
        </div>
        
        <h3>Top 10 Students in School</h3>
        <div class="table-wrapper mb-20">
            <table>
                <thead><tr><th>Rank</th><th>Name</th><th>Class</th><th>Average</th></tr></thead>
                <tbody>
                    <?php $r=1; foreach($top_10 as $s): ?>
                    <tr><td>#<?= $r++ ?></td><td><strong><?= htmlspecialchars($s['name']) ?></strong></td><td><?= $s['grade'].$s['section'] ?></td><td><?= number_format($s['avg_score'],2) ?>%</td></tr>
                    <?php endforeach; if(empty($top_10)) echo "<tr><td colspan='4'>No data</td></tr>"; ?>
                </tbody>
            </table>
        </div>
        
        <div class="flex gap-20" style="flex-wrap: wrap;">
            <div style="flex: 1; min-width: 300px;">
                <h3>Top 10 Students Per Grade</h3>
                <div class="table-wrapper mb-20" style="max-height: 400px; overflow-y: auto;">
                    <table>
                        <thead><tr><th>Grade</th><th>Rank & Name</th><th>Average</th></tr></thead>
                        <tbody>
                            <?php foreach($top_per_grade as $g => $grade_students): ?>
                                <?php $r=1; foreach($grade_students as $s): ?>
                                <tr><td>Grade <?= $g ?></td><td>#<?= $r++ ?> - <?= htmlspecialchars($s['name']) ?></td><td><?= number_format($s['avg_score'],2) ?>%</td></tr>
                                <?php endforeach; ?>
                            <?php endforeach; if(empty($top_per_grade)) echo "<tr><td colspan='3'>No data</td></tr>"; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div style="flex: 1; min-width: 300px;">
                <h3>Top 10 Students Per Section</h3>
                <div class="table-wrapper mb-20" style="max-height: 400px; overflow-y: auto;">
                    <table>
                        <thead><tr><th>Section</th><th>Rank & Name</th><th>Average</th></tr></thead>
                        <tbody>
                            <?php foreach($top_per_section as $sec => $section_students): ?>
                                <?php $r=1; foreach($section_students as $s): ?>
                                <tr><td><?= $sec ?></td><td>#<?= $r++ ?> - <?= htmlspecialchars($s['name']) ?></td><td><?= number_format($s['avg_score'],2) ?>%</td></tr>
                                <?php endforeach; ?>
                            <?php endforeach; if(empty($top_per_section)) echo "<tr><td colspan='3'>No data</td></tr>"; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php elseif($sel_type == 'statistics'): ?>
    <div class="card" id="report-area">
        <div class="flex justify-between align-center mb-20">
            <h2>School Statistics Dashboard</h2>
            <button onclick="window.print()" class="btn btn-primary"><i class="fa-solid fa-print"></i> Print Report</button>
        </div>
        
        <div class="grid-cards" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
            <div class="stat-box">
                <h3>Total Students</h3>
                <div class="value"><?= $total_students ?></div>
            </div>
            <div class="stat-box">
                <h3>Total Passed</h3>
                <div class="value" style="color: green;"><?= $total_passed ?></div>
            </div>
            <div class="stat-box">
                <h3>Total Failed</h3>
                <div class="value" style="color: red;"><?= $total_failed ?></div>
            </div>
            <div class="stat-box">
                <h3>Pass Rate</h3>
                <div class="value"><?= number_format($pass_rate, 1) ?>%</div>
            </div>
            <div class="stat-box">
                <h3>Highest Average</h3>
                <div class="value"><?= number_format($highest_avg, 2) ?>%</div>
            </div>
            <div class="stat-box">
                <h3>Lowest Average</h3>
                <div class="value"><?= number_format($lowest_avg == 100 ? 0 : $lowest_avg, 2) ?>%</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
