<?php
session_start();
// Redirect if already logged in
if(isset($_SESSION['user_role'])){
    if($_SESSION['user_role'] === 'admin'){
        header("Location: dashboard.php");
        exit;
    } else {
        header("Location: students.php");
        exit;
    }
}

$conn=new mysqli("localhost","root","","students_resultchecker");
$error = "";

if(isset($_POST['login'])){
    $stmt=$conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s",$_POST['username']);
    $stmt->execute();
    $res=$stmt->get_result();
   
    if($res->num_rows){
        $row=$res->fetch_assoc();
        if(password_verify($_POST['password'],$row['password'])){
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_role'] = $row['role'];
            $_SESSION['user_name'] = $row['name'] ?: $row['username'];
            $_SESSION['assigned_grade'] = $row['assigned_grade'];
            $_SESSION['assigned_section'] = $row['assigned_section'];
            
            // Set backward compatibility variable
            if($row['role'] === 'admin') {
                $_SESSION['admin_logged_in'] = true;
                header("Location: dashboard.php");
            } else {
                $_SESSION['teacher_logged_in'] = true;
                header("Location: students.php");
            }
            exit;
        } else {
            $error="Invalid username or password";
        }
    } else {
        $error="Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Limmu Shay Highschool - Portal Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #818cf8;
            --secondary-color: #c084fc;
            --bg-color: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.4);
            --card-border: rgba(255, 255, 255, 0.12);
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --font-family: 'Inter', sans-serif;
        }
        
        body {
            margin: 0;
            font-family: var(--font-family);
            color: var(--text-main);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: #0f172a;
            overflow: hidden;
            padding: 20px;
            box-sizing: border-box;
        }

        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(-45deg, #0f172a, #1e1b4b, #172554, #0f172a);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            z-index: 1;
            top: 0;
            left: 0;
        }
        
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .split-layout {
            display: flex;
            width: 100%;
            max-width: 950px;
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.6), inset 0 0 0 1px rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            overflow: hidden;
            z-index: 2;
            transform: translateY(0);
            transition: all 0.4s ease;
        }

        .split-layout:hover {
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.7), inset 0 0 0 1px rgba(255, 255, 255, 0.1);
        }

        .vision-section {
            flex: 1;
            padding: 60px 50px;
            background: linear-gradient(135deg, rgba(129, 140, 248, 0.1), rgba(192, 132, 252, 0.05));
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 1px solid var(--card-border);
            position: relative;
        }

        .vision-section::before {
             content: '';
             position: absolute;
             top: 0; left: 0; width: 100%; height: 100%;
             background: radial-gradient(circle at top left, rgba(129, 140, 248, 0.15), transparent 60%);
             pointer-events: none;
        }

        .vision-icon {
            font-size: 3.5rem;
            color: var(--secondary-color);
            margin-bottom: 25px;
            animation: floatIcon 4s ease-in-out infinite;
            text-shadow: 0 0 25px rgba(192, 132, 252, 0.5);
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-12px); }
        }

        .vision-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 0 0 20px 0;
            background: linear-gradient(to right, #ffffff, var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .vision-text {
            font-size: 1.1rem;
            line-height: 1.8;
            color: rgba(241, 245, 249, 0.9);
            margin-bottom: 18px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .highlight-text {
            color: #fff;
            font-weight: 600;
            background: rgba(129, 140, 248, 0.2);
            padding: 2px 6px;
            border-radius: 4px;
        }

        .login-section {
            width: 440px;
            padding: 50px 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(15, 23, 42, 0.3);
        }

        .login-container {
            width: 100%;
            text-align: center;
        }

        .logo-circle {
            width: 75px;
            height: 75px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 50%;
            margin: 0 auto 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: #fff;
            box-shadow: 0 0 20px rgba(129, 140, 248, 0.6), inset 0 0 15px rgba(255, 255, 255, 0.4);
            animation: pulseLogo 3s infinite alternate;
            position: relative;
        }

        .logo-circle::before {
            content: '';
            position: absolute;
            top: -6px; left: -6px; right: -6px; bottom: -6px;
            border-radius: 50%;
            border: 2px dashed rgba(192, 132, 252, 0.5);
            animation: rotateRing 15s linear infinite;
        }

        @keyframes rotateRing {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @keyframes pulseLogo {
            0% { box-shadow: 0 0 15px rgba(129, 140, 248, 0.4); transform: scale(1); }
            100% { box-shadow: 0 0 30px rgba(192, 132, 252, 0.7); transform: scale(1.05); }
        }

        h2 {
            margin: 0 0 8px 0;
            font-size: 1.8rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            background: linear-gradient(to right, #ffffff, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        p.subtitle {
            color: var(--text-muted);
            margin: 0 0 35px 0;
            font-size: 0.95rem;
            animation: fadeIn 2s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-group {
            position: relative;
            margin-bottom: 25px;
            text-align: left;
        }

        .form-control {
            width: 100%;
            padding: 15px 16px 15px 50px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: var(--text-main);
            font-size: 1.05rem;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            background: rgba(15, 23, 42, 0.9);
            border-color: var(--secondary-color);
            box-shadow: 0 0 15px rgba(192, 132, 252, 0.3);
            transform: translateX(5px);
        }

        .form-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 1.2rem;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .form-control:focus ~ .form-icon {
            color: var(--secondary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color), var(--primary-color));
            background-size: 200% auto;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1.15rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 4px 15px rgba(129, 140, 248, 0.4);
            text-transform: uppercase;
            letter-spacing: 1px;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            background-position: right center;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(192, 132, 252, 0.6);
        }

        .btn-login::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.1);
            transform: rotate(45deg) translateY(100%);
            transition: transform 0.5s ease;
        }

        .btn-login:hover::after {
            transform: rotate(45deg) translateY(-100%);
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.15);
            color: #ff8a8a;
            padding: 14px;
            border-radius: 10px;
            border: 1px solid rgba(239, 68, 68, 0.3);
            margin-bottom: 25px;
            font-size: 0.95rem;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
        }

        /* Responsive */
        @media (max-width: 850px) {
            body {
                overflow-y: auto;
                align-items: flex-start;
                padding: 30px 15px;
            }
            .split-layout {
                flex-direction: column;
                max-width: 450px;
                margin: 0 auto;
            }
            .vision-section {
                border-right: none;
                border-bottom: 1px solid var(--card-border);
                padding: 40px 30px;
            }
            .login-section {
                width: 100%;
                padding: 40px 30px;
                box-sizing: border-box;
            }
            .vision-title {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>

<div id="particles-js"></div>

<div class="split-layout">
    <!-- Left Panel: Vision -->
    <div class="vision-section">
        <i class="fa-solid fa-gem vision-icon"></i>
        <h3 class="vision-title">Our Vision</h3>
        <p class="vision-text">
            To stand as a beacon of academic excellence, cultivating <span class="highlight-text">disciplined, responsible, and highly skilled</span> students through the integration of modern technology, transparent assessments, and dedicated academic mentorship.
        </p>
        <p class="vision-text">
            We are committed to fostering an equitable learning environment—one where every student's progress is <span class="highlight-text">meticulously tracked, continuously supported,</span> and elevated through data-driven insights.
        </p>
    </div>

    <!-- Right Panel: Login -->
    <div class="login-section">
        <div class="login-container">
            <div class="logo-circle">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h2>Limmu Shay Highschool</h2>
            <p class="subtitle">Welcome back! Please login to your account.</p>

            <?php if($error): ?>
                <div class="error-msg">
                    <i class="fa-solid fa-circle-exclamation"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <input type="text" name="username" class="form-control" placeholder="Username" required autocomplete="off">
                    <i class="fa-solid fa-user form-icon"></i>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <i class="fa-solid fa-lock form-icon"></i>
                </div>
                <button type="submit" name="login" class="btn-login">Sign In</button>
            </form>
        </div>
    </div>
</div>

<!-- Particles.js -->
<script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>
<script>
    particlesJS('particles-js', {
      "particles": {
        "number": {
          "value": 70,
          "density": {
            "enable": true,
            "value_area": 900
          }
        },
        "color": {
          "value": "#ffffff"
        },
        "shape": {
          "type": "circle",
          "stroke": {
            "width": 0,
            "color": "#000000"
          },
          "polygon": {
            "nb_sides": 5
          }
        },
        "opacity": {
          "value": 0.3,
          "random": true,
          "anim": {
            "enable": true,
            "speed": 1,
            "opacity_min": 0.1,
            "sync": false
          }
        },
        "size": {
          "value": 3,
          "random": true,
          "anim": {
            "enable": true,
            "speed": 2,
            "size_min": 0.1,
            "sync": false
          }
        },
        "line_linked": {
          "enable": true,
          "distance": 150,
          "color": "#ffffff",
          "opacity": 0.25,
          "width": 1
        },
        "move": {
          "enable": true,
          "speed": 1.2,
          "direction": "none",
          "random": true,
          "straight": false,
          "out_mode": "out",
          "bounce": false,
          "attract": {
            "enable": false,
            "rotateX": 600,
            "rotateY": 1200
          }
        }
      },
      "interactivity": {
        "detect_on": "canvas",
        "events": {
          "onhover": {
            "enable": true,
            "mode": "grab"
          },
          "onclick": {
            "enable": true,
            "mode": "push"
          },
          "resize": true
        },
        "modes": {
          "grab": {
            "distance": 150,
            "line_linked": {
              "opacity": 0.8
            }
          },
          "bubble": {
            "distance": 400,
            "size": 40,
            "duration": 2,
            "opacity": 8,
            "speed": 3
          },
          "repulse": {
            "distance": 200,
            "duration": 0.4
          },
          "push": {
            "particles_nb": 4
          },
          "remove": {
            "particles_nb": 2
          }
        }
      },
      "retina_detect": true
    });
</script>

</body>
</html>
