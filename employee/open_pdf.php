<?php
session_start();
include("../config/db.php");

$emp_id = $_SESSION['user_id'];
$module_id = $_GET['id'] ?? '';

if ($module_id == '') {
    die("Invalid request");
}

/* Ensure progress row exists */
$conn->query("INSERT IGNORE INTO employee_module_progress (employee_id, module_id)
              VALUES ('$emp_id', '$module_id')");

/* Mark PDF opened */
$conn->query("UPDATE employee_module_progress 
              SET pdf_opened=1 
              WHERE employee_id='$emp_id' AND module_id='$module_id'");

/* Get PDF path */
$res = $conn->query("SELECT pdf_file FROM modules WHERE id='$module_id'");
$row = $res->fetch_assoc();

header("Location: " . $row['pdf_file']);
exit();
?>
