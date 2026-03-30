<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$emp_id = $_SESSION['user_id'];
$circular_id = $_GET['id'] ?? '';

/* Validate ID */
if (!is_numeric($circular_id)) {
    header("Location: circulars.php");
    exit();
}

/* Get Circular PDF */
$stmt = $conn->prepare("
SELECT pdf_file 
FROM circulars 
WHERE id=? AND status='active'
");

$stmt->bind_param("i", $circular_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: circulars.php");
    exit();
}

$row = $result->fetch_assoc();
$pdf_path = $row['pdf_file'];

if (empty($pdf_path)) {
    header("Location: circulars.php");
    exit();
}

/* Security Check - Prevent external path */
if (!file_exists("../" . $pdf_path) && !file_exists($pdf_path)) {
    header("Location: circulars.php");
    exit();
}

/* Insert if not exists */
$stmt = $conn->prepare("
INSERT IGNORE INTO circular_acknowledgements
(employee_id, circular_id)
VALUES (?, ?)
");

$stmt->bind_param("ii", $emp_id, $circular_id);
$stmt->execute();

/* Mark PDF opened */
$stmt = $conn->prepare("
UPDATE circular_acknowledgements
SET pdf_opened = 1
WHERE employee_id=? AND circular_id=?
");

$stmt->bind_param("ii", $emp_id, $circular_id);
$stmt->execute();

/* Open PDF */
header("Location: " . $pdf_path);
exit();
?>