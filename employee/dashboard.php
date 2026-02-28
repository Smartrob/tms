<?php
include("../includes/header.php");
include("../includes/sidebar_employee.php");
include("../config/db.php");
$emp_id = $_SESSION['user_id'];

/* ===== TRAINING STATS ===== */
$total_modules = $conn->query("SELECT COUNT(*) as t FROM modules")->fetch_assoc()['t'];

$completed_modules = $conn->query("SELECT COUNT(*) as d 
                                   FROM employee_module_progress 
                                   WHERE employee_id='$emp_id' AND status='completed'")
                                   ->fetch_assoc()['d'];

$progress_percent = ($total_modules > 0) ? round(($completed_modules/$total_modules)*100) : 0;

/* ===== CIRCULAR STATS (NO EXPIRY) ===== */
$pending_circulars = $conn->query("
    SELECT COUNT(*) as total
    FROM circulars c
    LEFT JOIN circular_acknowledgements a
    ON c.id = a.circular_id AND a.employee_id='$emp_id'
    WHERE c.status='active'
    AND a.id IS NULL
")->fetch_assoc()['total'];
?>

<div class="content">

    <!-- WELCOME -->
    <div class="card">
        <h2>Welcome, <?php echo $_SESSION['name']; ?> 👋</h2>
        <p>This is your training and safety compliance dashboard.</p>
    </div>

    <!-- CIRCULAR ALERT -->
    <?php if ($pending_circulars > 0) { ?>
        <div class="card" style="border-left:5px solid red;">
            <strong>⚠ You have <?php echo $pending_circulars; ?> pending safety circular(s).</strong>
            <br><a href="circulars.php" class="btn">View Circulars</a>
        </div>
    <?php } ?>

    <!-- TRAINING PROGRESS -->
    <div class="card">
        <h3>Your Training Completion</h3>
        <div class="progress-bar">
            <div class="progress-fill" style="width: <?php echo $progress_percent; ?>%">
                <?php echo $progress_percent; ?>%
            </div>
        </div>
        <p><?php echo $completed_modules; ?> of <?php echo $total_modules; ?> modules completed</p>
    </div>

    <!-- QUICK LINKS -->
    <div class="card">
        <h3>Quick Actions</h3>
        <a href="modules.php" class="btn">📚 My Modules</a>
        <a href="my_progress.php" class="btn">📊 My Progress</a>
        <a href="circulars.php" class="btn">🛡 Safety Circulars</a>
    </div>

</div>

<?php include("../includes/footer.php"); ?>
