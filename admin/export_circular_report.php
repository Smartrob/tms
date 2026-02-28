<?php
include("../config/db.php");

$emp = $_GET['employee'] ?? '';
$circ = $_GET['circular'] ?? '';

$where = "WHERE u.role='employee'";
if($emp!='') $where.=" AND u.id='$emp'";
if($circ!='') $where.=" AND c.id='$circ'";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Circular_Report.xls");

echo "Circular\tEmp Code\tName\tStatus\n";

$res = $conn->query("
    SELECT c.title, u.name, u.emp_code, a.acknowledged_at
    FROM users u
    CROSS JOIN circulars c
    LEFT JOIN circular_acknowledgements a
    ON u.id=a.employee_id AND c.id=a.circular_id
    $where
");

while($r=$res->fetch_assoc()){
    $status = $r['acknowledged_at'] ? "Acknowledged" : "Pending";
    echo "{$r['title']}\t{$r['emp_code']}\t{$r['name']}\t$status\n";
}
exit();
?>
