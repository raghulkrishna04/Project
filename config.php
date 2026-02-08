<?php
// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Site Configuration
define('SITE_NAME', 'Cargo Connect');
define('SITE_URL', 'http://localhost/cargoconnect/');
define('SITE_EMAIL', 'info@cargoconnect.com');
define('CONTACT_PHONE', '+91 98765 43210');

// Database Configuration (if needed later)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cargoconnect_db');

// Default timezone
date_default_timezone_set('Asia/Kolkata');
?>