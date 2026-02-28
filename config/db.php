<?php
$conn = new mysqli("localhost", "root", "sandeep@890", "training_portal");
if ($conn->connect_error) {
    die("DB Connection Failed");
}
?>
