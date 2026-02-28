<?php
include("../config/db.php");

$emp_code = $_POST['emp_code'];
$name = $_POST['name'];
$dept = $_POST['department'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$conn->query("INSERT INTO users (emp_code, name, department, password, role, status)
              VALUES ('$emp_code', '$name', '$dept', '$password', 'employee', 'active')");

header("Location: employees.php");
?>
