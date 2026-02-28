<?php
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");

$id = $_GET['id'] ?? '';

if (!is_numeric($id)) {
    header("Location: modules_list.php");
    exit();
}

/* Fetch module */
$stmt = $conn->prepare("SELECT * FROM modules WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: modules_list.php");
    exit();
}

$module = $result->fetch_assoc();

/* Update Logic */
if (isset($_POST['update'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];

    if (!empty($_FILES['pdf']['name'])) {

        $pdf_name = time() . "_" . $_FILES['pdf']['name'];
        move_uploaded_file($_FILES['pdf']['tmp_name'], "../uploads/" . $pdf_name);

        $stmt = $conn->prepare("
            UPDATE modules 
            SET title=?, description=?, pdf_file=? 
            WHERE id=?
        ");
        $stmt->bind_param("sssi", $title, $description, $pdf_name, $id);

    } else {

        $stmt = $conn->prepare("
            UPDATE modules 
            SET title=?, description=? 
            WHERE id=?
        ");
        $stmt->bind_param("ssi", $title, $description, $id);
    }

    $stmt->execute();

    header("Location: modules_list.php?updated=1");
    exit();
}
?>

<div class="content">
<div class="card">
<h2>Edit Module</h2>

<form method="POST" enctype="multipart/form-data">

<label>Title</label>
<input type="text" name="title" value="<?php echo $module['title']; ?>" required>

<label>Description</label>
<textarea name="description"><?php echo $module['description']; ?></textarea>

<label>Replace PDF (optional)</label>
<input type="file" name="pdf">

<br><br>
<button type="submit" name="update">Update Module</button>

</form>
</div>
</div>

<?php include("../includes/footer.php"); ?>
