<?php
require_once 'includes/config.php';

$sql = "CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    otp VARCHAR(6) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_otp (otp)
)";

if (mysqli_query($conn, $sql)) {
    echo "<p style='color:green;font-family:sans-serif'>✅ password_resets table created (or already exists).</p>";
}
else {
    echo "<p style='color:red;font-family:sans-serif'>❌ Error: " . mysqli_error($conn) . "</p>";
}
?>
