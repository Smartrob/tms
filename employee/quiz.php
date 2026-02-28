<?php
include("../includes/header.php");
include("../includes/sidebar_employee.php");
include("../config/db.php");

$emp_id    = $_SESSION['user_id'];
$module_id = $_GET['id'] ?? '';

if ($module_id == '') {
    header("Location: modules.php");
    exit();
}

/* Ensure progress row exists */
$conn->query("INSERT IGNORE INTO employee_module_progress (employee_id, module_id)
              VALUES ('$emp_id', '$module_id')");

/* Get progress */
$progress = $conn->query("
    SELECT pdf_opened, status 
    FROM employee_module_progress 
    WHERE employee_id='$emp_id' AND module_id='$module_id'
")->fetch_assoc();

/* If already completed, block re-attempt */
if ($progress && $progress['status'] == 'completed') {
    echo "<script>
            alert('You have already completed this module.');
            window.location='modules.php';
          </script>";
    exit();
}

/* Block if PDF not opened */
if (!$progress || $progress['pdf_opened'] == 0) {
    echo "<script>
            alert('Please read the module PDF before attempting the quiz.');
            window.location='view_module.php?id=$module_id';
          </script>";
    exit();
}

/* Fetch questions */
$q = $conn->query("SELECT * FROM quizzes WHERE module_id='$module_id' ORDER BY id ASC");

if ($q->num_rows == 0) {
    echo "<div class='content'><div class='card'>No quiz questions added yet.</div></div>";
    include("../includes/footer.php");
    exit();
}
?>

<div class="content">

    <div class="card">
        <h2>Module Quiz</h2>
        <p>Please answer all questions carefully.</p>

        <a href="view_module.php?id=<?php echo $module_id; ?>" class="btn">
            📖 Read Module Again
        </a>
    </div>

    <div class="card">
        <form action="submit_quiz.php" method="POST">
            <input type="hidden" name="module_id" value="<?php echo $module_id; ?>">

            <?php
            $i = 1;
            while ($row = $q->fetch_assoc()) {
                echo "<div style='margin-bottom:15px;'>
                        <p><b>Q$i. {$row['question']}</b></p>

                        <label>
                          <input type='radio' name='ans[{$row['id']}]' value='1' required>
                          {$row['option1']}
                        </label><br>

                        <label>
                          <input type='radio' name='ans[{$row['id']}]' value='2'>
                          {$row['option2']}
                        </label><br>

                        <label>
                          <input type='radio' name='ans[{$row['id']}]' value='3'>
                          {$row['option3']}
                        </label><br>

                        <label>
                          <input type='radio' name='ans[{$row['id']}]' value='4'>
                          {$row['option4']}
                        </label>
                      </div>";
                $i++;
            }
            ?>

            <button type="submit">Submit Quiz</button>
        </form>
    </div>

</div>

<?php include("../includes/footer.php"); ?>
