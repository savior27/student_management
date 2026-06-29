<?php
require_once "auth.php";
require_once "includes/db.php";

$student_id = $_GET['id'] ?? 0;

// Fetch student
$stmt = $conn->prepare("SELECT * FROM students WHERE id=? AND grade='Graduated'");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();

if (!$student) {
    die("Student not found or not graduated yet.");
}

// Fetch school name from settings
$school_name = "My School";
$res = $conn->query("SELECT setting_value FROM settings WHERE setting_key='school_name'");
if ($res && $res->num_rows > 0) {
    $school_name = $res->fetch_assoc()['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Certificate of Graduation - <?= htmlspecialchars($student['name']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Cinzel:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #525659;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Cinzel', serif;
        }
        .certificate-container {
            width: 1056px; /* 11 inches at 96 DPI */
            height: 816px; /* 8.5 inches at 96 DPI */
            background: #fff;
            padding: 40px;
            box-sizing: border-box;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            text-align: center;
            color: #333;
        }
        .border-inner {
            border: 15px solid #c0a062;
            height: 100%;
            box-sizing: border-box;
            padding: 50px;
            position: relative;
        }
        .school-name {
            font-size: 32px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 4px;
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .title {
            font-size: 60px;
            font-weight: 700;
            color: #c0a062;
            margin: 30px 0;
            letter-spacing: 2px;
        }
        .subtitle {
            font-size: 24px;
            margin-bottom: 40px;
        }
        .student-name {
            font-family: 'Pinyon Script', cursive;
            font-size: 80px;
            color: #2c3e50;
            margin: 20px 0;
            border-bottom: 2px solid #c0a062;
            display: inline-block;
            padding: 0 40px;
        }
        .description {
            font-size: 20px;
            max-width: 700px;
            margin: 30px auto;
            line-height: 1.6;
        }
        .footer {
            position: absolute;
            bottom: 50px;
            left: 50px;
            right: 50px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        .signature-block {
            width: 250px;
            text-align: center;
        }
        .signature-line {
            border-bottom: 1px solid #333;
            height: 40px;
            margin-bottom: 10px;
        }
        .signature-title {
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .date-block {
            font-size: 20px;
            margin-bottom: 10px;
        }
        
        /* Print styles */
        @media print {
            body {
                background: #fff;
            }
            .certificate-container {
                box-shadow: none;
                width: 100%;
                height: 100vh;
                padding: 0;
            }
            @page {
                size: landscape;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        <div class="border-inner">
            <div class="school-name"><?= htmlspecialchars($school_name) ?></div>
            <div class="title">Certificate of Graduation</div>
            <div class="subtitle">This is to proudly certify that</div>
            
            <div class="student-name"><?= htmlspecialchars($student['name']) ?></div>
            
            <div class="description">
                has successfully completed the prescribed courses of study and satisfied all the academic requirements for graduation. We commend their dedication and wish them the best in all future endeavors.
            </div>
            
            <div class="footer">
                <div class="signature-block">
                    <div class="date-block"><?= date('F j, Y') ?></div>
                    <div class="signature-line" style="border-bottom: none;"></div>
                    <div class="signature-title">Date</div>
                </div>
                
                <div class="signature-block" style="width: 100px; padding-bottom: 30px;">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a2/Golden_star.svg/200px-Golden_star.svg.png" style="width: 80px; opacity: 0.8;" alt="Seal">
                </div>
                
                <div class="signature-block">
                    <div class="signature-line"></div>
                    <div class="signature-title">Principal's Signature</div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Optional: Auto-open print dialog
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
