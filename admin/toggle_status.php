<?php
include("../config/db.php");

$id = $_GET['id'];
$user = $conn->query("SELECT status FROM users WHERE id='$id'")->fetch_assoc();

$new = ($user['status'] == 'active') ? 'inactive' : 'active';

$conn->query("UPDATE users SET status='$new' WHERE id='$id'");

header("Location: employees.php");
?>
