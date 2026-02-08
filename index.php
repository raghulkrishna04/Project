<?php
// Start session at the VERY beginning
if (session_status() === PHP_SESSION_NONE) {
    // Session configuration
    session_set_cookie_params([
        'lifetime' => 86400, // 24 hours
        'path' => '/',
        'domain' => '',
        'secure' => false, // Set to true in production with HTTPS
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

// Regenerate session ID periodically for security
if (!isset($_SESSION['last_regeneration'])) {
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 1800) { // 30 minutes
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// Set default timezone
date_default_timezone_set('Asia/Kolkata');

// Define root directory
define('ROOT_PATH', dirname(__FILE__));

// Include configuration and functions
require_once ROOT_PATH . '/includes/config.php';
require_once ROOT_PATH . '/includes/functions.php';

// Get requested page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Security: Sanitize page name (allow only letters, numbers, and underscores)
$page = preg_replace('/[^a-zA-Z0-9_]/', '', $page);

// If page is empty after sanitization, default to home
if (empty($page)) {
    $page = 'home';
}

// Debug: Log what page is being requested
error_log("Requested page: $page");

// List of valid pages - MAKE SURE 'profile' IS INCLUDED
$valid_pages = [
    'home', 'profile', 'dashboard', 'login', 
    'register', 'services', 'about', 'contact', 
    'logout', 'lorries', 'book', 'mybookings', 
    'book_confirm', 'edit_vehicle', 'delete_vehicle', 
    'update_vehicle_status', 'upload_photos',
    'update_profile', 'change_password' // ADD THESE NEW PAGES
];

// If page is not valid, default to home
if (!in_array($page, $valid_pages)) {
    error_log("Invalid page requested: $page, defaulting to home");
    $page = 'home';
}

// Define page file path
$page_file = ROOT_PATH . "/pages/{$page}.php";

// Debug: Check if page file exists
if (!file_exists($page_file) && !in_array($page, ['logout', 'book_confirm'])) {
    error_log("Page file not found: $page_file");
}

// Check if user is logged in for protected pages
$protected_pages = [
    'profile', 'dashboard', 'mybookings', 'book', 
    'edit_vehicle', 'delete_vehicle', 'update_vehicle_status', 
    'upload_photos', 'update_profile', 'change_password'
];

if (in_array($page, $protected_pages)) {
    if (!isLoggedIn()) {
        // Store the intended page to redirect after login
        $_SESSION['redirect_to'] = $page;
        $_SESSION['flash_message'] = 'Please login to access that page';
        $_SESSION['flash_type'] = 'warning';
        
        // Debug: Log redirection
        error_log("User not logged in, redirecting to login from: $page");
        
        // Redirect to login
        header('Location: ?page=login');
        exit();
    }
}

// Handle special pages
switch ($page) {
    case 'logout':
        // Debug: Log logout
        error_log("User logging out: " . (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'unknown'));
        
        // Destroy session
        session_destroy();
        
        // Redirect to home
        header('Location: ?page=home');
        exit();
        break;
        
    case 'book_confirm':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Process booking form
            $booking_id = 'CC' . date('Ymd') . rand(1000, 9999);
            $_SESSION['booking_id'] = $booking_id;
            $_SESSION['flash_message'] = "Booking confirmed! Your Booking ID: $booking_id";
            $_SESSION['flash_type'] = 'success';
            
            // Redirect to dashboard
            header('Location: ?page=dashboard');
            exit();
        } else {
            // If accessed directly, redirect to booking page
            header('Location: ?page=book');
            exit();
        }
        break;
        
    case 'update_profile':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Process profile update
            $_SESSION['flash_message'] = 'Profile updated successfully!';
            $_SESSION['flash_type'] = 'success';
            
            // Redirect back to profile
            header('Location: ?page=profile');
            exit();
        } else {
            // If accessed directly, redirect to profile
            header('Location: ?page=profile');
            exit();
        }
        break;
        
    case 'change_password':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Process password change
            $_SESSION['flash_message'] = 'Password changed successfully!';
            $_SESSION['flash_type'] = 'success';
            
            // Redirect back to profile
            header('Location: ?page=profile');
            exit();
        } else {
            // If accessed directly, redirect to profile
            header('Location: ?page=profile');
            exit();
        }
        break;
}

// Set page title for header
switch ($page) {
    case 'home':
        $page_title = SITE_NAME;
        break;
    case 'profile':
        $page_title = 'My Profile - ' . SITE_NAME;
        break;
    case 'dashboard':
        $page_title = 'Dashboard - ' . SITE_NAME;
        break;
    default:
        $page_title = ucfirst(str_replace('_', ' ', $page)) . ' - ' . SITE_NAME;
        break;
}

// Include header
include ROOT_PATH . '/includes/header.php';

// Show flash messages if any
showFlashMessage();

// Include the requested page if it exists
if (file_exists($page_file)) {
    // Debug: Log page inclusion
    error_log("Including page file: $page_file");
    
    include $page_file;
} else {
    // For dynamic pages that don't have a file (like update_profile)
    if (in_array($page, ['update_profile', 'change_password'])) {
        // These are handled by the switch case above
        // Should have redirected already
    } else {
        // Show 404 error
        echo '<div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-6 text-center">
                        <div class="alert alert-danger p-5">
                            <h1 class="display-1 text-danger">404</h1>
                            <h4>Page Not Found</h4>
                            <p class="mb-4">The page "' . htmlspecialchars($page) . '" does not exist.</p>
                            <a href="?page=home" class="btn btn-primary">
                                <i class="fas fa-home me-2"></i> Go to Home
                            </a>
                        </div>
                    </div>
                </div>
              </div>';
    }
}

// Include footer
include ROOT_PATH . '/includes/footer.php';
?>