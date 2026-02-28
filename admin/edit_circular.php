<?php
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");

$id = $_GET['id'] ?? '';

if (!is_numeric($id)) {
    header("Location: circulars_list.php");
    exit();
}

/* Fetch circular */
$stmt = $conn->prepare("SELECT * FROM circulars WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: circulars_list.php");
    exit();
}

$circular = $result->fetch_assoc();

/* Update logic */
if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    if (!empty($_FILES['pdf']['name'])) {

        $pdf_name = time() . "_" . $_FILES['pdf']['name'];
        move_uploaded_file($_FILES['pdf']['tmp_name'], "../uploads/" . $pdf_name);

        $stmt = $conn->prepare("
            UPDATE circulars 
            SET title=?, description=?, pdf_file=?, status=? 
            WHERE id=?
        ");
        $stmt->bind_param("ssssi", $title, $description, $pdf_name, $status, $id);

    } else {

        $stmt = $conn->prepare("
            UPDATE circulars 
            SET title=?, description=?, status=? 
            WHERE id=?
        ");
        $stmt->bind_param("sssi", $title, $description, $status, $id);
    }

    $stmt->execute();

    header("Location: circulars_list.php?updated=1");
    exit();
}
?>

<div class="content">
<div class="card">
<h2>Edit Circular</h2>

<form method="POST" enctype="multipart/form-data">

<label>Title</label>
<input type="text" name="title" value="<?php echo $circular['title']; ?>" required>

<label>Description</label>
<textarea name="description"><?php echo $circular['description']; ?></textarea>

<label>Status</label>
<select name="status">
    <option value="active" <?php if($circular['status']=='active') echo 'selected'; ?>>Active</option>
    <option value="inactive" <?php if($circular['status']=='inactive') echo 'selected'; ?>>Inactive</option>
</select>

<label>Replace PDF (optional)</label>
<input type="file" name="pdf">

<br><br>
<button type="submit" name="update">Update Circular</button>

</form>
</div>
</div>

<?php include("../includes/footer.php"); ?>
