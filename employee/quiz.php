<?php
include("../includes/header.php");
include("../includes/sidebar_employee.php");
include("../config/db.php");

$emp_id = $_SESSION['user_id'];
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

<style>
    .quiz-question {
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }

    .question-title {
        margin-bottom: 12px;
        font-weight: 600;
    }

    /* Perfect Alignment Fix */

    .quiz-option {
        display: grid !important;
        grid-template-columns: 20px auto;
        align-items: start;
        gap: 10px;
        margin: 10px 0;
        cursor: pointer;
    }

    .quiz-option input {
        margin-top: 4px;
    }

    /* Mobile Fix */

    @media(max-width:768px) {

        .quiz-option {
            grid-template-columns: 18px auto;
        }

    }
</style>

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
                ?>

                <div class="quiz-question">

                    <p class="question-title">
                        Q<?php echo $i; ?>. <?php echo $row['question']; ?>
                    </p>

                    <label class="quiz-option">
                        <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="1" required>
                        <?php echo $row['option1']; ?>
                    </label>

                    <label class="quiz-option">
                        <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="2">
                        <?php echo $row['option2']; ?>
                    </label>

                    <label class="quiz-option">
                        <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="3">
                        <?php echo $row['option3']; ?>
                    </label>

                    <label class="quiz-option">
                        <input type="radio" name="ans[<?php echo $row['id']; ?>]" value="4">
                        <?php echo $row['option4']; ?>
                    </label>

                </div>

                <?php
                $i++;
            }
            ?>

            <button type="submit" class="btn">Submit Quiz</button>

        </form>
    </div>

</div>

<?php include("../includes/footer.php"); ?>