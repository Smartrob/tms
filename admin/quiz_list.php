<?php
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");

$module_id = $_GET['module_id'] ?? '';
?>

<div class="content">

    <div class="card">
        <h2>Quiz Management</h2>

        <!-- Module Selector -->
        <form method="GET">
            <label>Select Module:</label>
            <select name="module_id" required>
                <option value="">-- Select Module --</option>
                <?php
                $mods = $conn->query("SELECT id,title FROM modules");
                while ($m = $mods->fetch_assoc()) {
                    $selected = ($module_id == $m['id']) ? 'selected' : '';
                    echo "<option value='{$m['id']}' $selected>{$m['title']}</option>";
                }
                ?>
            </select>

            <button type="submit">Load Questions</button>
        </form>
    </div>
    <?php if ($module_id != ''):

        $module = $conn->query("SELECT title FROM modules WHERE id='$module_id'")
            ->fetch_assoc();

        $questions = $conn->query("SELECT * FROM quizzes WHERE module_id='$module_id'");
        ?>

        <div class="card">
            <h3>Questions –
                <?php echo $module['title']; ?>
            </h3>
            <a href="quiz_manage.php?module_id=<?php echo $module_id; ?>" class="btn">+ Add Question</a>

            <table>
                <tr>
                    <th>#</th>
                    <th>Question</th>
                    <th>Correct Option</th>
                    <th>Action</th>
                </tr>

                <?php
                $i = 1;
                while ($q = $questions->fetch_assoc()) {
                    echo "<tr>
                    <td>$i</td>
                    <td>{$q['question']}</td>
                    <td>Option {$q['correct_option']}</td>
                    <td>
                        <a href='edit_quiz.php?id={$q['id']}' class='btn'>Edit</a>
                        <a href='delete_quiz.php?id={$q['id']}&module_id=$module_id'
                           class='delete'
                           onclick=\"return confirm('Delete this question?')\">
                           Delete
                        </a>
                    </td>
                  </tr>";
                    $i++;
                }
                ?>
            </table>
        </div>

    <?php endif; ?>

</div>

<?php include("../includes/footer.php"); ?>