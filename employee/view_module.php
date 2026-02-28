<?php
include("../includes/header.php");
include("../includes/sidebar_employee.php");
include("../config/db.php");

$id = $_GET['id'];
$emp_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
INSERT IGNORE INTO employee_module_progress
(employee_id, module_id)
VALUES (?, ?)
");
$stmt->bind_param("ii", $emp_id, $id);
$stmt->execute();

// $conn->query("UPDATE employee_module_progress 
//               SET pdf_opened=1 
//               WHERE employee_id='$emp_id' AND module_id='$id'");


$res = $conn->query("SELECT * FROM modules WHERE id='$id'");
$module = $res->fetch_assoc();
?>

<div class="content">
    <div class="card">
        <h2><?php echo $module['title']; ?></h2>
        <p><?php echo $module['description']; ?></p>
        <a href="open_pdf.php?id=<?php echo $id; ?>" target="_blank" class="btn">
            Open PDF
        </a>

        <br><br>
        <a href="quiz.php?id=<?php echo $id; ?>" class="btn">Take Quiz</a>
    </div>
</div>

<?php include("../includes/footer.php"); ?>