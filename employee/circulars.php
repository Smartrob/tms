
<?php if(isset($_GET['success'])): ?>
<div class="success">
Circular acknowledged successfully
</div>
<?php endif; ?>


<?php
include("../includes/header.php");
include("../includes/sidebar_employee.php");
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}



$emp_id = $_SESSION['user_id'];

/* Fetch circulars with acknowledgement in single query (Performance Optimized) */
$stmt = $conn->prepare("
SELECT 
    c.id, 
    c.title, 
    a.pdf_opened, 
    a.acknowledged_at
FROM circulars c
LEFT JOIN circular_acknowledgements a 
    ON c.id = a.circular_id 
    AND a.employee_id = ?
WHERE c.status = 'active'
ORDER BY c.created_at DESC
");

$stmt->bind_param("i", $emp_id);
$stmt->execute();
$res = $stmt->get_result();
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
            if($res->num_rows > 0){

            while ($c = $res->fetch_assoc()) {

                $pdf_opened = $c['pdf_opened'] ?? 0;
                $acknowledged = $c['acknowledged_at'] ?? null;

                /* Already acknowledged */
                if (!empty($acknowledged)) {

                    $status = "<span class='completed'>Acknowledged</span>";

                    $btn = "
                        <a href='open_circular_pdf.php?id={$c['id']}'
                           target='_blank'
                           class='btn'>
                           View PDF
                        </a>
                    ";

                }
                /* PDF opened but not acknowledged */
                elseif ($pdf_opened == 1) {

                    $status = "<span class='in-progress'>Ready to Acknowledge</span>";

                    $btn = "
                        <a href='view_circular.php?id={$c['id']}'
                           class='btn'>
                           Acknowledge
                        </a>
                    ";

                }
                /* Not started */
                else {

                    $status = "<span class='pending'>Read Required</span>";

                    $btn = "
                        <a href='view_circular.php?id={$c['id']}'
                           class='btn'>
                           Read Circular
                        </a>
                    ";
                }

                echo "<tr>
                        <td>".htmlspecialchars($c['title'])."</td>
                        <td>$status</td>
                        <td>$btn</td>
                      </tr>";
            }

            } else {

                echo "<tr>
                        <td colspan='3' style='text-align:center'>
                        No Circulars Available
                        </td>
                      </tr>";
            }
            ?>

        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>