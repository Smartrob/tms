<?php
session_start();
include("../config/db.php");

/* Admin check */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Access denied");
}

/* Database config */
$db_host = "localhost";
$db_user = "root";
$db_pass = "sandeep@890";
$db_name = "training_portal";

/* Use system temp directory (IIS safe) */
$temp_dir = sys_get_temp_dir();

$date = date("Y-m-d_H-i-s");

$sql_file = $temp_dir . "/db_backup_$date.sql";
$zip_file = $temp_dir . "/TMS_Backup_$date.zip";

/* Connect database */
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

/* ============================= */
/* STEP 1: CREATE SQL BACKUP */
/* ============================= */

$fp = fopen($sql_file, 'w');

if (!$fp) {
    die("Cannot create SQL backup file");
}

$tables = $conn->query("SHOW TABLES");

while ($row = $tables->fetch_row()) {

    $table = $row[0];

    /* Table structure */
    $create = $conn->query("SHOW CREATE TABLE `$table`")->fetch_row();

    fwrite($fp, "\n\n-- Table: $table\n\n");
    fwrite($fp, $create[1] . ";\n\n");

    /* Table data */
    $data = $conn->query("SELECT * FROM `$table`");

    while ($d = $data->fetch_assoc()) {

        $columns = "`" . implode("`,`", array_keys($d)) . "`";

        $values = array_map(function($v) use ($conn){
            if ($v === null) return "NULL";
            return "'" . $conn->real_escape_string($v) . "'";
        }, array_values($d));

        fwrite($fp, "INSERT INTO `$table` ($columns) VALUES (" . implode(",", $values) . ");\n");
    }
}

fclose($fp);

/* ============================= */
/* STEP 2: CREATE ZIP */
/* ============================= */

$zip = new ZipArchive();

if ($zip->open($zip_file, ZipArchive::CREATE) !== TRUE) {
    die("Cannot create ZIP file");
}

/* Add database */
$zip->addFile($sql_file, "database_backup.sql");

/* Function to add folder */
function addFolderToZip($folder, $zip, $zip_path = "")
{
    if (!is_dir($folder)) return;

    $files = scandir($folder);

    foreach ($files as $file) {

        if ($file == "." || $file == "..") continue;

        $full_path = $folder . "/" . $file;
        $local_path = $zip_path . $file;

        if (is_dir($full_path)) {

            $zip->addEmptyDir($local_path);
            addFolderToZip($full_path, $zip, $local_path . "/");

        } else {

            $zip->addFile($full_path, $local_path);
        }
    }
}

/* Add uploads folder */
$uploads_folder = realpath("../uploads");

if ($uploads_folder) {
    addFolderToZip($uploads_folder, $zip, "uploads/");
}

$zip->close();

/* ============================= */
/* STEP 3: DOWNLOAD */
/* ============================= */

header("Content-Type: application/zip");
header("Content-Disposition: attachment; filename=TMS_Backup_$date.zip");
header("Content-Length: " . filesize($zip_file));

readfile($zip_file);

/* Cleanup temp files */
unlink($sql_file);
unlink($zip_file);

exit;
?>