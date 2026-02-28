<?php
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");

/* ===== STATS ===== */
$total_employees = $conn->query("SELECT COUNT(*) as t FROM users WHERE role='employee'")->fetch_assoc()['t'];

$total_modules = $conn->query("SELECT COUNT(*) as t FROM modules")->fetch_assoc()['t'];

$total_circulars = $conn->query("SELECT COUNT(*) as t FROM circulars WHERE status='active'")->fetch_assoc()['t'];

$not_started = $conn->query("
    SELECT COUNT(*) as t FROM users u
    LEFT JOIN employee_module_progress p ON u.id = p.employee_id
    WHERE u.role='employee' AND p.id IS NULL
")->fetch_assoc()['t'];
?>

<div class="content">

    <!-- WELCOME -->
    <div class="card">
        <h2>Admin Dashboard</h2>
        <p>Welcome to Training & Safety Compliance Management System</p>
    </div>

    <!-- STATS CARDS -->
    <div class="card" style="display:flex; gap:20px; flex-wrap:wrap;">

        <div class="stat-box">
            👨‍🏭 Employees  
            <h3><?php echo $total_employees; ?></h3>
        </div>

        <div class="stat-box">
            📚 Training Modules  
            <h3><?php echo $total_modules; ?></h3>
        </div>

        <div class="stat-box">
            🛡 Active Circulars  
            <h3><?php echo $total_circulars; ?></h3>
        </div>

        <div class="stat-box" style="background:#ffe5e5;">
            ⚠ Not Started Training  
            <h3><?php echo $not_started; ?></h3>
        </div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="card">
        <h3>Quick Actions</h3>
        <a href="add_module.php" class="btn">+ Add Module</a>
        <a href="add_employee.php" class="btn">+ Add Employee</a>
        <a href="add_circular.php" class="btn">+ Add Circular</a>
        <a href="reports.php" class="btn">📊 View Reports</a>
    </div>

</div>

<?php include("../includes/footer.php"); ?>
