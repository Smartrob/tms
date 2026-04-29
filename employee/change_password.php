<?php
session_start();
include("../config/db.php");

$emp_id = $_SESSION['user_id'];

$current = $_POST['current_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

/* Get existing password */
$stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* Verify current password */
if(!password_verify($current, $user['password'])){
    die("Wrong current password");
}

/* Check match */
if($new !== $confirm){
    die("Passwords do not match");
}

/* Update password */
$hash = password_hash($new, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
$stmt->bind_param("si", $hash, $emp_id);
$stmt->execute();

header("Location: profile.php?pass=changed");
exit();
?>