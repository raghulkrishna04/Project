<?php
// pages/update_profile.php
// This should handle POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ?page=profile');
    exit();
}

// Process profile update
$name = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
$company = trim($_POST['company'] ?? '');
$gst = trim($_POST['gst'] ?? '');

// Validate
if (empty($name)) {
    $_SESSION['flash_message'] = 'Name is required';
    $_SESSION['flash_type'] = 'danger';
    header('Location: ?page=profile');
    exit();
}

// Update user in database (pseudo-code)
// You need to implement this based on your database structure
try {
    $user_id = $_SESSION['user_id'];
    // $stmt = $pdo->prepare("UPDATE users SET name = ?, phone = ?, address = ?, company = ?, gst = ? WHERE id = ?");
    // $stmt->execute([$name, $phone, $address, $company, $gst, $user_id]);
    
    // Update session
    $_SESSION['user_name'] = $name;
    
    $_SESSION['flash_message'] = 'Profile updated successfully!';
    $_SESSION['flash_type'] = 'success';
} catch (Exception $e) {
    $_SESSION['flash_message'] = 'Error updating profile: ' . $e->getMessage();
    $_SESSION['flash_type'] = 'danger';
}

header('Location: ?page=profile');
exit();
?>