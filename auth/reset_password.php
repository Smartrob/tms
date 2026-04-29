<?php session_start(); ?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<link rel="stylesheet" href="../assets/login.css">
</head>

<body>

<div class="login-container">
<div class="login-box">

<h2>Reset Password</h2>

<form action="update_password.php" method="POST">
<input type="password" name="new_password" placeholder="New Password" required>
<button type="submit">Reset Password</button>
</form>

</div>
</div>

</body>
</html>