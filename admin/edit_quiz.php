<?php
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");

$id = $_GET['id'];

$q = $conn->query("SELECT * FROM quizzes WHERE id='$id'")
          ->fetch_assoc();

if(isset($_POST['update'])) {

    $question = $_POST['question'];
    $opt1 = $_POST['option1'];
    $opt2 = $_POST['option2'];
    $opt3 = $_POST['option3'];
    $opt4 = $_POST['option4'];
    $correct = $_POST['correct_option'];

    $stmt = $conn->prepare("
        UPDATE quizzes 
        SET question=?, option1=?, option2=?, option3=?, option4=?, correct_option=?
        WHERE id=?
    ");

    $stmt->bind_param("ssssssi", $question,$opt1,$opt2,$opt3,$opt4,$correct,$id);
    $stmt->execute();

    header("Location: quiz_list.php?module_id=".$q['module_id']);
    exit();
}
?>

<div class="content">
<div class="card">
<h2>Edit Quiz Question</h2>

<form method="POST">

<label>Question</label>
<textarea name="question" required><?php echo $q['question']; ?></textarea>

<label>Option 1</label>
<input type="text" name="option1" value="<?php echo $q['option1']; ?>" required>

<label>Option 2</label>
<input type="text" name="option2" value="<?php echo $q['option2']; ?>" required>

<label>Option 3</label>
<input type="text" name="option3" value="<?php echo $q['option3']; ?>" required>

<label>Option 4</label>
<input type="text" name="option4" value="<?php echo $q['option4']; ?>" required>

<label>Correct Option (1-4)</label>
<input type="number" name="correct_option" min="1" max="4"
       value="<?php echo $q['correct_option']; ?>" required>

<br><br>
<button type="submit" name="update">Update Question</button>

</form>
</div>
</div>

<?php include("../includes/footer.php"); ?>
