<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

/* Allow ONLY POST request */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: circulars.php");
    exit();
}

$emp_id = $_SESSION['user_id'];
$circular_id = $_POST['circular_id'] ?? '';
$agree = $_POST['agree'] ?? '';

/* Validate Circular ID */
if (!is_numeric($circular_id)) {
    header("Location: circulars.php");
    exit();
}

/* Checkbox must be ticked */
if ($agree != 'on') {
    header("Location: view_circular.php?id=".$circular_id);
    exit();
}

/* Check acknowledgement record */
$stmt = $conn->prepare("
SELECT pdf_opened, acknowledged_at
FROM circular_acknowledgements
WHERE employee_id=? AND circular_id=?
");

$stmt->bind_param("ii", $emp_id, $circular_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: view_circular.php?id=".$circular_id);
    exit();
}

$data = $result->fetch_assoc();

/* Block if PDF not opened */
if ($data['pdf_opened'] != 1) {
    header("Location: view_circular.php?id=".$circular_id);
    exit();
}

/* Prevent double acknowledgement */
if (!empty($data['acknowledged_at'])) {
    header("Location: circulars.php");
    exit();
}

/* Final Acknowledge */
$stmt = $conn->prepare("
UPDATE circular_acknowledgements
SET acknowledged_at = NOW()
WHERE employee_id=? AND circular_id=?
");

$stmt->bind_param("ii", $emp_id, $circular_id);
$stmt->execute();

/* Redirect back */
header("Location: circulars.php?success=acknowledged");
exit();
?>