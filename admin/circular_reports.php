<?php 
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");

/* FILTER VALUES */
$emp_filter = $_GET['employee'] ?? '';
$circ_filter = $_GET['circular'] ?? '';

$where = "WHERE u.role='employee'";

if ($emp_filter != '') {
    $where .= " AND u.id='$emp_filter'";
}

if ($circ_filter != '') {
    $where .= " AND c.id='$circ_filter'";
}
?>

<div class="content">

<div class="card">
    <h2>Safety Circular Acknowledgement Report</h2>
</div>

<!-- FILTER BAR -->
<div class="card">
<form method="GET" class="filter-bar">

    <select name="employee">
        <option value="">All Employees</option>
        <?php
        $emps = $conn->query("SELECT id,name FROM users WHERE role='employee'");
        while($e = $emps->fetch_assoc()){
            $sel = ($emp_filter==$e['id'])?'selected':'';
            echo "<option value='{$e['id']}' $sel>{$e['name']}</option>";
        }
        ?>
    </select>

    <select name="circular">
        <option value="">All Circulars</option>
        <?php
        $circs = $conn->query("SELECT id,title FROM circulars");
        while($c = $circs->fetch_assoc()){
            $sel = ($circ_filter==$c['id'])?'selected':'';
            echo "<option value='{$c['id']}' $sel>{$c['title']}</option>";
        }
        ?>
    </select>

    <button type="submit">Filter</button>
    <a href="export_circular_report.php?employee=<?php echo $emp_filter; ?>&circular=<?php echo $circ_filter; ?>" class="btn">Export Excel</a>
</form>
</div>
<!-- EMPLOYEE SUMMARY -->
<div class="card">
<h3>Employee-wise Summary</h3>

<table>
<tr>
<th>Emp Code</th>
<th>Employee Name</th>
<th>Acknowledged</th>
<th>Pending</th>
</tr>

<?php
$summary = $conn->query("
    SELECT 
        u.emp_code,
        u.name,
        SUM(CASE WHEN a.id IS NOT NULL THEN 1 ELSE 0 END) as done,
        SUM(CASE WHEN a.id IS NULL THEN 1 ELSE 0 END) as pending
    FROM users u
    CROSS JOIN circulars c
    LEFT JOIN circular_acknowledgements a
    ON u.id = a.employee_id 
    AND c.id = a.circular_id
    WHERE u.role='employee'
    GROUP BY u.id, u.emp_code, u.name
    ORDER BY u.emp_code ASC
");

while($s = $summary->fetch_assoc()){

    echo "<tr>
            <td>{$s['emp_code']}</td>
            <td>{$s['name']}</td>
            <td class='completed'>{$s['done']}</td>
            <td class='pending'>{$s['pending']}</td>
          </tr>";
}
?>
</table>

</div>

<!-- DETAILED LIST -->
<div class="card">
<h3>Detailed Circular Status</h3>
<table>
<tr>
<th>Circular</th>
<th>Emp Code</th>
<th>Name</th>
<th>Status</th>
</tr>

<?php
$res = $conn->query("
    SELECT c.title, u.name, u.emp_code, a.acknowledged_at
    FROM users u
    CROSS JOIN circulars c
    LEFT JOIN circular_acknowledgements a
    ON u.id=a.employee_id AND c.id=a.circular_id
    $where
    ORDER BY c.title, u.name
");

while ($row = $res->fetch_assoc()) {

    $status = ($row['acknowledged_at'])
        ? "<span class='completed'>Acknowledged</span>"
        : "<span class='pending'>Pending</span>";

    echo "<tr>
            <td>{$row['title']}</td>
            <td>{$row['emp_code']}</td>
            <td>{$row['name']}</td>
            <td>$status</td>
          </tr>";
}
?>
</table>
</div>

</div>

<?php include("../includes/footer.php"); ?>
