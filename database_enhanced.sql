-- Enhanced Attendance Management System Database
-- Features: Admin controls, Faculty management, Student profiles, Course management, PDF reports

CREATE DATABASE IF NOT EXISTS attendance_system;
USE attendance_system;

-- Users Table (Admin, Faculty, Students)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    role ENUM('admin', 'faculty', 'student') NOT NULL,
    phone VARCHAR(15),
    address TEXT,
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    INDEX idx_role (role),
    INDEX idx_status (status)
);

-- Departments Table
CREATE TABLE IF NOT EXISTS departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dept_code VARCHAR(20) NOT NULL UNIQUE,
    dept_name VARCHAR(100) NOT NULL,
    description TEXT,
    hod_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (hod_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Student Details Table (Extended Information)
CREATE TABLE IF NOT EXISTS student_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL UNIQUE,
    roll_number VARCHAR(50) NOT NULL UNIQUE,
    department_id INT,
    admission_year VARCHAR(10),
    current_semester VARCHAR(20),
    batch VARCHAR(20),
    blood_group VARCHAR(5),
    parent_name VARCHAR(200),
    parent_phone VARCHAR(15),
    emergency_contact VARCHAR(15),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Courses/Classes Table
CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(150) NOT NULL,
    department_id INT,
    semester VARCHAR(20),
    academic_year VARCHAR(20),
    credits INT DEFAULT 3,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('active', 'inactive') DEFAULT 'active',
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Faculty-Course Assignment
CREATE TABLE IF NOT EXISTS faculty_courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    faculty_id INT NOT NULL,
    course_id INT NOT NULL,
    assigned_date DATE DEFAULT (CURRENT_DATE),
    academic_year VARCHAR(20),
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_faculty_course (faculty_id, course_id, academic_year)
);

-- Student-Course Enrollment
CREATE TABLE IF NOT EXISTS student_enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    enrollment_date DATE DEFAULT (CURRENT_DATE),
    academic_year VARCHAR(20),
    status ENUM('enrolled', 'completed', 'dropped') DEFAULT 'enrolled',
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_course (student_id, course_id, academic_year)
);

-- Attendance Records (Day-wise)
CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    faculty_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('present', 'absent', 'late', 'excused') NOT NULL DEFAULT 'absent',
    remarks TEXT,
    marked_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (faculty_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_attendance (student_id, course_id, attendance_date),
    INDEX idx_date (attendance_date),
    INDEX idx_student (student_id),
    INDEX idx_course (course_id)
);

-- Attendance Summary (for quick reports and dashboard)
CREATE TABLE IF NOT EXISTS attendance_summary (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    month VARCHAR(7) NOT NULL, -- Format: YYYY-MM
    total_classes INT DEFAULT 0,
    present_count INT DEFAULT 0,
    absent_count INT DEFAULT 0,
    late_count INT DEFAULT 0,
    excused_count INT DEFAULT 0,
    attendance_percentage DECIMAL(5,2) DEFAULT 0.00,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    UNIQUE KEY unique_summary (student_id, course_id, month)
);

-- Holidays Table
CREATE TABLE IF NOT EXISTS holidays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    holiday_date DATE NOT NULL UNIQUE,
    holiday_name VARCHAR(150) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- System Logs
CREATE TABLE IF NOT EXISTS system_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255) NOT NULL,
    description TEXT,
    ip_address VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert Default Admin (password: password)
INSERT INTO users (username, email, password, full_name, role, phone) 
VALUES ('admin', 'admin@attendance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin', '9876543210')
ON DUPLICATE KEY UPDATE username=username;

-- Insert Sample Departments
INSERT INTO departments (dept_code, dept_name, description) VALUES
('CSE', 'Computer Science Engineering', 'Department of Computer Science and Engineering'),
('ECE', 'Electronics & Communication', 'Department of Electronics and Communication Engineering'),
('ME', 'Mechanical Engineering', 'Department of Mechanical Engineering'),
('CE', 'Civil Engineering', 'Department of Civil Engineering'),
('IT', 'Information Technology', 'Department of Information Technology')
ON DUPLICATE KEY UPDATE dept_code=dept_code;

-- Insert Sample Faculty (password: password)
INSERT INTO users (username, email, password, full_name, role, phone) VALUES
('faculty1', 'faculty1@attendance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. John Smith', 'faculty', '9876543211'),
('faculty2', 'faculty2@attendance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Prof. Sarah Johnson', 'faculty', '9876543221'),
('faculty3', 'faculty3@attendance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dr. Michael Brown', 'faculty', '9876543231')
ON DUPLICATE KEY UPDATE username=username;

-- Insert Sample Students (password: password)
INSERT INTO users (username, email, password, full_name, role, phone) VALUES
('student1', 'student1@attendance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Alice Johnson', 'student', '9876543212'),
('student2', 'student2@attendance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Bob Williams', 'student', '9876543213'),
('student3', 'student3@attendance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Carol Davis', 'student', '9876543214'),
('student4', 'student4@attendance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'David Miller', 'student', '9876543215')
ON DUPLICATE KEY UPDATE username=username;

-- Insert Student Details
INSERT INTO student_details (student_id, roll_number, department_id, admission_year, current_semester, batch, blood_group, gender) VALUES
(4, 'CSE2021001', 1, '2021', 'Semester 7', '2021-2025', 'A+', 'Female'),
(5, 'CSE2021002', 1, '2021', 'Semester 7', '2021-2025', 'B+', 'Male'),
(6, 'ECE2021001', 2, '2021', 'Semester 7', '2021-2025', 'O+', 'Female'),
(7, 'ME2021001', 3, '2021', 'Semester 7', '2021-2025', 'AB+', 'Male')
ON DUPLICATE KEY UPDATE roll_number=roll_number;

-- Insert Sample Courses
INSERT INTO courses (course_code, course_name, department_id, semester, academic_year, credits, description) VALUES
('CSE401', 'Data Structures & Algorithms', 1, 'Semester 4', '2024-2025', 4, 'Study of fundamental data structures and algorithms'),
('CSE402', 'Database Management Systems', 1, 'Semester 4', '2024-2025', 4, 'Relational database design and SQL'),
('CSE403', 'Operating Systems', 1, 'Semester 5', '2024-2025', 4, 'OS concepts and implementation'),
('CSE404', 'Computer Networks', 1, 'Semester 5', '2024-2025', 3, 'Network protocols and architecture'),
('ECE301', 'Digital Electronics', 2, 'Semester 3', '2024-2025', 3, 'Digital logic circuits and design'),
('ECE302', 'Signals & Systems', 2, 'Semester 4', '2024-2025', 4, 'Signal processing fundamentals'),
('ME301', 'Thermodynamics', 3, 'Semester 3', '2024-2025', 3, 'Heat and energy transfer'),
('ME302', 'Fluid Mechanics', 3, 'Semester 4', '2024-2025', 3, 'Fluid flow and dynamics')
ON DUPLICATE KEY UPDATE course_code=course_code;

-- Assign Faculty to Courses
INSERT INTO faculty_courses (faculty_id, course_id, academic_year) VALUES
(2, 1, '2024-2025'), -- Dr. John Smith - Data Structures
(2, 2, '2024-2025'), -- Dr. John Smith - DBMS
(3, 3, '2024-2025'), -- Prof. Sarah Johnson - OS
(3, 4, '2024-2025'), -- Prof. Sarah Johnson - Networks
(4, 5, '2024-2025'), -- Dr. Michael Brown - Digital Electronics
(4, 6, '2024-2025')  -- Dr. Michael Brown - Signals & Systems
ON DUPLICATE KEY UPDATE faculty_id=faculty_id;

-- Enroll Students in Courses
INSERT INTO student_enrollments (student_id, course_id, academic_year) VALUES
-- Alice Johnson
(4, 1, '2024-2025'),
(4, 2, '2024-2025'),
(4, 3, '2024-2025'),
-- Bob Williams
(5, 1, '2024-2025'),
(5, 2, '2024-2025'),
(5, 4, '2024-2025'),
-- Carol Davis (ECE student)
(6, 5, '2024-2025'),
(6, 6, '2024-2025'),
-- David Miller (ME student)
(7, 7, '2024-2025'),
(7, 8, '2024-2025')
ON DUPLICATE KEY UPDATE student_id=student_id;

-- Insert Sample Attendance Records
INSERT INTO attendance (student_id, course_id, faculty_id, attendance_date, status) VALUES
-- Last 30 days attendance for Alice (CSE401)
(4, 1, 2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'present'),
(4, 1, 2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'present'),
(4, 1, 2, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'absent'),
(4, 1, 2, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'present'),
(4, 1, 2, DATE_SUB(CURDATE(), INTERVAL 7 DAY), 'present'),
(4, 1, 2, DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'late'),
(4, 1, 2, DATE_SUB(CURDATE(), INTERVAL 9 DAY), 'present'),
(4, 1, 2, DATE_SUB(CURDATE(), INTERVAL 10 DAY), 'present'),
-- Bob Williams attendance
(5, 1, 2, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'absent'),
(5, 1, 2, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'present'),
(5, 1, 2, DATE_SUB(CURDATE(), INTERVAL 3 DAY), 'present'),
(5, 1, 2, DATE_SUB(CURDATE(), INTERVAL 4 DAY), 'present')
ON DUPLICATE KEY UPDATE status=status;

-- Create Views for Reporting
CREATE OR REPLACE VIEW vw_student_attendance_report AS
SELECT 
    u.id as student_id,
    sd.roll_number,
    u.full_name as student_name,
    u.email,
    d.dept_name,
    c.course_code,
    c.course_name,
    COUNT(a.id) as total_classes,
    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
    SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
    SUM(CASE WHEN a.status = 'late' THEN 1 ELSE 0 END) as late_count,
    SUM(CASE WHEN a.status = 'excused' THEN 1 ELSE 0 END) as excused_count,
    ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / COUNT(a.id)) * 100, 2) as attendance_percentage
FROM users u
JOIN student_details sd ON u.id = sd.student_id
JOIN student_enrollments se ON u.id = se.student_id
JOIN courses c ON se.course_id = c.id
LEFT JOIN departments d ON c.department_id = d.id
LEFT JOIN attendance a ON u.id = a.student_id AND c.id = a.course_id
WHERE u.role = 'student' AND u.status = 'active'
GROUP BY u.id, c.id;

CREATE OR REPLACE VIEW vw_faculty_course_stats AS
SELECT 
    u.id as faculty_id,
    u.full_name as faculty_name,
    c.course_code,
    c.course_name,
    COUNT(DISTINCT se.student_id) as enrolled_students,
    COUNT(DISTINCT a.attendance_date) as classes_conducted,
    ROUND(AVG(CASE WHEN a.status = 'present' THEN 100 ELSE 0 END), 2) as avg_attendance
FROM users u
JOIN faculty_courses fc ON u.id = fc.faculty_id
JOIN courses c ON fc.course_id = c.id
LEFT JOIN student_enrollments se ON c.id = se.course_id
LEFT JOIN attendance a ON c.id = a.course_id AND u.id = a.faculty_id
WHERE u.role = 'faculty'
GROUP BY u.id, c.id;

CREATE OR REPLACE VIEW vw_daily_attendance_summary AS
SELECT 
    a.attendance_date,
    c.course_code,
    c.course_name,
    COUNT(DISTINCT a.student_id) as total_students,
    SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) as present_count,
    SUM(CASE WHEN a.status = 'absent' THEN 1 ELSE 0 END) as absent_count,
    ROUND((SUM(CASE WHEN a.status = 'present' THEN 1 ELSE 0 END) / COUNT(DISTINCT a.student_id)) * 100, 2) as attendance_percentage
FROM attendance a
JOIN courses c ON a.course_id = c.id
GROUP BY a.attendance_date, c.id
ORDER BY a.attendance_date DESC;
