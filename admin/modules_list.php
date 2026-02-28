<?php include("../includes/header.php"); ?>
<?php include("../includes/sidebar_admin.php"); ?>
<?php include("../config/db.php"); ?>

<div class="content">
    <div class="card">
        <h2 style="margin-bottom: 10px">Training Modules</h2>
        <a href="add_module.php" class="btn">+ Add New Module</a>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>PDF</th>
                <th>Passing %</th>
                <th>Created</th>
                <th>Action</th>
            </tr>

            <?php
            $result = $conn->query("SELECT * FROM modules ORDER BY id DESC");
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['title']}</td>
                        <td><a href='{$row['pdf_file']}' target='_blank'>View</a></td>
                        <td>{$row['passing_marks']}%</td>
                        <td>{$row['created_at']}</td>
                        <td>
                            <a href='edit_module.php?id={$row['id']}' class='edit'>Edit</a>
                            <a href='delete_module.php?id={$row['id']}' class='delete' onclick=\"return confirm('Delete this module?')\">Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
