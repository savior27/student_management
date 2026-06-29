<?php



$conn=new mysqli("localhost","root","","students_resultchecker");

if(isset($_POST['signup'])){
    if($_POST['password']!=$_POST['confirm']){
        $error="Passwords do not match";
    } else {
        $user=$_POST['username'];
        $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

        $stmt=$conn->prepare("INSERT INTO admin(username,password) VALUES(?,?)");
        $stmt->bind_param("ss",$user,$pass);
        $stmt->execute();
        $success="Admin created!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<style>
body{font-family:Arial;background:#f4f4f4;padding:50px;}
form{background:#fff;padding:20px;width:300px;margin:auto;border-radius:10px;}
input,button{width:100%;padding:10px;margin:5px;}
button{background:#28a745;color:#fff;border:none;}
.error{color:red;text-align:center;}
.success{color:green;text-align:center;}
</style>
</head>
<body>

<form method="post">
<h2>Admin Signup</h2>
<input name="username" required placeholder="Username">
<input type="password" name="password" required placeholder="Password">
<input type="password" name="confirm" required placeholder="Confirm Password">
<button name="signup">Sign Up</button>
<p class="error"><?= $error ?? '' ?></p>
<p class="success"><?= $success ?? '' ?></p>
<a href="admin_login.php">Login</a>
</form>

</body>
</html>