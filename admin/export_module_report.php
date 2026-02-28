<?php
include("../config/db.php");

$module_id = $_GET['module_id'];
$module = $conn->query("SELECT title FROM modules WHERE id='$module_id'")->fetch_assoc();

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Module_Report.xls");

echo "Module:\t{$module['title']}\n\n";
echo "Emp Code\tName\tStatus\tCompletion Time\n";

$sql = "SELECT u.emp_code, u.name, p.status, p.completion_date
        FROM users u
        LEFT JOIN employee_module_progress p
        ON u.id = p.employee_id AND p.module_id='$module_id'
        WHERE u.role='employee'
        ORDER BY u.name ASC";

$res = $conn->query($sql);

while ($row = $res->fetch_assoc()) {

    if ($row['status'] == 'completed') {
        $status = "Completed";
        $date = $row['completion_date'];
    } else {
        $status = "Pending";
        $date = "-";
    }

    echo "{$row['emp_code']}\t{$row['name']}\t$status\t$date\n";
}

exit();
?>
