<?php
session_start();
include("../config/db.php");

$emp_id = $_SESSION['user_id'];

$name = trim($_POST['name']);
$email = trim($_POST['email']);
$dept = trim($_POST['department']);
$designation = trim($_POST['designation']);

/* Email validation */
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    die("Invalid email");
}

/* Check duplicate email */
$stmt = $conn->prepare("SELECT id FROM users WHERE email=? AND id!=?");
$stmt->bind_param("si", $email, $emp_id);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0){
    die("Email already used");
}

/* Update */
$stmt = $conn->prepare("
UPDATE users 
SET name=?, email=?, department=?, designation=? 
WHERE id=?
");

$stmt->bind_param("ssssi", $name, $email, $dept, $designation, $emp_id);
$stmt->execute();

header("Location: profile.php?success=1");
exit();
?>