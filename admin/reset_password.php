<?php include("../includes/header.php"); ?>
<?php include("../config/db.php");

$id = $_GET['id'];
?>

<div class="content">
    <div class="card">
        <h2>Reset Password</h2>
        <form action="update_password.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <label>New Password</label>
            <input type="password" name="password" required>
            <button type="submit">Update Password</button>
        </form>
    </div>
</div>
