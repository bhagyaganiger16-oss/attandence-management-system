<?php
require_once 'includes/config.php';

echo "<h2>Student Module Schema Fix</h2>";

// 1. Add OTP columns to users table
$check_otp = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'otp_code'");
if (mysqli_num_rows($check_otp) == 0) {
    echo "Adding 'otp_code' and 'otp_expiry' to users table... ";
    $alter = "ALTER TABLE users 
              ADD COLUMN otp_code VARCHAR(10) NULL AFTER profile_image,
              ADD COLUMN otp_expiry DATETIME NULL AFTER otp_code";
    if (mysqli_query($conn, $alter)) {
        echo "<span style='color:green;'>Success</span><br>";
    }
    else {
        echo "<span style='color:red;'>Failed: " . mysqli_error($conn) . "</span><br>";
    }
}
else {
    echo "OTP columns already exist.<br>";
}

// 2. Create student_marks table
$create_marks = "CREATE TABLE IF NOT EXISTS student_marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    faculty_id INT NOT NULL,
    marks DECIMAL(5,2) NOT NULL,
    max_marks DECIMAL(5,2) NOT NULL,
    exam_type VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

echo "Ensuring 'student_marks' table exists... ";
if (mysqli_query($conn, $create_marks)) {
    echo "<span style='color:green;'>Success</span><br>";
}
else {
    echo "<span style='color:red;'>Failed: " . mysqli_error($conn) . "</span><br>";
}

// 3. Ensure exam_types table exists
$create_exams = "CREATE TABLE IF NOT EXISTS exam_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    exam_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_exam (faculty_id, exam_name),
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

echo "Ensuring 'exam_types' table exists... ";
if (mysqli_query($conn, $create_exams)) {
    echo "<span style='color:green;'>Success</span><br>";
}
else {
    echo "<span style='color:red;'>Failed: " . mysqli_error($conn) . "</span><br>";
}

echo "<br><a href='student/dashboard.php'>Back to Dashboard</a>";
?>
