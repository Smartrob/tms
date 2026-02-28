<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_admin.php"); ?>
<?php include("../config/db.php"); ?>

<div class="content">
    <div class="card">
        <h2>Add Quiz Question</h2>

        <form action="save_question.php" method="POST">

            <label>Select Module</label>
            <select name="module_id" required>
                <option value="">-- Select Module --</option>
                <?php
                $modules = $conn->query("SELECT id, title FROM modules");
                while ($m = $modules->fetch_assoc()) {
                    echo "<option value='{$m['id']}'>{$m['title']}</option>";
                }
                ?>
            </select>

            <label>Question</label>
            <textarea name="question" required></textarea>

            <label>Option 1</label>
            <input type="text" name="option1" required>

            <label>Option 2</label>
            <input type="text" name="option2" required>

            <label>Option 3</label>
            <input type="text" name="option3" required>

            <label>Option 4</label>
            <input type="text" name="option4" required>

            <label>Correct Option (1-4)</label>
            <input type="number" name="correct_option" min="1" max="4" required>

            <button type="submit">Save Question</button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
