<?php
session_start();
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$emp_id = $_SESSION['user_id'];
$circular_id = $_POST['circular_id'] ?? '';

if ($circular_id == '') {
    header("Location: circulars.php");
    exit();
}

/* Fetch existing record ONLY (no insert here) */
$stmt = $conn->prepare("
    SELECT pdf_opened, acknowledged_at
    FROM circular_acknowledgements
    WHERE employee_id=? AND circular_id=?
");
$stmt->bind_param("ii", $emp_id, $circular_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // No record means PDF never opened
    echo "<script>
            alert('Please read the circular PDF before acknowledging.');
            window.location='view_circular.php?id=$circular_id';
          </script>";
    exit();
}

$check = $result->fetch_assoc();

/* Block if PDF not opened */
if ($check['pdf_opened'] != 1) {
    echo "<script>
            alert('Please read the circular PDF before acknowledging.');
            window.location='view_circular.php?id=$circular_id';
          </script>";
    exit();
}

/* Prevent double acknowledge */
if (!empty($check['acknowledged_at'])) {
    header("Location: circulars.php");
    exit();
}

/* Update acknowledgement */
$update = $conn->prepare("
    UPDATE circular_acknowledgements
    SET acknowledged_at = NOW()
    WHERE employee_id=? AND circular_id=?
");
$update->bind_param("ii", $emp_id, $circular_id);
$update->execute();

header("Location: circulars.php");
exit();
?>
