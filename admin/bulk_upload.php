<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_admin.php"); ?>
<?php include("../config/db.php"); ?>

<div class="content">

    <div class="card">
        <h2>Bulk Employee Upload</h2>
        <p>Please upload CSV file in the given format.</p>

        <!-- Download Sample Button -->
        <a href="download_sample.php" class="btn">
            ⬇ Download Sample CSV
        </a>

        <br><br>
        <?php
        if (isset($_SESSION['error'])) {
            echo "<div class='alert error'>" . $_SESSION['error'] . "</div>";
            unset($_SESSION['error']);
        }

        if (isset($_SESSION['success'])) {
            echo "<div class='alert success'>" . $_SESSION['success'] . "</div>";
            unset($_SESSION['success']);
        }
        ?>
        <form action="process_bulk_upload.php" method="POST" enctype="multipart/form-data">

            <label>Select CSV File</label><br>
            <input type="file" name="file" accept=".csv" required>

            <br><br>

            <button type="submit">Upload Employees</button>

        </form>

        <br>

        <div style="background:#f8f9fa;padding:10px;border-radius:6px;">
            
            <b>Required Columns:</b><br>
            1. emp_code<br>
            2. name<br>
            3. email<br>
            4. department<br>
            5. designation<br>
            6. password<br><br>

            Save file as: <b>CSV UTF-8 (Comma delimited)</b>
        </div>
    </div>

</div>

<?php include("../includes/footer.php"); ?>