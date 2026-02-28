<?php
include("../config/db.php");

$title = $_POST['title'];
$desc = $_POST['description'];

$file = $_FILES['pdf']['name'];
$tmp = $_FILES['pdf']['tmp_name'];

$path = "../uploads/circulars/" . time() . "_" . $file;

move_uploaded_file($tmp, $path);

$conn->query("INSERT INTO circulars (title, description, pdf_file)
              VALUES ('$title', '$desc', '$path')");

header("Location: circulars_list.php");
?>
