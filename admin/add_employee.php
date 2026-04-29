<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_admin.php"); ?>
<?php include("../config/db.php"); ?>

<div class="content">
    <div class="card">
        <h2>Add New Employee</h2>
        <?php
        if (isset($_SESSION['error'])) {
            echo "<div class='alert error'>" . $_SESSION['error'] . "</div>";
            unset($_SESSION['error']);
        }

        if (isset($_SESSION['success'])) {
            echo "<div class='alert success'>" . $_SESSION['success'] . "</div>";
            unset($_SESSION['success']);
        }
        ?>
        <form action="save_employee.php" method="POST">

            <label>Employee Code</label>
            <input type="text" name="emp_code" required>

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Designation</label>
            <input type="text" name="designation">

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Department</label>
            <input type="text" name="department">

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit">Create Employee</button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>