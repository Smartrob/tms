<?php
session_start();
include("../config/db.php");

$emp_id = $_SESSION['user_id'];
$module_id = $_POST['module_id'];
$answers = $_POST['ans'];

$total = 0;
$correct = 0;

foreach ($answers as $qid => $ans) {
    $q = $conn->query("SELECT correct_option FROM quizzes WHERE id='$qid'");
    $data = $q->fetch_assoc();
    if ($ans == $data['correct_option']) {
        $correct++;
    }
    $total++;
}

$marks = ($correct / $total) * 100;

$module = $conn->query("SELECT passing_marks FROM modules WHERE id='$module_id'");
$pass_mark = $module->fetch_assoc()['passing_marks'];

$status = ($marks >= $pass_mark) ? 'completed' : 'pending';

$conn->query("UPDATE employee_module_progress 
              SET attempts = attempts+1, marks='$marks', status='$status',
              completion_date = NOW()
              WHERE employee_id='$emp_id' AND module_id='$module_id'");

echo "<script>alert('Your Score: $marks%'); window.location='modules.php';</script>";
?>
