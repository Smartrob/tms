<?php 
include("../includes/header.php");
include("../includes/sidebar_admin.php");
include("../config/db.php");
?>

<div class="content">

    <div class="card">
        <h2>Safety Circulars</h2>
        <a href="add_circular.php" class="btn">+ Add Circular</a>
    </div>

    <div class="card">
        <table>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>PDF</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            $res = $conn->query("SELECT * FROM circulars ORDER BY id DESC");

            while ($row = $res->fetch_assoc()) {

                $status_badge = ($row['status'] == 'active')
                    ? "<span class='completed'>Active</span>"
                    : "<span class='pending'>Inactive</span>";

                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['title']}</td>
                        <td><a href='{$row['pdf_file']}' target='_blank'>View</a></td>
                        <td>{$row['created_at']}</td>
                        <td>$status_badge</td>
                        <td>
                            <a href='toggle_circular.php?id={$row['id']}' class='edit'>Toggle</a> | 
                            <a href='edit_circular.php?id={$row['id']}' class='edit'>Edit</a> |
                            <a href='delete_circular.php?id={$row['id']}' 
                               class='delete' 
                               onclick=\"return confirm('Delete this circular permanently?')\">Delete</a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>

</div>

<?php include("../includes/footer.php"); ?>
