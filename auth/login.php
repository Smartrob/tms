<?php session_start(); ?>
<!DOCTYPE html>
<html>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Employee Training Portal</title>
    <link rel="stylesheet" href="../assets/login.css">
    <link rel="icon" type="image/png" href="../assets/img/favicon.png">
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="company-name">IndianOil Skytanking</div>
    </div>

    <!-- LOGIN BOX -->
    <div class="login-container">
        <div class="login-box">
            <h2>Employee Training Portal</h2>
            <p class="subtitle">Login to continue</p>

            <form action="login_process.php" method="POST">
                <input type="text" name="emp_code" placeholder="Employee Code" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <div class="footer-content">
            © <?php echo date("Y"); ?> All Rights Reserved |
            Developed by
            <a href="https://technicalraven.netlify.app" target="_blank">
                Technical Raven
            </a>
        </div>
    </div>


</body>

</html>