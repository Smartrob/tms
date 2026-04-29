<?php
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");

/* Secure ID */
$emp_id = $_GET['id'] ?? '';

if(!is_numeric($emp_id)){
    die("Invalid Employee");
}

/* Fetch Employee Details */
$stmt = $conn->prepare("
SELECT emp_code, name, email, department, designation 
FROM users 
WHERE id=?
");
$stmt->bind_param("i", $emp_id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();

if(!$emp){
    die("Employee not found");
}

/* Fetch Training Data */
$stmt = $conn->prepare("
SELECT m.title, p.status, p.marks, p.attempts, p.completion_date
FROM modules m
LEFT JOIN employee_module_progress p 
ON m.id = p.module_id AND p.employee_id=?
");

$stmt->bind_param("i", $emp_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="content">

    <!-- Employee Details -->
    <div class="card">
        <h2>Employee Training Details</h2>

        <p><b>Name:</b> <?php echo htmlspecialchars($emp['name']); ?></p>
        <p><b>Employee Code:</b> <?php echo htmlspecialchars($emp['emp_code']); ?></p>
        <p><b>Email:</b> <?php echo htmlspecialchars($emp['email'] ?? '-'); ?></p>
        <p><b>Department:</b> <?php echo htmlspecialchars($emp['department'] ?? '-'); ?></p>
        <p><b>Designation:</b> <?php echo htmlspecialchars($emp['designation'] ?? '-'); ?></p>
    </div>

    <!-- Export Button -->
    <div class="card">
        <a href="export_employee_report.php?id=<?php echo $emp_id; ?>" class="btn">
            Export Excel
        </a>
    </div>

    <!-- Training Table -->
    <div class="card">
        <table>
            <tr>
                <th>Module</th>
                <th>Status</th>
                <th>Marks</th>
                <th>Attempts</th>
                <th>Completion Date</th>
            </tr>

            <?php
            while ($row = $result->fetch_assoc()) {

                if ($row['status'] == 'completed') {
                    $status = "<span class='completed'>Completed</span>";
                } elseif ($row['status'] == 'pending') {
                    $status = "<span class='in-progress'>In Progress</span>";
                } else {
                    $status = "<span class='not-started'>Not Started</span>";
                }

                $marks = $row['marks'] ? $row['marks'] . "%" : "-";
                $attempts = $row['attempts'] ? $row['attempts'] : "-";
                $date = $row['completion_date'] ? $row['completion_date'] : "-";

                echo "<tr>
                        <td>".htmlspecialchars($row['title'])."</td>
                        <td>$status</td>
                        <td>$marks</td>
                        <td>$attempts</td>
                        <td>$date</td>
                      </tr>";
            }
            ?>
        </table>
    </div>

</div>

<?php include("../includes/footer.php"); ?>