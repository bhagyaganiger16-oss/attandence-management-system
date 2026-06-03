<?php
require_once 'includes/config.php';
$q = mysqli_query($conn, "SELECT id, dept_name FROM departments");
$out = "DEPARTMENTS IN DATABASE:\n";
while ($r = mysqli_fetch_assoc($q)) {
    $out .= "- ID: " . $r['id'] . " | Name: " . $r['dept_name'] . "\n";
}
file_put_contents('debug_depts.txt', $out);
echo "Done";
?>
