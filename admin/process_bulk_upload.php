<?php
include("../config/db.php");

if (!isset($_FILES['file']) || $_FILES['file']['error'] != 0) {
    die("File upload failed.");
}

$file = $_FILES['file']['tmp_name'];

$handle = fopen($file, "r");

if ($handle === false) {
    die("Unable to read file.");
}

$rowNumber = 0;

while (($row = fgetcsv($handle, 1000, ",", '"', "\\")) !== false) {

    $rowNumber++;

    // Skip header row
    if ($rowNumber == 1) {
        continue;
    }

    // Skip empty rows
    if (count($row) < 4) {
        continue;
    }

    $emp_code = trim($row[0] ?? '');
    $name     = trim($row[1] ?? '');
    $dept     = trim($row[2] ?? '');
    $password = trim($row[3] ?? '');

    if ($emp_code == '' || $name == '' || $password == '') {
        continue; // skip invalid rows
    }

    // Convert encoding to UTF-8 (fix Excel encoding issue)
    $emp_code = mb_convert_encoding($emp_code, "UTF-8", "auto");
    $name     = mb_convert_encoding($name, "UTF-8", "auto");
    $dept     = mb_convert_encoding($dept, "UTF-8", "auto");

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prevent duplicate emp_code
    $check = $conn->query("SELECT id FROM users WHERE emp_code='$emp_code'");
    if ($check->num_rows > 0) {
        continue;
    }

    $stmt = $conn->prepare("
        INSERT INTO users (emp_code, name, department, password, role, status)
        VALUES (?, ?, ?, ?, 'employee', 'active')
    ");

    $stmt->bind_param("ssss", $emp_code, $name, $dept, $hashed_password);
    $stmt->execute();
}

fclose($handle);

header("Location: employees.php?upload=success");
exit();
?>
