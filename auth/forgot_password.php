<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<link rel="stylesheet" href="../assets/login.css">
</head>

<body>

<div class="login-container">
<div class="login-box">

<h2>Forgot Password</h2>

<form action="send_otp.php" method="POST">
<input type="text" name="emp_code" placeholder="Employee Code" required>
<button type="submit">Send OTP</button>
</form>

<p><a href="login.php">Back to Login</a></p>

</div>
</div>

</body>
</html>