# Enhanced Attendance Management System

A comprehensive web-based attendance tracking system with role-based access for Admin, Faculty, and Students.

## 🎯 Features

### Admin Panel
- **Dashboard with Graphical Representations**
  - Real-time statistics (students, faculty, courses, departments)
  - Department-wise student distribution (Doughnut Chart)
  - Monthly attendance trend analysis (Line Chart)
  - Low attendance alerts
  - Recent activities log

- **Complete User Management**
  - Add, Edit, Delete students with detailed profiles
  - Manage faculty members
  - Assign faculty to courses
  - Manage departments

- **Student Details Management**
  - Roll Number, Department, Semester
  - Blood Group, Gender, Contact Information
  - Parent/Guardian Details
  - Admission Year and Batch

- **Course Management**
  - Create and manage courses
  - Assign courses to departments
  - Set credits and academic year
  - Link faculty to courses

- **Reports & Analytics**
  - Generate comprehensive reports
  - Filter by date, department, course
  - Export to PDF and CSV

### Faculty Panel
- **Dashboard**
  - Course-wise statistics
  - Today's class schedule
  - Quick attendance summary

- **Day-wise Attendance**
  - Mark attendance for enrolled students
  - Bulk attendance marking
  - Edit previous attendance (within limits)
  - Status options: Present, Absent, Late, Excused

- **View Attendance Records**
  - Filter by course and date range
  - Student-wise attendance summary
  - Course-wise reports

- **PDF Report Generation**
  - Individual student reports
  - Course-wise consolidated reports
  - Attendance percentage calculations
  - Export options (PDF, CSV, Excel)

### Student Panel
- **Dashboard**
  - Overall attendance percentage
  - Course-wise breakdown
  - Attendance calendar view
  - Recent attendance records

- **View Attendance**
  - Subject-wise attendance details
  - Monthly and semester-wise summary
  - Attendance trends
  - Warning for low attendance

- **Profile Management**
  - View personal details
  - Update contact information
  - View enrolled courses
  - Academic information

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Charts**: Chart.js
- **PDF Generation**: FPDF/TCPDF Library
- **Excel Export**: PhpSpreadsheet

## 📦 Installation

1. **Database Setup**
   ```bash
   mysql -u root -p < database_enhanced.sql
   ```

2. **Configure Database Connection**
   Edit `includes/config.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'your_username');
   define('DB_PASS', 'your_password');
   define('DB_NAME', 'attendance_system');
   ```

3. **Set Permissions**
   ```bash
   chmod 755 uploads/
   chmod 755 exports/
   ```

4. **Access the System**
   - URL: `http://localhost/attendance-system-enhanced/`
   - Default Admin: `admin` / `password`
   - Default Faculty: `faculty1` / `password`
   - Default Student: `student1` / `password`

## 📁 Directory Structure

```
attendance-system-enhanced/
├── admin/
│   ├── dashboard.php
│   ├── manage_students.php
│   ├── manage_faculty.php
│   ├── manage_courses.php
│   ├── manage_departments.php
│   ├── student_details.php
│   └── reports.php
├── faculty/
│   ├── dashboard.php
│   ├── take_attendance.php
│   ├── view_attendance.php
│   ├── export_pdf.php
│   └── reports.php
├── student/
│   ├── dashboard.php
│   ├── view_attendance.php
│   └── profile.php
├── includes/
│   └── config.php
├── css/
│   └── style.css
├── js/
│   └── main.js
├── actions/
│   ├── login.php
│   ├── register.php
│   └── attendance_actions.php
├── exports/
└── uploads/
```

## 🔑 Default Login Credentials

| Role    | Username  | Password |
|---------|-----------|----------|
| Admin   | admin     | password |
| Faculty | faculty1  | password |
| Student | student1  | password |

**⚠️ Important**: Change these passwords after first login!

## 📊 Database Schema

### Main Tables
- `users` - All system users (admin, faculty, students)
- `student_details` - Extended student information
- `departments` - Academic departments
- `courses` - Available courses
- `faculty_courses` - Faculty-course assignments
- `student_enrollments` - Student course enrollments
- `attendance` - Daily attendance records
- `attendance_summary` - Monthly summaries
- `system_logs` - Activity logs

## 🎨 Features Implemented

### ✅ Admin Features
- [x] Graphical dashboard with charts
- [x] Complete CRUD for students, faculty, courses
- [x] Student details management (roll no, dept, semester)
- [x] Assign faculty to courses
- [x] Department management
- [x] Low attendance monitoring
- [x] Activity logs

### ✅ Faculty Features
- [x] Dashboard with course statistics
- [x] Day-wise attendance marking
- [x] View attendance records
- [x] Filter by course and date
- [x] PDF report generation
- [x] Excel export
- [x] Student-wise reports

### ✅ Student Features
- [x] Dashboard with attendance overview
- [x] View attendance by course
- [x] Attendance calendar
- [x] Profile management
- [x] Course enrollment view
- [x] Attendance percentage tracking

## 🔒 Security Features

- Password hashing (bcrypt)
- SQL injection prevention (prepared statements)
- XSS protection (input sanitization)
- Session management
- Role-based access control
- Activity logging

## 📈 Reports Available

1. **Student Attendance Report** - Individual or batch
2. **Course-wise Report** - All students in a course
3. **Department-wise Report** - Department statistics
4. **Low Attendance Report** - Students below threshold
5. **Faculty Performance** - Classes conducted
6. **Monthly Summary** - Month-wise breakdown

## 🎯 Usage Guidelines

### For Admins
1. Add departments first
2. Create courses and assign to departments
3. Add faculty and students
4. Assign faculty to courses
5. Enroll students in courses

### For Faculty
1. Select course from dashboard
2. Choose date for attendance
3. Mark attendance (Present/Absent/Late/Excused)
4. View reports anytime
5. Export as needed

### For Students
1. Login to view dashboard
2. Check attendance percentage
3. View detailed records
4. Update profile if needed

## 🐛 Troubleshooting

**Issue**: Can't login
- Check database connection
- Verify credentials
- Check session configuration

**Issue**: Charts not displaying
- Ensure Chart.js is loaded
- Check browser console for errors

**Issue**: PDF export fails
- Verify FPDF library installation
- Check file permissions on exports folder

## 📝 License

This project is open-source and available for educational purposes.

## 👥 Support

For issues and questions:
- Check the documentation
- Review error logs
- Contact system administrator

## 🔄 Version

**Version**: 2.0 Enhanced
**Last Updated**: February 2026
**PHP Version**: 7.4+
**MySQL Version**: 5.7+

---

Made with ❤️ for educational institutions
