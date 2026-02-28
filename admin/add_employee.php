<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_admin.php"); ?>
<?php include("../config/db.php"); ?>

<div class="content">
    <div class="card">
        <h2>Add New Employee</h2>

        <form action="save_employee.php" method="POST">
            <label>Employee Code</label>
            <input type="text" name="emp_code" required>

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Department</label>
            <input type="text" name="department">

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Create Employee</button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
