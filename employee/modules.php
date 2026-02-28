<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_employee.php"); ?>
<?php include("../config/db.php");

$emp_id = $_SESSION['user_id'];
?>

<div class="content">
    <div class="card">
        <h2>My Training Modules</h2>
        <p>Complete each module by reading and passing the quiz.</p>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>Module</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            $modules = $conn->query("SELECT * FROM modules");

            while ($m = $modules->fetch_assoc()) {

                $check = $conn->query("SELECT * FROM employee_module_progress 
                                       WHERE employee_id='$emp_id' AND module_id='{$m['id']}'");

                if ($check->num_rows == 0) {
                    // Never opened
                    $status = "<span class='pending'>Not Started</span>";
                    $btn = "<a href='view_module.php?id={$m['id']}' class='btn'>📖 Start Learning</a>";

                } else {
                    $data = $check->fetch_assoc();

                    if ($data['status'] == 'completed') {
                        // Completed
                        $status = "<span class='completed'>Completed</span>";
                        $btn = "<a href='{$m['pdf_file']}' target='_blank' class='btn'>View PDF</a>";

                    } elseif ($data['pdf_opened'] == 0) {
                        // PDF not read yet
                        $status = "<span class='pending'>Read Required</span>";
                        $btn = "<a href='view_module.php?id={$m['id']}' class='btn'>📖 Read Module</a>";

                    } else {
                        // Read but quiz not passed
                        $status = "<span class='in-progress'>Quiz Retry</span>";
                        $btn = "
                            <a href='view_module.php?id={$m['id']}' class='btn'>📖 Read Again</a>
                            <a href='quiz.php?id={$m['id']}' class='btn'>📝 Take Quiz</a>
                        ";
                    }
                }

                echo "<tr>
                        <td>{$m['title']}</td>
                        <td>$status</td>
                        <td>$btn</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
