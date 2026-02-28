<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_admin.php"); ?>
<?php include("../config/db.php"); ?>

<div class="content">

    <div class="card">
        <h2 style="margin-bottom: 10px">Employees Training Status</h2>
        <a href="add_employee.php" class="btn">+ Add Employee</a>
        <a href="bulk_upload.php" class="btn">+ Add Bulk Employees</a>
    </div>

    <form method="GET" class="filter-bar">
        <input type="text" name="search" placeholder="Search name or code">
        <select name="dept">
            <option value="">All Departments</option>
            <?php
            $d = $conn->query("SELECT DISTINCT department FROM users WHERE role='employee'");
            while ($row = $d->fetch_assoc()) {
                echo "<option value='{$row['department']}'>{$row['department']}</option>";
            }
            ?>
        </select>
        <button type="submit">Filter</button>
    </form>


    <div class="card">
        <table>
            <tr>
                <th>Emp Code</th>
                <th>Name</th>
                <th>Department</th>
                <th>Total Modules</th>
                <th>Completed</th>
                <th>Pending</th>
                <th>Activity Status</th>
                <th>Details</th>
                <th>Password</th>
                <th>Status</th>
            </tr>

            <?php
            $total_modules = $conn->query("SELECT COUNT(*) as total FROM modules")->fetch_assoc()['total'];

            /* FILTER LOGIC */
            $search = $_GET['search'] ?? '';
            $dept = $_GET['dept'] ?? '';

            $where = "WHERE role='employee'";

            if ($search != '') {
                $where .= " AND (name LIKE '%$search%' OR emp_code LIKE '%$search%')";
            }

            if ($dept != '') {
                $where .= " AND department='$dept'";
            }

            $employees = $conn->query("SELECT id, emp_code, name, department, status FROM users $where");

            while ($e = $employees->fetch_assoc()) {

                $emp_id = $e['id'];

                $completed = $conn->query("
        SELECT COUNT(*) as done 
        FROM employee_module_progress 
        WHERE employee_id='$emp_id' AND status='completed'
    ")->fetch_assoc()['done'];

                $attempted = $conn->query("
        SELECT COUNT(*) as atp 
        FROM employee_module_progress 
        WHERE employee_id='$emp_id'
    ")->fetch_assoc()['atp'];

                $pending = $total_modules - $completed;

                if ($attempted == 0) {
                    $activity = "<span class='not-started'>No Quiz Attempt</span>";
                } elseif ($pending > 0) {
                    $activity = "<span class='in-progress'>In Progress</span>";
                } else {
                    $activity = "<span class='completed'>All Completed</span>";
                }

                echo "<tr>
            <td>{$e['emp_code']}</td>
            <td>{$e['name']}</td>
            <td>{$e['department']}</td>
            <td>$total_modules</td>
            <td class='completed'>$completed</td>
            <td class='pending'>$pending</td>
            <td>$activity</td>
            <td><a href='employee_detail.php?id={$emp_id}' class='btn'>View</a></td>
            <td><a href='reset_password.php?id={$emp_id}' class='edit'>Reset</a></td>
            <td>
                <a href='toggle_status.php?id={$emp_id}'>
                    <span class='" . ($e['status'] == 'active' ? 'completed' : 'pending') . "'>
                        {$e['status']}
                    </span>
                </a>
            </td>
          </tr>";
            }
            ?>

        </table>
    </div>

</div>

<?php include("../includes/footer.php"); ?>