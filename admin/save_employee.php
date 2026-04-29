<?php
session_start();
include("../config/db.php");

$emp_code = trim($_POST['emp_code'] ?? '');
$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$dept     = trim($_POST['department'] ?? '');
$password = $_POST['password'] ?? '';
$designation = trim($_POST['designation'] ?? '');

/* ===== BASIC VALIDATION ===== */
if(empty($emp_code) || empty($name) || empty($email) || empty($password)){
    $_SESSION['error'] = "All required fields must be filled";
    header("Location: add_employee.php");
    exit();
}

/* ===== EMAIL VALIDATION ===== */
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $_SESSION['error'] = "Invalid email format";
    header("Location: add_employee.php");
    exit();
}

/* ===== DUPLICATE EMP CODE ===== */
$stmt = $conn->prepare("SELECT id FROM users WHERE emp_code=?");
$stmt->bind_param("s", $emp_code);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0){
    $_SESSION['error'] = "Employee Code already exists";
    header("Location: add_employee.php");
    exit();
}

/* ===== DUPLICATE EMAIL ===== */
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0){
    $_SESSION['error'] = "Email already exists";
    header("Location: add_employee.php");
    exit();
}

/* ===== INSERT ===== */
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
INSERT INTO users (emp_code, name, email, department, designation, password, role, status)
VALUES (?, ?, ?, ?, ?, ?, 'employee', 'active')
");

$stmt->bind_param("ssssss", $emp_code, $name, $email, $dept, $designation, $hashed_password);
$stmt->execute();

/* SUCCESS MESSAGE */
$_SESSION['success'] = "Employee created successfully";

header("Location: add_employee.php");
exit();
?>
