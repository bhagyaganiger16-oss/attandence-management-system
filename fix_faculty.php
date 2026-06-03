<?php
require_once 'includes/config.php';

echo "<h2>Fixing Faculty Accounts</h2>";

// 1. Activate all inactive accounts
$sql = "UPDATE users SET status = 'active' WHERE status = 'inactive'";
if (mysqli_query($conn, $sql)) {
    $affected = mysqli_affected_rows($conn);
    echo "<p style='color:green'>✅ Successfully activated $affected inactive account(s).</p>";
}
else {
    echo "<p style='color:red'>❌ Error updating accounts: " . mysqli_error($conn) . "</p>";
}

// 2. Show current faculty users for verification
$res = mysqli_query($conn, "SELECT username, email, role, status FROM users WHERE role = 'faculty' OR role = 'admin'");
echo "<h3>Current Users Table:</h3>";
echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>
        <tr><th>Username</th><th>Email</th><th>Role</th><th>Status</th></tr>";

while ($row = mysqli_fetch_assoc($res)) {
    $statusColor = ($row['status'] === 'active') ? 'green' : 'red';
    echo "<tr>
            <td>{$row['username']}</td>
            <td>{$row['email']}</td>
            <td>{$row['role']}</td>
            <td style='color:$statusColor; font-weight:bold;'>{$row['status']}</td>
          </tr>";
}
echo "</table>";

echo "<p><a href='index.php'>Go to Login Page</a></p>";
?>
