<?php
session_start();
include("../config/db.php");

if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
    $_SESSION['error'] = "File upload failed.";
    header("Location: bulk_upload.php");
    exit();
}

$file = $_FILES['file']['tmp_name'];
$handle = fopen($file, "r");

if ($handle === false) {
    $_SESSION['error'] = "Unable to read file.";
    header("Location: bulk_upload.php");
    exit();
}

$rowNumber = 0;

$inserted = 0;
$skipped = 0;

while (($row = fgetcsv($handle, 1000, ",", '"', "\\")) !== false) {

    $rowNumber++;

    if ($rowNumber == 1)
        continue; // skip header

    if (count($row) < 6) {
        $skipped++;
        continue;
    }

    $emp_code = trim($row[0] ?? '');
    $name = trim($row[1] ?? '');
    $email = trim($row[2] ?? '');
    $dept = trim($row[3] ?? '');
    $designation = trim($row[4] ?? '');
    $password = trim($row[4] ?? '');

    if ($emp_code == '' || $name == '' || $email == '' || $password == '') {
        $skipped++;
        continue;
    }

    /* Email validation */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $skipped++;
        continue;
    }

    /* Encoding fix */
    $emp_code = mb_convert_encoding($emp_code, "UTF-8", "auto");
    $name = mb_convert_encoding($name, "UTF-8", "auto");
    $dept = mb_convert_encoding($dept, "UTF-8", "auto");

    /* Duplicate check */
    $stmt = $conn->prepare("SELECT id FROM users WHERE emp_code=? OR email=?");
    $stmt->bind_param("ss", $emp_code, $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        $skipped++;
        continue;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("
INSERT INTO users (emp_code, name, email, department, designation, password, role, status)
VALUES (?, ?, ?, ?, ?, ?, 'employee', 'active')
");

    $stmt->bind_param("ssssss", $emp_code, $name, $email, $dept, $designation, $hashed_password);
    $stmt->execute();

    $inserted++;
}

fclose($handle);

/* Final message */
$_SESSION['success'] = "Upload Complete: $inserted added, $skipped skipped";

header("Location: bulk_upload.php");
exit();
?>