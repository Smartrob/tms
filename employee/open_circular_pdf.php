<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$emp_id = $_SESSION['user_id'];
$circular_id = $_GET['id'] ?? '';

if (!is_numeric($circular_id)) {
    die("Invalid request");
}

/* Check circular exists and is active */
$stmt = $conn->prepare("
    SELECT pdf_file 
    FROM circulars 
    WHERE id=? AND status='active'
");
$stmt->bind_param("i", $circular_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Circular not found");
}

$row = $result->fetch_assoc();
$pdf_path = $row['pdf_file'];

if (empty($pdf_path)) {
    die("PDF not available");
}

/* Insert row ONLY if not exists */
$insert = $conn->prepare("
    INSERT IGNORE INTO circular_acknowledgements
    (employee_id, circular_id)
    VALUES (?, ?)
");
$insert->bind_param("ii", $emp_id, $circular_id);
$insert->execute();

/* Mark PDF opened */
$update = $conn->prepare("
    UPDATE circular_acknowledgements
    SET pdf_opened = 1
    WHERE employee_id=? AND circular_id=?
");
$update->bind_param("ii", $emp_id, $circular_id);
$update->execute();

/* Redirect to PDF */
header("Location: " . $pdf_path);
exit();
?>
