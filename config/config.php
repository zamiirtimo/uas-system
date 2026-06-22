<?php
// =====================================================
// APPLICATION CONFIGURATION
// =====================================================

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'uas_mvc');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application URL (dynamic: scheme + host + app directory + /public/)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
// SCRIPT_NAME should point to /public/index.php
$baseDir = $scriptDir;
if (basename($baseDir) === 'public') {
    // keep /public
} else {
    // if index.php not in /public, still append /public
    $baseDir .= '/public';
}
$baseUrl = $protocol . '://' . $host . $baseDir . '/';
define('BASE_URL', $baseUrl);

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