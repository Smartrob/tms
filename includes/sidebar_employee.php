<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- <div class="sidebar">
    <a href="dashboard.php" class="active">Dashboard</a>
    <a href="modules.php">My Modules</a>
    <a href="circulars.php">Safety Circulars</a>
    <a href="my_progress.php">My Progress</a>
</div> -->
<div class="sidebar">
    <a href="dashboard.php" class="<?php if ($current_page == 'dashboard.php')
        echo 'active'; ?>">
        Dashboard
    </a>
    <a href="profile.php" class="<?php if ($current_page == 'profile.php')
        echo 'active'; ?>">
        Profile
    </a>
    <a href="modules.php" class="<?php if ($current_page == 'modules.php')
        echo 'active'; ?>">
        My Modules
    </a>
    <a href="circulars.php" class="<?php if ($current_page == 'circulars.php')
        echo 'active'; ?>">
        My Circulars
    </a>
    <a href="my_progress.php" class="<?php if ($current_page == 'my_progress.php')
        echo 'active'; ?>">
        My Progess
    </a>

</div>