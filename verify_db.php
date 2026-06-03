<?php
require_once 'includes/config.php';
if ($conn) {
    echo "Connection Successful to " . DB_NAME . " on " . DB_HOST . "\n";
}
else {
    echo "Connection Failed: " . mysqli_connect_error() . "\n";
}
?>
