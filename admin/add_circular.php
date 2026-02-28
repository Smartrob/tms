<?php 
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");
?>

<div class="content">

    <div class="card">
        <h2>Add Safety Circular</h2>
        <p>Upload safety circular PDF for employee acknowledgement</p>
    </div>

    <div class="card">

        <form action="save_circular.php" method="POST" enctype="multipart/form-data">

            <label>Circular Title</label>
            <input type="text" name="title" placeholder="Enter circular title" required>

            <label>Description (optional)</label>
            <textarea name="description" placeholder="Short description..."></textarea>

            <label>Upload PDF</label>
            <input type="file" name="pdf" accept="application/pdf" required>

            <button type="submit">Upload Circular</button>

        </form>

    </div>

</div>

<?php include("../includes/footer.php"); ?>
