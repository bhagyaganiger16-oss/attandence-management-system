# Installation Guide - Enhanced Attendance System

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher / MariaDB 10.3+
- Apache/Nginx Web Server
- Web browser (Chrome, Firefox, Safari, Edge)

## 🚀 Quick Installation (5 minutes)

### Step 1: Extract Files
```bash
unzip attendance-system-enhanced.zip
mv attendance-system-enhanced /var/www/html/attendance
# Or for XAMPP/WAMP: move to htdocs/
```

### Step 2: Create Database
```bash
mysql -u root -p
```

In MySQL prompt:
```sql
CREATE DATABASE attendance_system;
EXIT;
```

### Step 3: Import Database
```bash
mysql -u root -p attendance_system < database_enhanced.sql
```

### Step 4: Configure Database Connection
Edit `includes/config.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Your MySQL username
define('DB_PASS', 'your_password');  // Your MySQL password
define('DB_NAME', 'attendance_system');
```

### Step 5: Set Permissions
```bash
chmod 755 uploads/
chmod 755 exports/
```

For Linux/Mac:
```bash
sudo chown -R www-data:www-data /var/www/html/attendance
sudo chmod -R 755 /var/www/html/attendance
```

### Step 6: Access the System
Open browser and navigate to:
```
http://localhost/attendance/
```

## 🔑 Default Login Credentials

| Role    | Username  | Password | Description                    |
|---------|-----------|----------|--------------------------------|
| Admin   | admin     | password | Full system access             |
| Faculty | faculty1  | password | Teaching staff access          |
| Student | student1  | password | Student portal access          |

**⚠️ IMPORTANT**: Change these passwords immediately after first login!

## 📁 Directory Structure
```
attendance-system-enhanced/
├── admin/              # Admin panel files
├── faculty/            # Faculty panel files
├── student/            # Student panel files
├── includes/           # Configuration & helper files
├── css/               # Stylesheets
├── js/                # JavaScript files
├── uploads/           # User uploads (needs write permission)
├── exports/           # Generated reports (needs write permission)
├── database_enhanced.sql  # Database schema
└── index.php          # Login page
```

## 🛠️ Detailed Installation Steps

### For XAMPP Users (Windows/Mac/Linux)

1. **Install XAMPP**
   - Download from https://www.apachefriends.org/
   - Install and start Apache & MySQL

2. **Extract System**
   ```
   Copy attendance-system-enhanced folder to:
   C:\xampp\htdocs\  (Windows)
   /Applications/XAMPP/htdocs/  (Mac)
   /opt/lampp/htdocs/  (Linux)
   ```

3. **Create Database**
   - Open http://localhost/phpmyadmin/
   - Click "New" database
   - Name: `attendance_system`
   - Collation: `utf8mb4_general_ci`
   - Click "Create"

4. **Import SQL**
   - Select `attendance_system` database
   - Click "Import" tab
   - Choose `database_enhanced.sql`
   - Click "Go"

5. **Configure**
   - Edit `includes/config.php`
   - Set DB_USER to 'root'
   - Set DB_PASS to '' (empty for default XAMPP)

6. **Access**
   - Open http://localhost/attendance-system-enhanced/

### For WAMP Users (Windows)

1. **Install WAMP**
   - Download from http://www.wampserver.com/
   - Install and start services

2. **Extract System**
   ```
   Copy to: C:\wamp64\www\
   ```

3. **Create Database**
   - Left-click WAMP icon → phpMyAdmin
   - Create database `attendance_system`

4. **Import SQL**
   - Follow same steps as XAMPP

5. **Configure & Access**
   - Same as XAMPP instructions

### For Linux Server (Apache/Nginx)

1. **Install Requirements**
   ```bash
   # For Ubuntu/Debian
   sudo apt update
   sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql
   
   # For CentOS/RHEL
   sudo yum install httpd mariadb-server php php-mysql
   ```

2. **Deploy Files**
   ```bash
   sudo cp -r attendance-system-enhanced /var/www/html/attendance
   sudo chown -R www-data:www-data /var/www/html/attendance
   sudo chmod -R 755 /var/www/html/attendance
   ```

3. **Secure MySQL**
   ```bash
   sudo mysql_secure_installation
   ```

4. **Create Database & User**
   ```bash
   sudo mysql -u root -p
   ```
   ```sql
   CREATE DATABASE attendance_system;
   CREATE USER 'attendance_user'@'localhost' IDENTIFIED BY 'strong_password';
   GRANT ALL PRIVILEGES ON attendance_system.* TO 'attendance_user'@'localhost';
   FLUSH PRIVILEGES;
   EXIT;
   ```

5. **Import Database**
   ```bash
   sudo mysql -u root -p attendance_system < /var/www/html/attendance/database_enhanced.sql
   ```

6. **Configure Apache**
   ```bash
   sudo nano /etc/apache2/sites-available/attendance.conf
   ```
   
   Add:
   ```apache
   <VirtualHost *:80>
       ServerName attendance.yourdomain.com
       DocumentRoot /var/www/html/attendance
       
       <Directory /var/www/html/attendance>
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
       
       ErrorLog ${APACHE_LOG_DIR}/attendance-error.log
       CustomLog ${APACHE_LOG_DIR}/attendance-access.log combined
   </VirtualHost>
   ```
   
   Enable site:
   ```bash
   sudo a2ensite attendance.conf
   sudo systemctl reload apache2
   ```

7. **Update Config**
   ```bash
   sudo nano /var/www/html/attendance/includes/config.php
   ```
   Update with database credentials created in step 4.

## 🔧 Configuration Options

### Email Settings (Optional)
For email notifications, edit `includes/config.php`:
```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
```

### Session Timeout
Adjust in `includes/config.php`:
```php
ini_set('session.gc_maxlifetime', 3600); // 1 hour
```

### Date Format
Change in `includes/config.php`:
```php
define('DATE_FORMAT', 'd-m-Y'); // DD-MM-YYYY
// or
define('DATE_FORMAT', 'm/d/Y'); // MM/DD/YYYY
```

## ✅ Verification Steps

1. **Test Database Connection**
   - Login as admin
   - Check if dashboard loads without errors
   - Verify statistics are displayed

2. **Test User Roles**
   - Login with admin, faculty, and student credentials
   - Verify each role redirects to correct dashboard

3. **Test Attendance**
   - Login as faculty
   - Try marking attendance
   - Login as student and verify attendance appears

4. **Check Permissions**
   ```bash
   ls -la uploads/
   ls -la exports/
   # Should show write permissions (755 or 775)
   ```

## 🐛 Troubleshooting

### Issue: "Access Denied" Database Error
**Solution:**
- Check database credentials in `includes/config.php`
- Verify MySQL service is running
- Grant privileges: `GRANT ALL ON attendance_system.* TO 'user'@'localhost';`

### Issue: "Session Start Error"
**Solution:**
```bash
# Check session directory permissions
sudo chmod 777 /var/lib/php/sessions
# Or in php.ini, set: session.save_path = "/tmp"
```

### Issue: Blank Page/White Screen
**Solution:**
- Enable error reporting in PHP:
  ```php
  ini_set('display_errors', 1);
  error_reporting(E_ALL);
  ```
- Check Apache/PHP error logs
- Verify all files were extracted correctly

### Issue: Charts Not Displaying
**Solution:**
- Check browser console for JavaScript errors
- Verify Chart.js CDN is accessible
- Clear browser cache

### Issue: Permission Denied for Uploads
**Solution:**
```bash
sudo chown -R www-data:www-data uploads/ exports/
sudo chmod -R 755 uploads/ exports/
```

## 📊 Post-Installation Tasks

1. **Change Default Passwords**
   - Login as each default user
   - Change password in profile

2. **Add Departments**
   - Admin → Departments → Add departments for your institution

3. **Add Courses**
   - Admin → Courses → Create courses for each department

4. **Add Faculty Members**
   - Admin → Faculty → Add teaching staff
   - Assign courses to faculty

5. **Add Students**
   - Admin → Students → Add students with details
   - Enroll students in courses

6. **Configure Settings**
   - Set attendance percentage threshold
   - Configure academic year dates
   - Add holidays

## 🔒 Security Recommendations

1. **Change Default Credentials** immediately
2. **Use Strong Passwords** (min 8 chars, mixed case, numbers, symbols)
3. **Enable HTTPS** for production deployment
4. **Regular Backups** of database
5. **Update PHP** to latest stable version
6. **Restrict File Permissions** appropriately
7. **Monitor Logs** regularly

## 📚 Next Steps

After installation:
1. Read the [README.md](README.md) for feature documentation
2. Review the User Manual (coming soon)
3. Test all features with sample data
4. Customize for your institution
5. Train users on the system

## 💡 Tips

- Use phpMyAdmin for easy database management
- Keep regular backups (database + files)
- Test on staging before production updates
- Document any customizations you make

## 🆘 Support

If you encounter issues:
1. Check error logs
2. Review this guide
3. Search for the error message
4. Contact system administrator

## 📝 License

This software is provided for educational purposes.

---

**Installation Complete!** 🎉

Access your system at: `http://localhost/attendance-system-enhanced/`

Login with default credentials and start managing attendance!
