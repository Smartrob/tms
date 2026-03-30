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

if (!is_numeric($id)) {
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

/* Check acknowledgement */
$stmt = $conn->prepare("
SELECT pdf_opened, acknowledged_at 
FROM circular_acknowledgements 
WHERE employee_id=? 
AND circular_id=?
");

$stmt->bind_param("ii", $emp_id, $id);
$stmt->execute();
$ack = $stmt->get_result();

$ack_data = $ack->num_rows > 0 ? $ack->fetch_assoc() : null;

$pdf_opened = $ack_data['pdf_opened'] ?? 0;
?>

<div class="content">
<div class="card">

<h2><?php echo htmlspecialchars($c['title']); ?></h2>

<a href="open_circular_pdf.php?id=<?php echo $id; ?>" 
target="_blank"
class="btn btn-primary"
id="openPdfBtn">
Open Circular PDF
</a>

<br><br>

<?php if ($ack_data && !empty($ack_data['acknowledged_at'])): ?>

<div class="completed">
You have already acknowledged this circular
</div>

<?php else: ?>

<?php if(!$pdf_opened): ?>
<div class="pending">
Please open circular PDF first
</div>
<?php else: ?>
<div class="in-progress">
PDF Opened — Please acknowledge
</div>
<?php endif; ?>

<form id="ackForm" action="acknowledge_circular.php" method="POST">

<input type="hidden" name="circular_id" value="<?php echo $id; ?>">

<label>
<input type="checkbox" 
id="agree" 
name="agree" 
value="on"
<?php echo !$pdf_opened ? 'disabled' : ''; ?>
required>

I have read and understood this circular
</label>

<br><br>

<button 
type="submit" 
id="submitBtn" 
class="btn"
<?php echo !$pdf_opened ? 'disabled' : ''; ?>>
Submit Acknowledgement
</button>

</form>

<?php endif; ?>

</div>
</div>

<script>

var pdfOpened = <?php echo $pdf_opened ? 'true' : 'false'; ?>;

var agreeBox = document.getElementById("agree");
var submitBtn = document.getElementById("submitBtn");

if(agreeBox){

agreeBox.addEventListener("change", function() {

if(this.checked && pdfOpened){
submitBtn.disabled = false;
}else{
submitBtn.disabled = true;
}

});

}

/* Reload page when user comes back from PDF */
window.addEventListener("focus", function() {
location.reload();
});

</script>

<?php include("../includes/footer.php"); ?>