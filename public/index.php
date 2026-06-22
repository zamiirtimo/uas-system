<?php
// =====================================================
// SIMPLE ENTRY POINT - COMPLETE VERSION
// =====================================================

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Controller.php';

// Load Controllers
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';
require_once __DIR__ . '/../app/controllers/LecturerController.php';
require_once __DIR__ . '/../app/controllers/StudentController.php';
require_once __DIR__ . '/../app/controllers/ReportController.php';

// Load Models
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/models/Student.php';
require_once __DIR__ . '/../app/models/Lecturer.php';
require_once __DIR__ . '/../app/models/Course.php';
require_once __DIR__ . '/../app/models/Enrollment.php';
require_once __DIR__ . '/../app/models/Attendance.php';
require_once __DIR__ . '/../app/models/Notification.php';
require_once __DIR__ . '/../app/models/Department.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// =====================================================
// LOAD APP SETTINGS (DB) + APPLY TIMEZONE
// =====================================================
require_once __DIR__ . '/../app/models/Setting.php';

try {
    $settingModel = new Setting();
    $GLOBALS['app_settings'] = $settingModel->getAll();

    $timezone = $GLOBALS['app_settings']['timezone'] ?? null;
    if (!empty($timezone)) {
        // Some timezone values may not be supported by the PHP build.
        // Keep the DB value unchanged, but map known alternatives to a supported one.
        $timezoneMap = [
            'Africa/Hargeisa' => 'Africa/Mogadishu',
        ];

        $effectiveTz = $timezoneMap[$timezone] ?? $timezone;

        try {
            date_default_timezone_set($effectiveTz);
        } catch (Exception $e) {
            // If invalid timezone is provided, keep the config-based timezone.
        }
    }

} catch (Exception $e) {
    // Keep default timezone from config/config.php if DB settings cannot be loaded.
    $GLOBALS['app_settings'] = $GLOBALS['app_settings'] ?? [];
}


// Get requested path (without query string)
$fullUri = $_SERVER['REQUEST_URI'];
$path = parse_url($fullUri, PHP_URL_PATH);
$queryString = parse_url($fullUri, PHP_URL_QUERY);

// Remove base path
$path = str_replace('/uas_mvc/public/index.php', '', $path);
$path = str_replace('/uas_mvc/public', '', $path);
$path = trim($path, '/');

$method = $_SERVER['REQUEST_METHOD'];

// Parse query string into $_GET if exists
if ($queryString) {
    parse_str($queryString, $_GET);
}

if (empty($path)) {
    $path = 'login';
}

// =====================================================
// ROUTING
// =====================================================

// =====================================================
// AUTH ROUTES
// =====================================================
if ($path == 'login' && $method == 'GET') {
    $controller = new AuthController();
    $controller->loginForm();
}
elseif ($path == 'login' && $method == 'POST') {
    $controller = new AuthController();
    $controller->login();
}
elseif ($path == 'logout') {
    $controller = new AuthController();
    $controller->logout();
}

// =====================================================
// ADMIN ROUTES
// =====================================================
elseif ($path == 'admin/dashboard') {
    $controller = new AdminController();
    $controller->dashboard();
}
elseif ($path == 'admin/students') {
    $controller = new AdminController();
    $controller->students();
}
elseif ($path == 'admin/add_student' && $method == 'GET') {
    $controller = new AdminController();
    $controller->addStudentForm();
}
elseif ($path == 'admin/add_student' && $method == 'POST') {
    $controller = new AdminController();
    $controller->addStudent();
}
elseif ($path == 'admin/courses') {
    $controller = new AdminController();
    $controller->courses();
}
elseif ($path == 'admin/add_course' && $method == 'GET') {
    $controller = new AdminController();
    $controller->addCourseForm();
}
elseif ($path == 'admin/add_course' && $method == 'POST') {
    $controller = new AdminController();
    $controller->addCourse();
}
elseif ($path == 'admin/lecturers') {
    $controller = new AdminController();
    $controller->lecturers();
}
elseif ($path == 'admin/add_lecturer' && $method == 'GET') {
    $controller = new AdminController();
    $controller->addLecturerForm();
}
elseif ($path == 'admin/add_lecturer' && $method == 'POST') {
    $controller = new AdminController();
    $controller->addLecturer();
}

// =====================================================
// ADMIN STUDENT VIEW & EDIT ROUTES
// =====================================================
elseif (preg_match('/admin\/view_student\/(\d+)/', $path, $matches)) {
    $controller = new AdminController();
    $controller->viewStudent($matches[1]);
}
elseif (preg_match('/admin\/edit_student\/(\d+)/', $path, $matches) && $method == 'GET') {
    $controller = new AdminController();
    $controller->editStudentForm($matches[1]);
}
elseif (preg_match('/admin\/edit_student\/(\d+)/', $path, $matches) && $method == 'POST') {
    $controller = new AdminController();
    $controller->updateStudent($matches[1]);
}

// =====================================================
// ADMIN COURSE VIEW & EDIT ROUTES
// =====================================================
elseif (preg_match('/admin\/view_course\/(\d+)/', $path, $matches)) {
    $controller = new AdminController();
    $controller->viewCourse($matches[1]);
}
elseif (preg_match('/admin\/edit_course\/(\d+)/', $path, $matches) && $method == 'GET') {
    $controller = new AdminController();
    $controller->editCourseForm($matches[1]);
}
elseif (preg_match('/admin\/edit_course\/(\d+)/', $path, $matches) && $method == 'POST') {
    $controller = new AdminController();
    $controller->updateCourse($matches[1]);
}

// =====================================================
// ADMIN LECTURER VIEW & EDIT ROUTES
// =====================================================
elseif (preg_match('/admin\/view_lecturer\/(\d+)/', $path, $matches)) {
    $controller = new AdminController();
    $controller->viewLecturer($matches[1]);
}
elseif (preg_match('/admin\/edit_lecturer\/(\d+)/', $path, $matches) && $method == 'GET') {
    $controller = new AdminController();
    $controller->editLecturerForm($matches[1]);
}
elseif (preg_match('/admin\/edit_lecturer\/(\d+)/', $path, $matches) && $method == 'POST') {
    $controller = new AdminController();
    $controller->updateLecturer($matches[1]);
}

// =====================================================
// ADMIN DEPARTMENT ROUTES
// =====================================================
elseif ($path == 'admin/departments') {
    $controller = new AdminController();
    $controller->departments();
}
elseif ($path == 'admin/add_department' && $method == 'GET') {
    $controller = new AdminController();
    $controller->addDepartmentForm();
}
elseif ($path == 'admin/add_department' && $method == 'POST') {
    $controller = new AdminController();
    $controller->addDepartment();
}
elseif (preg_match('/admin\/delete_department\/(\d+)/', $path, $matches)) {
    $controller = new AdminController();
    $controller->deleteDepartment($matches[1]);
}

// =====================================================
// ADMIN DELETE ROUTES (Students, Courses, Lecturers)
// =====================================================
elseif (preg_match('/admin\/delete_student\/(\d+)/', $path, $matches)) {
    $controller = new AdminController();
    $controller->deleteStudent($matches[1]);
}
elseif (preg_match('/admin\/delete_course\/(\d+)/', $path, $matches)) {
    $controller = new AdminController();
    $controller->deleteCourse($matches[1]);
}
elseif (preg_match('/admin\/delete_lecturer\/(\d+)/', $path, $matches)) {
    $controller = new AdminController();
    $controller->deleteLecturer($matches[1]);
}

// =====================================================
// ADMIN PROFILE MANAGEMENT ROUTES (User Management)
// =====================================================
elseif ($path == 'admin/profile') {
    $controller = new AdminController();
    $controller->profile();
}
elseif ($path == 'admin/profile/update' && $method == 'POST') {
    $controller = new AdminController();
    $controller->updateUser();
}
elseif ($path == 'admin/profile/reset_password' && $method == 'POST') {
    $controller = new AdminController();
    $controller->resetUserPassword();
}
elseif ($path == 'admin/profile/delete' && $method == 'POST') {
    $controller = new AdminController();
    $controller->deleteUser();
}

// =====================================================
// ADMIN CHANGE PASSWORD ROUTES
// =====================================================
elseif ($path == 'admin/change_password' && $method == 'GET') {
    $controller = new AdminController();
    $controller->changePasswordForm();
}
elseif ($path == 'admin/change_password' && $method == 'POST') {
    $controller = new AdminController();
    $controller->changePassword();
}

// =====================================================
// ADMIN LOW ATTENDANCE ROUTES
// =====================================================
elseif ($path == 'admin/low_attendance') {
    $controller = new AdminController();
    $controller->lowAttendance();
}

// =====================================================
// ADMIN SEND WARNING ROUTE
// =====================================================
elseif ($path == 'admin/send_warning' && $method == 'POST') {
    $controller = new AdminController();
    $controller->sendWarning();
}

// =====================================================
// ADMIN SEND BULK WARNING ROUTE
// =====================================================
elseif ($path == 'admin/send_bulk_warning' && $method == 'POST') {
    $controller = new AdminController();
    $controller->sendBulkWarning();
}

// =====================================================
// ADMIN EXPORT ROUTES
// =====================================================
elseif ($path == 'admin/export_students') {
    $controller = new AdminController();
    $controller->exportStudents();
}
elseif ($path == 'admin/export_attendance') {
    $controller = new AdminController();
    $controller->exportAttendance();
}

// =====================================================
// ADMIN SETTINGS ROUTES
// =====================================================
elseif ($path == 'admin/settings' && $method == 'GET') {
    $controller = new AdminController();
    $controller->settings();
}
elseif ($path == 'admin/settings' && $method == 'POST') {
    $controller = new AdminController();
    $controller->updateSettings();
}

// =====================================================
// ADMIN ATTENDANCE SETTINGS ROUTE
// =====================================================
elseif ($path == 'admin/attendance_settings' && $method == 'POST') {
    $controller = new AdminController();
    $controller->updateAttendanceSettings();
}

// =====================================================
// ADMIN EMAIL SETTINGS ROUTE (NEW)
// =====================================================
elseif ($path == 'admin/email_settings' && $method == 'POST') {
    $controller = new AdminController();
    $controller->updateEmailSettings();
}

// =====================================================
// ADMIN SECURITY SETTINGS ROUTE (NEW)
// =====================================================
elseif ($path == 'admin/security_settings' && $method == 'POST') {
    $controller = new AdminController();
    $controller->updateSecuritySettings();
}

// =====================================================
// ADMIN PROFILE PICTURE UPLOAD ROUTE (NEW)
// =====================================================
elseif ($path == 'admin/upload_profile_picture' && $method == 'POST') {
    $controller = new AdminController();
    $controller->uploadProfilePicture();
}

// =====================================================
// ADMIN LOGO UPLOAD ROUTE (NEW)
// =====================================================
elseif ($path == 'admin/upload_logo' && $method == 'POST') {
    $controller = new AdminController();
    $controller->uploadLogo();
}

// =====================================================
// ADMIN RESET ATTENDANCE ROUTE (NEW)
// =====================================================
elseif ($path == 'admin/reset_attendance' && $method == 'POST') {
    $controller = new AdminController();
    $controller->resetAttendance();
}

// =====================================================
// ADMIN FULL SYSTEM RESET ROUTE (NEW)
// =====================================================
elseif ($path == 'admin/full_reset' && $method == 'POST') {
    $controller = new AdminController();
    $controller->fullReset();
}

// =====================================================
// ADMIN VIEW LOGS ROUTE (NEW)
// =====================================================
elseif ($path == 'admin/view_logs') {
    $controller = new AdminController();
    $controller->viewLogs();
}

// =====================================================
// ADMIN BACKUP DATABASE ROUTE
// =====================================================
elseif ($path == 'admin/backup_database' && $method == 'POST') {
    $controller = new AdminController();
    $controller->backupDatabase();
}

// =====================================================
// ADMIN CLEAR CACHE ROUTE
// =====================================================
elseif ($path == 'admin/clear_cache') {
    $controller = new AdminController();
    $controller->clearCache();
}

// =====================================================
// LECTURER ROUTES
// =====================================================
elseif ($path == 'lecturer/dashboard') {
    $controller = new LecturerController();
    $controller->dashboard();
}
elseif ($path == 'lecturer/attendance') {
    if ($method == 'GET') {
        $controller = new LecturerController();
        $controller->attendance();
    } elseif ($method == 'POST') {
        $controller = new LecturerController();
        $controller->attendance();
    }
}

// =====================================================
// STUDENT ROUTES
// =====================================================
elseif ($path == 'student/dashboard') {
    $controller = new StudentController();
    $controller->dashboard();
}
elseif ($path == 'student/notifications') {
    $controller = new StudentController();
    $controller->notifications();
}
elseif ($path == 'student/mark_read' && $method == 'POST') {
    $controller = new StudentController();
    $controller->markNotificationRead();
}
elseif ($path == 'student/mark_all_read' && $method == 'POST') {
    $controller = new StudentController();
    $controller->markAllNotificationsRead();
}
elseif ($path == 'student/unread_count') {
    $controller = new StudentController();
    $controller->getUnreadCount();
}
elseif ($path == 'student/profile') {
    $controller = new StudentController();
    $controller->profile();
}

// =====================================================
// REPORT ROUTES
// =====================================================
elseif ($path == 'reports' && $method == 'GET') {
    $controller = new ReportController();
    $controller->index();
}
elseif ($path == 'reports' && $method == 'POST') {
    $controller = new ReportController();
    $controller->index();
}
elseif ($path == 'reports/download' && $method == 'POST') {
    $controller = new ReportController();
    $controller->downloadPdf();
}
elseif ($path == 'reports/export' && $method == 'POST') {
    $controller = new ReportController();
    $controller->exportExcel();
}

// =====================================================
// 404 NOT FOUND
// =====================================================
else {
    echo "<h1>404 - Page Not Found</h1>";
    echo "<p>Requested path: " . htmlspecialchars($path) . "</p>";
    echo "<p>Request method: " . htmlspecialchars($method) . "</p>";
    echo "<a href='" . BASE_URL . "login'>Go to Login</a>";
}
?>