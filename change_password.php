<?php
// pages/change_password.php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ?page=profile');
    exit();
}

$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// Validate
if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
    $_SESSION['flash_message'] = 'All password fields are required';
    $_SESSION['flash_type'] = 'danger';
    header('Location: ?page=profile');
    exit();
}

if ($new_password !== $confirm_password) {
    $_SESSION['flash_message'] = 'New passwords do not match';
    $_SESSION['flash_type'] = 'danger';
    header('Location: ?page=profile');
    exit();
}

if (strlen($new_password) < 8) {
    $_SESSION['flash_message'] = 'Password must be at least 8 characters';
    $_SESSION['flash_type'] = 'danger';
    header('Location: ?page=profile');
    exit();
}

// Verify current password and update (pseudo-code)
// You need to implement this based on your database
try {
    $user_id = $_SESSION['user_id'];
    // 1. Get current password hash from database
    // 2. Verify $current_password matches
    // 3. If matches, hash new password and update database
    
    $_SESSION['flash_message'] = 'Password changed successfully!';
    $_SESSION['flash_type'] = 'success';
} catch (Exception $e) {
    $_SESSION['flash_message'] = 'Error changing password: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'danger';
}

header('Location: ?page=profile');
exit();
?>