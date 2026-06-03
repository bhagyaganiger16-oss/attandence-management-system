<?php
require_once 'includes/config.php';
$q = mysqli_query($conn, "SELECT id, dept_name FROM departments");
echo "DEPARTMENTS IN DATABASE:\n";
while ($r = mysqli_fetch_assoc($q)) {
    echo "- ID: " . $r['id'] . " | Name: [" . $r['dept_name'] . "]\n";
}
?>
