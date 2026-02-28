<?php
include("../includes/header.php");
include("../includes/sidebar_employee.php");
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$emp_id = $_SESSION['user_id'];

$res = $conn->query("SELECT id, title FROM circulars WHERE status='active'");
?>

<div class="content">
    <div class="card">
        <h2>Safety Circulars</h2>
        <p>Please read each circular before acknowledging.</p>

        <table>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            while ($c = $res->fetch_assoc()) {

                // Fetch acknowledgement data (DO NOT insert here)
                $ack = $conn->query("
                    SELECT pdf_opened, acknowledged_at
                    FROM circular_acknowledgements
                    WHERE employee_id='$emp_id'
                    AND circular_id='{$c['id']}'
                ");

                if ($ack && $ack->num_rows > 0) {

                    $data = $ack->fetch_assoc();

                    // Already acknowledged
                    if (!empty($data['acknowledged_at'])) {

                        $status = "<span class='completed'>Acknowledged</span>";

                        $btn = "
                            <a href='open_circular_pdf.php?id={$c['id']}'
                               target='_blank'
                               class='btn'>
                               View PDF
                            </a>
                        ";

                    }
                    // PDF opened but not acknowledged
                    elseif ($data['pdf_opened'] == 1) {

                        $status = "<span class='in-progress'>Ready to Acknowledge</span>";

                        $btn = "
                            <a href='view_circular.php?id={$c['id']}'
                               class='btn'>
                               Acknowledge
                            </a>
                        ";
                    }
                    // Not read yet
                    else {

                        $status = "<span class='pending'>Read Required</span>";

                        $btn = "
                            <a href='view_circular.php?id={$c['id']}'
                               class='btn'>
                               Read Circular
                            </a>
                        ";
                    }

                } else {

                    // No record yet
                    $status = "<span class='pending'>Not Started</span>";

                    $btn = "
                        <a href='view_circular.php?id={$c['id']}'
                           class='btn'>
                           Read Circular
                        </a>
                    ";
                }

                echo "<tr>
                        <td>{$c['title']}</td>
                        <td>$status</td>
                        <td>$btn</td>
                      </tr>";
            }
            ?>

        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
