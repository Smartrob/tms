<?php
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");

$emp_id = $_GET['id'];

$emp = $conn->query("SELECT emp_code, name FROM users WHERE id='$emp_id'")->fetch_assoc();

$sql = "SELECT m.title, p.status, p.marks, p.attempts, p.completion_date
        FROM modules m
        LEFT JOIN employee_module_progress p 
        ON m.id = p.module_id AND p.employee_id='$emp_id'";

$result = $conn->query($sql);
?>

<div class="content">

    <div class="card">
        <h2>Employee Training Details</h2>
        <p><b>Name:</b> <?php echo $emp['name']; ?></p>
        <p><b>Employee Code:</b> <?php echo $emp['emp_code']; ?></p>
    </div>
    <div class="card">
        <a href="export_employee_report.php?id=<?php echo $emp_id; ?>" class="btn">
            Export Excel
        </a>
    </div>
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
                        <td>{$row['title']}</td>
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