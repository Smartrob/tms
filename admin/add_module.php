<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_admin.php"); ?>
<?php include("../config/db.php"); ?>

<div class="content">
    <div class="card">
        <h2>Add Training Module</h2>

        <form action="save_module.php" method="POST" enctype="multipart/form-data">
            <label>Module Title</label>
            <input type="text" name="title" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Upload PDF</label>
            <input type="file" name="pdf" accept="application/pdf" required>

            <label>Passing Marks (%)</label>
            <input type="number" name="passing_marks" min="1" max="100" required>

            <button type="submit">Upload Module</button>
        </form>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
