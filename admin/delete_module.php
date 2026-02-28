<?php
include("../config/db.php");

$id = $_GET['id'];

// Get file path
$res = $conn->query("SELECT pdf_file FROM modules WHERE id=$id");
$data = $res->fetch_assoc();
$file = $data['pdf_file'];

if (file_exists($file)) {
    unlink($file);
}

$conn->query("DELETE FROM modules WHERE id=$id");

header("Location: modules_list.php");
?>
