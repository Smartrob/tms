<?php
session_start();
include("../config/db.php");

$emp_code = $_POST['emp_code'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE emp_code='$emp_code' AND status='active'";
$result = $conn->query($sql);

if ($result->num_rows == 1) {
    $user = $result->fetch_assoc();

    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../employee/dashboard.php");
        }
    } else {
        echo "Wrong Password";
    }
} else {
    echo "User not found";
}
?>
