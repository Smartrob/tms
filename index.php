<?php
session_start();

/* Agar already login hai to role ke hisaab se redirect */
if (isset($_SESSION['user_id'])) {

    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/dashboard.php");
        exit();
    } 
    elseif ($_SESSION['role'] == 'employee') {
        header("Location: employee/dashboard.php");
        exit();
    }
}

/* Agar login nahi hai to login page */
header("Location: auth/login.php");
exit();
?>
