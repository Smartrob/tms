<?php
include("../config/db.php");

$id = $_GET['id'];

$row = $conn->query("SELECT status FROM circulars WHERE id='$id'")->fetch_assoc();

$new_status = ($row['status'] == 'active') ? 'inactive' : 'active';

$conn->query("UPDATE circulars SET status='$new_status' WHERE id='$id'");

header("Location: circulars_list.php");
?>
