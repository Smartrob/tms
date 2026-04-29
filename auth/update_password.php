<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['otp_verified'])){
header("Location: login.php");
exit();
}

$emp_code = $_SESSION['reset_emp'];
$new_pass = password_hash($_POST['new_password'], PASSWORD_DEFAULT);

$stmt = $conn->prepare("
UPDATE users 
SET password=?, reset_otp=NULL, otp_expiry=NULL 
WHERE emp_code=?
");

$stmt->bind_param("ss",$new_pass,$emp_code);
$stmt->execute();

session_destroy();

echo "
<div class='content'>
    <div class='card' style='max-width:500px; margin:auto; text-align:center;'>

        <h2>Password Reset Successful ✅</h2>
        <p>You can now login with your new password.</p>

        <a href='login.php' class='btn'>Go to Login</a>

    </div>
</div>
";
?>

