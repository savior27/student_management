<?php
require_once "includes/header.php";

// 1. Fetch total students per grade
$grades = [9, 10, 11, 12];
$grade_counts = [];
foreach($grades as $g) {
    $res = $conn->query("SELECT COUNT(*) as c FROM students WHERE grade='$g'");
    $grade_counts[$g] = $res->fetch_assoc()['c'];
}

// 2. Fetch total students per section
$res_sec = $conn->query("SELECT grade, section, COUNT(*) as c FROM students GROUP BY grade, section ORDER BY grade, section");
$sections_count = [];
while($row = $res_sec->fetch_assoc()){
    $sections_count[] = $row;
}

// Chart Data Preparations
// Let's use the most recent Semester and Academic Year as a default filter for charts, or overall averages.
// For simplicity, we calculate overall historical averages per student.

$chart_query = "SELECT s.id, s.name, s.grade, s.section, COALESCE(AVG(r.score), 0) as avg_score 
                FROM students s 
                LEFT JOIN results r ON s.id = r.student_id 
                WHERE s.grade != 'Graduated' 
                GROUP BY s.id";
$chart_res = $conn->query($chart_query);

$total_passed = 0;
$total_failed = 0;
$grade_dist = ['A' => 0, 'B' => 0, 'C' => 0, 'Failed' => 0];
$section_sums = [];
$section_counts = [];
$students_data = [];

while($row = $chart_res->fetch_assoc()) {
    $avg = (float)$row['avg_score'];
    $students_data[] = $row;
    
    // Pass/Fail
    if ($avg >= 50) $total_passed++;
    else $total_failed++;
    
    // Grade Distribution
    if($avg >= 80) $grade_dist['A']++;
    elseif($avg >= 60) $grade_dist['B']++;
    elseif($avg >= 50) $grade_dist['C']++;
    else $grade_dist['Failed']++;
    
    // Section Averages
    $sec_key = $row['grade'] . $row['section'];
    if(!isset($section_sums[$sec_key])) {
        $section_sums[$sec_key] = 0;
        $section_counts[$sec_key] = 0;
    }
    $section_sums[$sec_key] += $avg;
    $section_counts[$sec_key]++;
}

// Section Averages Data
$section_labels = [];
$section_avg_data = [];
foreach($section_sums as $sec => $sum) {
    $section_labels[] = $sec;
    $section_avg_data[] = round($sum / $section_counts[$sec], 2);
}

// Top 10 Students Data
usort($students_data, function($a, $b) {
    return $b['avg_score'] <=> $a['avg_score'];
});
$top_10 = array_slice($students_data, 0, 10);
$top10_names = [];
$top10_scores = [];
foreach($top_10 as $t) {
    $top10_names[] = $t['name'] . " (" . $t['grade'].$t['section'] . ")";
    $top10_scores[] = round($t['avg_score'], 2);
}
?>

<div class="topbar">
    <h1>Dashboard</h1>
</div>

<div class="card mb-20">
    <h2>Students by Grade</h2>
    <div class="grid-cards">
        <?php foreach($grades as $g): ?>
        <div class="card stat-card" style="box-shadow: none; border: 1px solid #cbd5e1;">
            <h3>Grade <?= $g ?></h3>
            <div class="value"><?= $grade_counts[$g] ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="grid-cards" style="grid-template-columns: 1fr 1fr; margin-bottom: 20px;">
    <!-- Pass vs Fail -->
    <div class="card" style="display: flex; flex-direction: column; align-items: center;">
        <h2>Pass vs Fail</h2>
        <div style="width: 100%; max-width: 300px; margin: 0 auto;">
            <canvas id="passFailChart"></canvas>
        </div>
    </div>
    
    <!-- Grade Distribution -->
    <div class="card" style="display: flex; flex-direction: column; align-items: center;">
        <h2>Grade Distribution</h2>
        <div style="width: 100%; max-width: 300px; margin: 0 auto;">
            <canvas id="gradeDistChart"></canvas>
        </div>
    </div>
</div>

<div class="grid-cards" style="grid-template-columns: 1fr 1fr; margin-bottom: 20px;">
    <!-- Average by Section -->
    <div class="card">
        <h2>Average Score by Section</h2>
        <div style="width: 100%; margin: 0 auto;">
            <canvas id="sectionAvgChart"></canvas>
        </div>
    </div>
    
    <!-- Top 10 Students -->
    <div class="card">
        <h2>Top 10 Students</h2>
        <div style="width: 100%; margin: 0 auto;">
            <canvas id="top10Chart"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Colors
const colors = {
    pass: '#10b981',
    fail: '#ef4444',
    a: '#3b82f6',
    b: '#8b5cf6',
    c: '#f59e0b',
    bar: '#6366f1'
};

// 1. Pass vs Fail (Pie)
const ctxPassFail = document.getElementById('passFailChart').getContext('2d');
new Chart(ctxPassFail, {
    type: 'pie',
    data: {
        labels: ['Passed', 'Failed'],
        datasets: [{
            data: [<?= $total_passed ?>, <?= $total_failed ?>],
            backgroundColor: [colors.pass, colors.fail]
        }]
    }
});

// 2. Grade Distribution (Doughnut)
const ctxGradeDist = document.getElementById('gradeDistChart').getContext('2d');
new Chart(ctxGradeDist, {
    type: 'doughnut',
    data: {
        labels: ['A (80-100)', 'B (60-79)', 'C (50-59)', 'Failed (<50)'],
        datasets: [{
            data: [<?= $grade_dist['A'] ?>, <?= $grade_dist['B'] ?>, <?= $grade_dist['C'] ?>, <?= $grade_dist['Failed'] ?>],
            backgroundColor: [colors.a, colors.b, colors.c, colors.fail]
        }]
    }
});

// 3. Average by Section (Bar)
const ctxSection = document.getElementById('sectionAvgChart').getContext('2d');
new Chart(ctxSection, {
    type: 'bar',
    data: {
        labels: <?= json_encode($section_labels) ?>,
        datasets: [{
            label: 'Average Score (%)',
            data: <?= json_encode($section_avg_data) ?>,
            backgroundColor: colors.bar,
            borderRadius: 5
        }]
    },
    options: {
        scales: {
            y: { beginAtZero: true, max: 100 }
        }
    }
});

// 4. Top 10 Students (Horizontal Bar)
const ctxTop10 = document.getElementById('top10Chart').getContext('2d');
new Chart(ctxTop10, {
    type: 'bar',
    data: {
        labels: <?= json_encode($top10_names) ?>,
        datasets: [{
            label: 'Average Score (%)',
            data: <?= json_encode($top10_scores) ?>,
            backgroundColor: colors.pass,
            borderRadius: 5
        }]
    },
    options: {
        indexAxis: 'y',
        scales: {
            x: { beginAtZero: true, max: 100 }
        }
    }
});
</script>

<?php require_once "includes/footer.php"; ?>
