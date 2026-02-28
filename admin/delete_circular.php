<?php
include("../config/db.php");

$id = $_GET['id'];

$res = $conn->query("SELECT pdf_file FROM circulars WHERE id='$id'");
$data = $res->fetch_assoc();

if (file_exists($data['pdf_file'])) {
    unlink($data['pdf_file']);
}

$conn->query("DELETE FROM circulars WHERE id='$id'");

header("Location: circulars_list.php");
?>
