<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
<link rel="stylesheet" href="../assets/login.css">
</head>

<body>

<div class="login-container">
<div class="login-box">

<h2>Enter OTP</h2>

<form action="check_otp.php" method="POST">
<input type="text" name="otp" placeholder="Enter OTP" required>
<button type="submit">Verify OTP</button>
</form>

</div>
</div>

</body>
</html>