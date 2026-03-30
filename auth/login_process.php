<?php
session_start();
include("../config/db.php");

$emp_code = $_POST['emp_code'] ?? '';
$password = $_POST['password'] ?? '';

if(empty($emp_code) || empty($password)){
$_SESSION['login_error'] = "Please enter Employee Code and Password";
header("Location: login.php");
exit();
}

$stmt = $conn->prepare("SELECT * FROM users WHERE emp_code=? AND status='active'");
$stmt->bind_param("s", $emp_code);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 1) {

$user = $result->fetch_assoc();

if (password_verify($password, $user['password'])) {

$_SESSION['user_id'] = $user['id'];
$_SESSION['name'] = $user['name'];
$_SESSION['role'] = $user['role'];

if ($user['role'] == 'admin') {
header("Location: ../admin/dashboard.php");
} else {
header("Location: ../employee/dashboard.php");
}

exit();

} else {

$_SESSION['login_error'] = "Incorrect Password";
header("Location: login.php");
exit();

}

} else {

$_SESSION['login_error'] = "Employee Code not found";
header("Location: login.php");
exit();

}
?>