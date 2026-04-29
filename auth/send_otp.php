<?php
date_default_timezone_set("Asia/Kolkata");
session_start();

include("../config/db.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/PHPMailer/src/Exception.php';
require '../vendor/PHPMailer/src/PHPMailer.php';
require '../vendor/PHPMailer/src/SMTP.php';

$emp_code = $_POST['emp_code'] ?? '';

if(empty($emp_code)){
    die("Invalid request");
}

/* Get user */
$stmt = $conn->prepare("SELECT id, email FROM users WHERE emp_code=? AND status='active'");
$stmt->bind_param("s", $emp_code);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 1){

    $user = $res->fetch_assoc();

    if(empty($user['email'])){
        die("Email not found for this user");
    }

    /* Generate OTP */
    $otp = rand(100000,999999);
    $expiry = date("Y-m-d H:i:s", strtotime("+5 minutes"));

    /* Save OTP */
    $stmt = $conn->prepare("UPDATE users SET reset_otp=?, otp_expiry=? WHERE id=?");
    $stmt->bind_param("ssi",$otp,$expiry,$user['id']);
    $stmt->execute();

    /* Send Email */
    $mail = new PHPMailer(true);

    try {

        // 🔧 SMTP CONFIG
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'iosplofficial@gmail.com';
        $mail->Password   = 'dmstmlazuvxomzcj'; // ⚠️ Replace if changed

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // 🐞 Debug (jab tak issue solve na ho)
        $mail->SMTPDebug  = 2;
        $mail->Debugoutput = 'html';

        // 📧 Email Content
        $mail->setFrom('iosplofficial@gmail.com', 'Employee Training Portal');
        $mail->addAddress($user['email']);

        $mail->isHTML(true);
        $mail->Subject = 'Password Reset OTP';

        $mail->Body = "
        <h3>Password Reset Request</h3>
        <p>Your OTP is: <b>$otp</b></p>
        <p>This OTP is valid for 5 minutes.</p>
        <br>
        <p>If you did not request this, ignore this email.</p>
        ";

        $mail->send();

        $_SESSION['reset_emp'] = $emp_code;

        header("Location: verify_otp.php");
        exit();

    } catch (Exception $e) {

        echo "<h3 style='color:red;'>Email Sending Failed ❌</h3>";
        echo "<pre>";
        echo $mail->ErrorInfo;
        echo "</pre>";
    }

} else {
    echo "Employee not found";
}
?>