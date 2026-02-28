<?php
include("../includes/header.php");
include("../includes/sidebar_employee.php");
include("../config/db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'] ?? '';
$emp_id = $_SESSION['user_id'];

if ($id == '') {
    header("Location: circulars.php");
    exit();
}

/* Fetch circular */
$stmt = $conn->prepare("SELECT id, title FROM circulars WHERE id=? AND status='active'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: circulars.php");
    exit();
}

$c = $result->fetch_assoc();

/* Check acknowledgement status */
$ack = $conn->query("
    SELECT pdf_opened, acknowledged_at
    FROM circular_acknowledgements
    WHERE employee_id='$emp_id' AND circular_id='$id'
");

$ack_data = $ack->num_rows > 0 ? $ack->fetch_assoc() : null;
?>

<div class="content">
    <div class="card">
        <h2><?php echo htmlspecialchars($c['title']); ?></h2>

        <!-- PDF Open Button -->
        <a href="open_circular_pdf.php?id=<?php echo $id; ?>"
           target="_blank"
           class="btn">
           Open PDF
        </a>

        <br><br>

        <?php if ($ack_data && !empty($ack_data['acknowledged_at'])): ?>

            <div class="completed">
                You have already acknowledged this circular.
            </div>

        <?php else: ?>

            <form action="acknowledge_circular.php" method="POST">
                <input type="hidden" name="circular_id" value="<?php echo $id; ?>">

                <label>
                    <input type="checkbox" name="agree" required>
                    I have read and understood this safety circular
                </label>

                <br><br>
                <button type="submit">Submit</button>
            </form>

        <?php endif; ?>

    </div>
</div>

<?php include("../includes/footer.php"); ?>
