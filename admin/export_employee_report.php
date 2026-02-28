<?php
include("../config/db.php");

$emp_id = $_GET['id'];

$emp = $conn->query("SELECT emp_code, name FROM users WHERE id='$emp_id'")->fetch_assoc();

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Training_Report_{$emp['emp_code']}.xls");

echo "Employee Name\t{$emp['name']}\n";
echo "Employee Code\t{$emp['emp_code']}\n\n";

echo "Module\tStatus\tMarks\tAttempts\tCompletion Date\n";

$sql = "SELECT m.title, p.status, p.marks, p.attempts, p.completion_date
        FROM modules m
        LEFT JOIN employee_module_progress p 
        ON m.id = p.module_id AND p.employee_id='$emp_id'";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {

    if ($row['status'] == 'completed') {
        $status = "Completed";
    } elseif ($row['status'] == 'pending') {
        $status = "In Progress";
    } else {
        $status = "Not Started";
    }

    $marks = $row['marks'] ? $row['marks']."%" : "-";
    $attempts = $row['attempts'] ? $row['attempts'] : "-";
    $date = $row['completion_date'] ? $row['completion_date'] : "-";

    echo "{$row['title']}\t$status\t$marks\t$attempts\t$date\n";
}

exit();
?>
