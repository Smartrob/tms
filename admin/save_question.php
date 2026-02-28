<?php
include("../config/db.php");

$module_id = $_POST['module_id'];
$question = $_POST['question'];
$o1 = $_POST['option1'];
$o2 = $_POST['option2'];
$o3 = $_POST['option3'];
$o4 = $_POST['option4'];
$correct = $_POST['correct_option'];

$sql = "INSERT INTO quizzes 
(module_id, question, option1, option2, option3, option4, correct_option)
VALUES ('$module_id', '$question', '$o1', '$o2', '$o3', '$o4', '$correct')";

if ($conn->query($sql)) {
    header("Location: quiz_manage.php?success=1");
} else {
    echo "Error saving question";
}
?>
