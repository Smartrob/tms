
<?php
 include("../auth/check_auth.php"); ?>
<link rel="stylesheet" href="../assets/dashboard.css">
<link rel="icon" type="image/png" href="../assets/img/favicon.png">



<div class="header">
    <div class="logo"><span style="color: black">IndianOil </span><span style="color: blue">Sky</span><span style="color: red">tanking</span></div>
    <span class="menu-toggle" onclick="toggleSidebar()">☰</span>
    <div class="user-info">
        Welcome, <?php echo $_SESSION['name']; ?> |
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>

