<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_employee.php"); ?>
<?php include("../config/db.php");

$emp_id = $_SESSION['user_id'];

/* MODULE PROGRESS */
$sql = "
SELECT 
    m.title, 
    COALESCE(p.status, 'pending') as status,
    COALESCE(p.marks, 0) as marks,
    COALESCE(p.attempts, 0) as attempts,
    p.completion_date
FROM modules m
LEFT JOIN employee_module_progress p 
ON m.id = p.module_id 
AND p.employee_id = '$emp_id'
ORDER BY m.id DESC
";
$modules = $conn->query($sql);

/* CIRCULAR PROGRESS */
$circulars = $conn->query("
    SELECT c.title, a.acknowledged_at
    FROM circulars c
    LEFT JOIN circular_acknowledgements a
    ON c.id = a.circular_id AND a.employee_id='$emp_id'
");
?>

<div class="content">

    <!-- TRAINING PROGRESS -->
    <div class="card">
        <h2>My Training Progress</h2>
        <p>Track your completed and pending modules</p>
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
            if ($modules->num_rows > 0) {
                while ($row = $modules->fetch_assoc()) {

                    $status = ($row['status'] == 'completed')
                        ? "<span class='completed'>Completed</span>"
                        : "<span class='pending'>Pending</span>";

                    echo "<tr>
                            <td>{$row['title']}</td>
                            <td>$status</td>
                            <td>{$row['marks']}%</td>
                            <td>{$row['attempts']}</td>
                            <td>{$row['completion_date']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No training started yet</td></tr>";
            }
            ?>
        </table>
    </div>


    <!-- SAFETY CIRCULAR PROGRESS -->
    <div class="card">
        <h2>Safety Circular Acknowledgement</h2>
        <p>Records of safety circulars you have acknowledged</p>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>Circular</th>
                <th>Status</th>
                <th>Acknowledged On</th>
            </tr>

            <?php
            while ($c = $circulars->fetch_assoc()) {

                if ($c['acknowledged_at']) {
                    $status = "<span class='completed'>Acknowledged</span>";
                    $date = $c['acknowledged_at'];
                } else {
                    $status = "<span class='pending'>Pending</span>";
                    $date = "-";
                }

                echo "<tr>
                        <td>{$c['title']}</td>
                        <td>$status</td>
                        <td>$date</td>
                      </tr>";
            }
            ?>
        </table>
    </div>

</div>

<?php include("../includes/footer.php"); ?>