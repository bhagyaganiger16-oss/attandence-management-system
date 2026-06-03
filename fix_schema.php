<?php
require_once 'includes/config.php';

$sql = "ALTER TABLE users ADD COLUMN created_by INT DEFAULT NULL AFTER status";
if (mysqli_query($conn, $sql)) {
    echo "Successfully added 'created_by' column to 'users' table.";
}
else {
    echo "Error: " . mysqli_error($conn);
}
?>
