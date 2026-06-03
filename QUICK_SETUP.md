# 🚀 Quick Setup Guide (2 Minutes)

## For Beginners - XAMPP Installation

### Step 1: Install XAMPP (if not installed)
1. Download XAMPP from https://www.apachefriends.org/
2. Install it (default settings are fine)
3. Start XAMPP Control Panel
4. Click "Start" on Apache and MySQL

### Step 2: Extract Files
1. Extract `attendance-system-enhanced.zip`
2. Copy the `attendance-system-enhanced` folder to:
   - Windows: `C:\xampp\htdocs\`
   - Mac: `/Applications/XAMPP/htdocs/`
   - Linux: `/opt/lampp/htdocs/`

### Step 3: Create Database
1. Open browser, go to: `http://localhost/phpmyadmin/`
2. Click "New" on the left sidebar
3. Database name: `attendance_system`
4. Click "Create"

### Step 4: Import Database
1. Click on `attendance_system` database (left sidebar)
2. Click "Import" tab (top menu)
3. Click "Choose File"
4. Select `database_enhanced.sql` from the extracted folder
5. Click "Go" at the bottom
6. Wait for success message ✅

### Step 5: Done! Access the System
Open browser and go to:
```
http://localhost/attendance-system-enhanced/
```

## 🔑 Login Credentials

**Admin Panel:**
- Username: `admin`
- Password: `password`

**Faculty Panel:**
- Username: `faculty1`
- Password: `password`

**Student Panel:**
- Username: `student1`
- Password: `password`

## ✅ What to Do Next

1. **Login as Admin** and explore the dashboard
2. **Add Departments** (Admin → Departments)
3. **Add Courses** (Admin → Courses)
4. **Add Students/Faculty** (Admin → Students/Faculty)
5. **Mark Attendance** (Login as Faculty)
6. **View Reports** (All panels have reports)

## ⚠️ Common Issues

**Can't access phpmyadmin?**
- Make sure MySQL is started in XAMPP

**Page not loading?**
- Make sure Apache is started in XAMPP
- Check if folder name is correct

**Database error?**
- Verify database was created
- Check if SQL import was successful

**Need help?**
Read the detailed [INSTALL.md](INSTALL.md) guide

## 🎉 You're All Set!

The system is ready to use. Start by logging in as admin and adding your institution's data.

---

**Pro Tip:** Change default passwords after first login! (In profile section)
