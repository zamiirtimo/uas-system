================================================================
UNIVERSITY ATTENDANCE MANAGEMENT SYSTEM (UAS)
================================================================
Version: 1.0
Developer: Khaalid Timo
Date: 2026
================================================================

================================================================
1. SYSTEM OVERVIEW
================================================================

This is a complete web-based University Attendance Management System.
It allows universities to manage students, lecturers, courses, and
attendance records digitally.

Features:
- Admin Dashboard with charts and statistics
- Student Management (Add, Edit, Delete, Search)
- Lecturer Management (Add, Edit, Delete, Search)
- Course Management (Add, Edit, Delete, Search)
- Department Management (ICT, Health Science, Geology, Sharia & Law, Business)
- Attendance Recording (Present, Absent, Late)
- Report Generation (PDF and CSV/Excel)
- Low Attendance Warnings & Notifications
- User Management (Reset passwords, Delete users)
- System Settings & Database Backup

================================================================
2. SYSTEM REQUIREMENTS
================================================================

Software Required:
- XAMPP (PHP 7.4 or higher)
- Web Browser (Chrome, Firefox, Edge)

Hardware Minimum:
- 2GB RAM
- 100MB free disk space
- Internet connection (for Bootstrap, FontAwesome, Chart.js)

================================================================
3. FILE STRUCTURE
================================================================

uas_mvc/
├── app/
│   ├── controllers/    (All PHP controllers)
│   ├── models/         (All PHP models)
│   └── views/          (All HTML templates)
├── core/               (Core system files)
├── config/             (Configuration files)
├── public/             (Entry point & assets)
│   ├── index.php       (Main entry point)
│   ├── assets/         (CSS, JS files)
│   └── uploads/        (Profile pictures & logos)
├── database/           (Database SQL file)
└── temp/               (Temporary backup files)

================================================================
4. INSTALLATION GUIDE
================================================================

STEP 1: Install XAMPP
- Download XAMPP from: https://www.apachefriends.org/
- Install XAMPP on your computer
- Open XAMPP Control Panel
- Start Apache and MySQL services

STEP 2: Copy Files
- Copy the entire "uas_mvc" folder
- Paste it to: C:/xampp/htdocs/

STEP 3: Import Database
- Open browser and go to: http://localhost/phpmyadmin
- Click "New" on the left sidebar
- Create database name: uas_mvc
- Choose "utf8_general_ci" as collation
- Click "Create"
- Click "Import" tab (top menu)
- Click "Choose File"
- Select "database.sql" from the database folder
- Click "Go"

STEP 4: Configure Database Connection
- Open file: config/config.php
- Verify these settings:
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'uas_mvc');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('BASE_URL', 'http://localhost/uas_mvc/public/');

STEP 5: Run the Application
- Open browser and go to: http://localhost/uas_mvc/public/index.php/login

================================================================
5. DEFAULT LOGIN CREDENTIALS
================================================================

| ROLE     | EMAIL                      | PASSWORD      |
|----------|----------------------------|---------------|
| ADMIN    | admin@uas.com              | admin123      |
| LECTURER | khaalid@uas.com            | lecturer123   |
| STUDENT  | khalid@student.com         | 2024/CS/001   |

Note: Students can also login using their Registration Number as both username and password.

================================================================
6. DATABASE TABLES
================================================================

The system uses 8 main tables:

1. users         - Stores all user accounts (admin, lecturer, student)
2. students      - Stores student details
3. lecturers     - Stores lecturer details
4. courses       - Stores course information
5. enrollments   - Stores student course enrollments
6. attendance    - Stores all attendance records
7. notifications - Stores warning notifications
8. departments   - Stores department information

Total tables: 8 (plus optional: reports, activity_logs)

================================================================
7. TROUBLESHOOTING
================================================================

Problem: "Connection failed" error
Solution: Check if XAMPP Apache & MySQL are running

Problem: "404 Page Not Found"
Solution: Check if BASE_URL in config/config.php is correct

Problem: "Invalid password" error
Solution: Import the database.sql file again

Problem: White screen (no output)
Solution: Enable error reporting in config/config.php

Problem: CSS/JS not loading
Solution: Check BASE_URL configuration

================================================================
8. FOLDER PERMISSIONS (For Uploads)
================================================================

Make sure these folders have write permissions:
- public/uploads/  (for profile pictures and logos)
- temp/            (for backup files)
- cache/           (if exists)

================================================================
9. DEVELOPER INFORMATION
================================================================

Developer Name: Khaalid Timo
GitHub: https://github.com/zamiritimo
Project: University Attendance Management System (UAS)

================================================================
10. LICENSE
================================================================

This project is for educational purposes.
MIT License - Free to use and modify.

================================================================
END OF README
================================================================