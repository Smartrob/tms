<?php
include("../config/db.php");

$id = $_POST['id'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$conn->query("UPDATE users SET password='$password' WHERE id='$id'");

header("Location: employees.php");
?>
