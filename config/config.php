<?php
// Google OAuth Configuration
define('GOOGLE_CLIENT_ID', 'your-google-client-id');
define('GOOGLE_CLIENT_SECRET', 'your-google-client-secret');
define('GOOGLE_REDIRECT_URI', 'http://localhost/Sample%20Product%20management/user/login.php');

// Site Configuration
define('SITE_URL', 'http://localhost/Sample%20Product%20management');
define('ADMIN_URL', SITE_URL . '/admin');
define('USER_URL', SITE_URL . '/user');
define('PUBLIC_URL', SITE_URL . '/public');

// File Upload Configuration
define('UPLOAD_PATH', 'assets/images/products/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Session Configuration
session_start();

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
