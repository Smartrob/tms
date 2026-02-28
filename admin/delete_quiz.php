<?php
include("../config/db.php");

$id = $_GET['id'];
$module_id = $_GET['module_id'];

$conn->query("DELETE FROM quizzes WHERE id='$id'");

header("Location: quiz_list.php?module_id=$module_id");
exit();
?>
