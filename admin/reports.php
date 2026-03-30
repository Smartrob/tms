<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_admin.php"); ?>
<?php include("../config/db.php"); ?>

<div class="content">

    <div class="card">
        <h2>Training Progress Reports</h2>
        <p>Monitor employee learning performance</p>
    </div>

    <div class="card">
        <h3>Module Wise Employee Status</h3>

        <form method="GET">
            <label>Select Module:</label>
            <select name="module_id" onchange="this.form.submit()">
                <option value="">-- Select Module --</option>
                <?php
                $mods = $conn->query("SELECT id, title FROM modules");
                while ($m = $mods->fetch_assoc()) {
                    $sel = (isset($_GET['module_id']) && $_GET['module_id'] == $m['id']) ? "selected" : "";
                    echo "<option value='{$m['id']}' $sel>{$m['title']}</option>";
                }
                ?>
            </select>
        </form>

        <?php
        if (isset($_GET['module_id'])) {
            $module_id = $_GET['module_id'];

            echo "<br><a href='export_module_report.php?module_id=$module_id' class='btn'>Export Excel</a><br><br>";

            echo "<table>
            <tr>
                <th>Emp Code</th>
                <th>Name</th>
                <th>Status</th>
                <th>Completion Time</th>
            </tr>";

            $sql = "SELECT u.emp_code, u.name, p.status, p.completion_date
            FROM users u
            LEFT JOIN employee_module_progress p
            ON u.id = p.employee_id AND p.module_id='$module_id'
            WHERE u.role='employee'
            ORDER BY u.name ASC";

            $res = $conn->query($sql);

            while ($row = $res->fetch_assoc()) {

                if ($row['status'] == 'completed') {
                    $status = "<span class='completed'>Completed</span>";
                    $date = $row['completion_date'];
                } else {
                    $status = "<span class='pending'>Pending</span>";
                    $date = "-";
                }

                echo "<tr>
                <td>{$row['emp_code']}</td>
                <td>{$row['name']}</td>
                <td>$status</td>
                <td>$date</td>
              </tr>";
            }

            echo "</table>";
        }
        ?>
    </div>

    <!-- MODULE WISE SUMMARY -->
    <div class="card">
        <h3>Module Completion Summary</h3>
        <table>
            <tr>
                <th>Module</th>
                <th>Total Employees</th>
                <th>Completed</th>
                <th>Pending</th>
            </tr>

            <?php
            $modules = $conn->query("SELECT id, title FROM modules");

            while ($m = $modules->fetch_assoc()) {

                $total = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='employee'")->fetch_assoc()['total'];

                $completed = $conn->query("SELECT COUNT(*) as done 
                    FROM employee_module_progress 
                    WHERE module_id='{$m['id']}' AND status='completed'")->fetch_assoc()['done'];

                $pending = $total - $completed;

                echo "<tr>
                        <td>{$m['title']}</td>
                        <td>$total</td>
                        <td class='completed'>$completed</td>
                        <td class='pending'>$pending</td>
                      </tr>";
            }
            ?>
        </table>
    </div>



    <!-- EMPLOYEE WISE REPORT -->
    <div class="card">
        <h3>Employee-wise Progress</h3>

        <table>
            <tr>
                <th>Emp Code</th>
                <th>Employee Name</th>
                <th>Module</th>
                <th>Status</th>
                <th>Marks</th>
                <th>Attempts</th>
            </tr>

            <?php
            $sql = "SELECT 
                    u.emp_code,
                    u.name, 
                    m.title, 
                    COALESCE(p.status,'pending') as status, 
                    COALESCE(p.marks,0) as marks, 
                    COALESCE(p.attempts,0) as attempts
                FROM employee_module_progress p
                JOIN users u ON u.id = p.employee_id
                JOIN modules m ON m.id = p.module_id
                ORDER BY u.emp_code ASC";

            $result = $conn->query($sql);

            while ($row = $result->fetch_assoc()) {

                if ($row['status'] == 'completed') {
                    $status = "<span class='completed'>Completed</span>";
                } else {
                    $status = "<span class='pending'>Pending</span>";
                }

                echo "<tr>
                    <td>{$row['emp_code']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['title']}</td>
                    <td>$status</td>
                    <td>{$row['marks']}%</td>
                    <td>{$row['attempts']}</td>
                  </tr>";
            }
            ?>

        </table>
    </div>


</div>

<?php include("../includes/footer.php"); ?>