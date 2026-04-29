<?php
session_start();
include("../config/db.php");

$otp = trim($_POST['otp'] ?? '');
$emp_code = $_SESSION['reset_emp'] ?? '';

if(empty($otp) || empty($emp_code)){
    die("Session expired. Please try again.");
}

/* Debug (temporary) */
// echo "OTP Entered: $otp <br>";

$stmt = $conn->prepare("
SELECT reset_otp, otp_expiry 
FROM users 
WHERE emp_code=?
");

$stmt->bind_param("s",$emp_code);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 1){

$row = $res->fetch_assoc();

/* Debug */
// echo "DB OTP: ".$row['reset_otp']."<br>";
// echo "Expiry: ".$row['otp_expiry']."<br>";

/* Check OTP */
if($row['reset_otp'] != $otp){
    die("Invalid OTP");
}

/* Check expiry */
date_default_timezone_set("Asia/Kolkata");

if(strtotime($row['otp_expiry']) < time()){
    die("OTP expired. Please request again.");
}

$_SESSION['otp_verified'] = true;

header("Location: reset_password.php");
exit();

}else{
    die("User not found");
}
?>