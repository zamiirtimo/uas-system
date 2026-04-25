<?php
// =====================================================
// APPLICATION CONFIGURATION
// =====================================================

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'uas_mvc');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application URL (change this to your local path)
define('BASE_URL', 'http://localhost/uas_mvc/public/');

// Application name
define('APP_NAME', 'University Attendance System');

// Session name
define('SESSION_NAME', 'uas_session');

// Timezone
date_default_timezone_set('Africa/Mogadishu');

// Error reporting (turn off in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>