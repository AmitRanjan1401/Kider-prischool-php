<?php
// Site Configuration
define('SITE_NAME', 'Kider Preschool');
define('SITE_URL', 'http://localhost/kider-preschool');
define('ADMIN_EMAIL', 'admin@kider.com');

// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'kider_preschool');
define('DB_PORT', '3307');

// ✅ PATH CONFIGURATION - YEH IMPORTANT HAI
define('ROOT_PATH', dirname(__DIR__) . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('ADMIN_PATH', ROOT_PATH . 'admin/');
define('UPLOADS_PATH', ROOT_PATH . 'uploads/');

// ✅ ASSETS PATH - YEH SAHI SE SET KARO
define('ASSETS_PATH', SITE_URL . '/assets/');  // http://localhost/kider-preschool/assets/

// Session Start
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Time Zone
date_default_timezone_set('Asia/Kolkata');
?>