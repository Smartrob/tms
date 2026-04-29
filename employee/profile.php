<?php
include("../includes/header.php");
include("../includes/sidebar_employee.php");
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$emp_id = $_SESSION['user_id'];

/* Fetch user data */
$stmt = $conn->prepare("
    SELECT emp_code, name, department, email, designation, password 
    FROM users 
    WHERE id=?
");
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

/* UPDATE PROFILE */
if (isset($_POST['update_profile'])) {

    $name = $_POST['name'];
    $department = $_POST['department'];
    $email = $_POST['email'];
    $designation = $_POST['designation'];

    $stmt = $conn->prepare("
        UPDATE users 
        SET name=?, department=?, email=?, designation=? 
        WHERE id=?
    ");
    $stmt->bind_param("ssssi", $name, $department, $email, $designation, $emp_id);
    $stmt->execute();

    echo "<script>alert('Profile Updated Successfully');window.location='profile.php';</script>";
}

/* CHANGE PASSWORD */
if (isset($_POST['change_password'])) {

    $old = $_POST['old_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if (!password_verify($old, $user['password'])) {
        echo "<script>alert('Old password incorrect');</script>";
    } elseif ($new != $confirm) {
        echo "<script>alert('New passwords do not match');</script>";
    } else {

        $hash = password_hash($new, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->bind_param("si", $hash, $emp_id);
        $stmt->execute();

        echo "<script>alert('Password changed successfully');window.location='profile.php';</script>";
    }
}
?>

<div class="content">

<div class="card">
    <h2>My Profile</h2>
</div>

<!-- PROFILE DETAILS -->
<div class="card">
<h3>Profile Details</h3>

<form method="POST">

<label>Employee Code</label>
<input type="text" value="<?php echo $user['emp_code']; ?>" disabled>

<label>Name</label>
<input type="text" name="name" value="<?php echo $user['name']; ?>" required>

<label>Department</label>
<input type="text" name="department" value="<?php echo $user['department']; ?>">

<label>Email</label>
<input type="email" name="email" value="<?php echo $user['email']; ?>">

<label>Designation</label>
<input type="text" name="designation" value="<?php echo $user['designation']; ?>">

<br>
<button type="submit" name="update_profile">Update Profile</button>

</form>
</div>

<!-- CHANGE PASSWORD -->
<div class="card">
<h3>Change Password</h3>

<form method="POST">

<label>Old Password</label>
<input type="password" name="old_password" required>

<label>New Password</label>
<input type="password" name="new_password" required>

<label>Confirm Password</label>
<input type="password" name="confirm_password" required>

<button type="submit" name="change_password">Change Password</button>

</form>
</div>

</div>

<?php include("../includes/footer.php"); ?>