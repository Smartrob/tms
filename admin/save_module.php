<?php
include("../config/db.php");

$title = $_POST['title'];
$description = $_POST['description'];
$passing_marks = $_POST['passing_marks'];

$pdf_name = $_FILES['pdf']['name'];
$pdf_tmp = $_FILES['pdf']['tmp_name'];

$upload_dir = "../uploads/modules_pdf/";

// ✅ Folder nahi hai to bana do
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$pdf_path = $upload_dir . time() . "_" . basename($pdf_name);

if (move_uploaded_file($pdf_tmp, $pdf_path)) {

    $sql = "INSERT INTO modules (title, description, pdf_file, passing_marks)
            VALUES ('$title', '$description', '$pdf_path', '$passing_marks')";

    if ($conn->query($sql)) {
        header("Location: modules_list.php?success=1");
        exit();
    } else {
        echo "DB Error: " . $conn->error;
    }

} else {
    echo "File upload failed. Check folder path & permission.";
}
?>
