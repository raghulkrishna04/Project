<?php
/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get current user data with default values
 */
function currentUser() {
    if (isLoggedIn()) {
        // Return user data from session with defaults
        return [
            'id' => $_SESSION['user_id'] ?? 0,
            'name' => $_SESSION['user_name'] ?? 'User',
            'email' => $_SESSION['user_email'] ?? '',
            'phone' => $_SESSION['user_phone'] ?? '',
            'type' => $_SESSION['user_type'] ?? 'shipper',
            'user_type' => $_SESSION['user_type'] ?? 'shipper', // For backward compatibility
            'company' => $_SESSION['user_company'] ?? 'Individual',
            'joined_date' => $_SESSION['joined_date'] ?? date('Y-m-d'),
            'verified' => $_SESSION['verified'] ?? false,
            'transporter_id' => $_SESSION['transporter_id'] ?? 0
        ];
    }
    
    // Return guest user data
    return [
        'id' => 0,
        'name' => 'Guest',
        'email' => '',
        'type' => 'guest',
        'user_type' => 'guest',
        'phone' => '',
        'company' => '',
        'joined_date' => '',
        'verified' => false,
        'transporter_id' => 0
    ];
}

/**
 * Get user display name
 */
function getUserName() {
    $user = currentUser();
    return htmlspecialchars($user['name']);
}

/**
 * Get user type (use 'type' key consistently)
 */
function getUserType() {
    $user = currentUser();
    return $user['type'];
}

/**
 * Check if user is a transporter
 */
function isTransporter() {
    $user = currentUser();
    return $user && $user['type'] === 'transporter';
}

/**
 * Check if user is a transporter user (alias for isTransporter)
 */
function isTransporterUser() {
    return isTransporter();
}

/**
 * Check if user is a shipper
 */
function isShipper() {
    $user = currentUser();
    return $user && $user['type'] === 'shipper';
}

/**
 * Check if user is a driver
 */
function isDriver() {
    $user = currentUser();
    return $user && $user['type'] === 'driver';
}

/**
 * Check if user is a guest (not logged in)
 */
function isGuest() {
    $user = currentUser();
    return $user['id'] === 0;
}

/**
 * Check if transporter is verified
 */
function isTransporterVerified() {
    $user = currentUser();
    return isTransporter() && ($user['verified'] ?? false);
}

/**
 * Check if user can list vehicle
 */
function canListVehicle() {
    $user = currentUser();
    return isTransporter() && ($user['verified'] ?? false);
}

/**
 * Redirect to another page
 */
function redirect($page, $message = '', $message_type = 'success') {
    if (!empty($message)) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $message_type;
    }
    header("Location: " . SITE_URL . "index.php?page=$page");
    exit();
}

/**
 * Show flash message
 */
function showFlashMessage() {
    if (isset($_SESSION['flash_message'])) {
        $type = $_SESSION['flash_type'] ?? 'info';
        $message = $_SESSION['flash_message'];
        
        $alert_class = '';
        switch($type) {
            case 'success': $alert_class = 'alert-success'; break;
            case 'error': $alert_class = 'alert-danger'; break;
            case 'warning': $alert_class = 'alert-warning'; break;
            default: $alert_class = 'alert-info';
        }
        
        echo "<div class='alert $alert_class alert-dismissible fade show' role='alert'>
                $message
                <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
              </div>";
        
        // Clear the message
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }
}

/**
 * Format date
 */
function formatDate($date, $format = 'd M Y') {
    if (empty($date)) return 'N/A';
    return date($format, strtotime($date));
}

/**
 * Get user initials for avatar
 */
function getUserInitials($name = null) {
    if (!$name) {
        $name = getUserName();
    }
    
    $words = explode(' ', $name);
    $initials = '';
    $count = 0;
    
    foreach ($words as $word) {
        if (trim($word) !== '') {
            $initials .= strtoupper(substr($word, 0, 1));
            $count++;
            if ($count >= 2) break;
        }
    }
    
    return $initials ?: 'U';
}

/**
 * Get user avatar URL
 */
function getUserAvatar($size = 100) {
    $user = currentUser();
    $name = $user['name'];
    $initials = getUserInitials($name);
    
    return "https://ui-avatars.com/api/?name=" . urlencode($initials) . 
           "&background=3498db&color=fff&size=$size&bold=true";
}

/**
 * Get user badge based on type
 */
function getUserBadge() {
    $type = getUserType();
    $badges = [
        'shipper' => ['class' => 'bg-primary', 'text' => 'Shipper'],
        'transporter' => ['class' => 'bg-success', 'text' => 'Transporter'],
        'driver' => ['class' => 'bg-warning', 'text' => 'Driver'],
        'guest' => ['class' => 'bg-secondary', 'text' => 'Guest']
    ];
    
    $badge = $badges[$type] ?? $badges['guest'];
    return "<span class='badge {$badge['class']}'>{$badge['text']}</span>";
}

/**
 * Log user activity
 */
function logActivity($action, $details = '') {
    if (isLoggedIn()) {
        $user_id = currentUser()['id'];
        $timestamp = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        
        // In a real app, save to database
        // For now, just log to file for debugging
        $log_dir = __DIR__ . '/../logs/';
        if (!file_exists($log_dir)) {
            mkdir($log_dir, 0777, true);
        }
        
        $log_message = "[$timestamp] User $user_id ($ip): $action - $details\n";
        error_log($log_message, 3, $log_dir . 'activity.log');
    }
}

/**
 * Sanitize input
 */
function sanitize($input) {
    if (is_array($input)) {
        return array_map('sanitize', $input);
    }
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * Get user-friendly error message
 */
function getErrorMessage($error_code) {
    $errors = [
        'login_failed' => 'Invalid email or password. Please try again.',
        'email_exists' => 'This email is already registered.',
        'invalid_input' => 'Please fill all required fields correctly.',
        'password_mismatch' => 'Passwords do not match.',
        'weak_password' => 'Password must be at least 8 characters long.',
        'session_expired' => 'Your session has expired. Please login again.',
        'access_denied' => 'You do not have permission to access this page.',
        'not_found' => 'The requested resource was not found.',
        'server_error' => 'Something went wrong. Please try again later.',
        'vehicle_not_found' => 'Vehicle not found.',
        'not_transporter' => 'Only transporters can perform this action.',
        'not_verified' => 'Your account needs to be verified first.',
        'invalid_vehicle' => 'Invalid vehicle information.',
        'upload_failed' => 'Failed to upload file.',
        'file_too_large' => 'File is too large. Maximum size is 5MB.',
        'invalid_file_type' => 'Invalid file type. Only JPG and PNG are allowed.',
        'delete_failed' => 'Failed to delete vehicle.'
    ];
    
    return $errors[$error_code] ?? 'An error occurred.';
}

/**
 * Generate random string
 */
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $randomString;
}

/**
 * Calculate distance between two locations (simplified)
 */
function calculateDistance($from, $to) {
    // In a real app, use Google Maps API or similar
    // This is just a placeholder
    return rand(100, 5000); // Random distance in km for demo
}

/**
 * Format currency
 */
function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

/**
 * Get current URL
 */
function currentUrl() {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
    return $protocol . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
}

/**
 * Debug function (for development only)
 */
function debug($data, $exit = true) {
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    if ($exit) exit();
}

/**
 * Get transporter's vehicles
 */
function getTransporterVehicles($transporter_id = null) {
    if (!$transporter_id) {
        $user = currentUser();
        $transporter_id = $user['transporter_id'] ?? $user['id'];
    }
    
    // In real app, fetch from database
    // For demo, return mock data
    return [
        [
            'id' => 1,
            'transporter_id' => $transporter_id,
            'registration_no' => 'MH 12 AB 1234',
            'brand' => 'Tata',
            'model' => '407',
            'type' => 'lcv',
            'vehicle_type' => 'lcv',
            'capacity' => 4,
            'length' => 14,
            'width' => 7,
            'height' => 7,
            'body_type' => 'closed',
            'fuel_type' => 'diesel',
            'color' => 'White',
            'manufacture_year' => 2020,
            'rate_per_km' => 85,
            'minimum_charge' => 1500,
            'status' => 'available',
            'availability_notes' => '',
            'features' => ['gps', 'tarpaulin'],
            'additional_features' => '',
            'photos' => [
                'front' => 'vehicles/1/front.jpg',
                'side' => 'vehicles/1/side.jpg'
            ],
            'created_at' => '2024-01-01',
            'updated_at' => '2024-01-22'
        ],
        [
            'id' => 2,
            'transporter_id' => $transporter_id,
            'registration_no' => 'MH 12 CD 5678',
            'brand' => 'Ashok Leyland',
            'model' => 'Boss',
            'type' => 'truck',
            'vehicle_type' => 'truck',
            'capacity' => 16,
            'length' => 32,
            'width' => 8,
            'height' => 8,
            'body_type' => 'open',
            'fuel_type' => 'diesel',
            'color' => 'Blue',
            'manufacture_year' => 2019,
            'rate_per_km' => 120,
            'minimum_charge' => 2500,
            'status' => 'on_trip',
            'availability_notes' => 'Available from Jan 25',
            'features' => ['gps', 'air_suspension'],
            'additional_features' => 'Hydraulic lift gate',
            'photos' => [
                'front' => 'vehicles/2/front.jpg'
            ],
            'created_at' => '2024-01-15',
            'updated_at' => '2024-01-20'
        ]
    ];
}

/**
 * Get vehicle by ID
 */
function getVehicleById($vehicle_id, $transporter_id = null) {
    $vehicles = getTransporterVehicles($transporter_id);
    
    foreach ($vehicles as $vehicle) {
        if ($vehicle['id'] == $vehicle_id) {
            return $vehicle;
        }
    }
    
    return null;
}

/**
 * Check if vehicle belongs to transporter
 */
function isVehicleOwner($vehicle_id, $transporter_id = null) {
    $vehicle = getVehicleById($vehicle_id, $transporter_id);
    if (!$vehicle) return false;
    
    $user = currentUser();
    $check_transporter_id = $transporter_id ?? ($user['transporter_id'] ?? $user['id']);
    
    return $vehicle['transporter_id'] == $check_transporter_id;
}

/**
 * Delete vehicle
 */
function deleteVehicle($vehicle_id, $transporter_id = null) {
    if (!isVehicleOwner($vehicle_id, $transporter_id)) {
        return [
            'success' => false,
            'message' => 'You are not authorized to delete this vehicle.'
        ];
    }
    
    // In real app:
    // 1. Delete vehicle from database
    // 2. Delete associated photos from server
    // 3. Delete any bookings for this vehicle
    // 4. Log the action
    
    logActivity('delete_vehicle', "Vehicle ID: $vehicle_id deleted");
    
    return [
        'success' => true,
        'message' => 'Vehicle deleted successfully.'
    ];
}

/**
 * Update vehicle status
 */
function updateVehicleStatus($vehicle_id, $status, $notes = '', $transporter_id = null) {
    if (!isVehicleOwner($vehicle_id, $transporter_id)) {
        return [
            'success' => false,
            'message' => 'You are not authorized to update this vehicle.'
        ];
    }
    
    // Validate status
    $valid_statuses = ['available', 'unavailable', 'on_trip', 'maintenance'];
    if (!in_array($status, $valid_statuses)) {
        return [
            'success' => false,
            'message' => 'Invalid status value.'
        ];
    }
    
    // In real app, update in database
    logActivity('update_vehicle_status', "Vehicle ID: $vehicle_id, Status: $status, Notes: $notes");
    
    return [
        'success' => true,
        'message' => 'Vehicle status updated successfully.',
        'status' => $status,
        'notes' => $notes
    ];
}

/**
 * Save vehicle data
 */
function saveVehicle($vehicle_data, $transporter_id = null) {
    if (!isTransporter()) {
        return [
            'success' => false,
            'message' => 'Only transporters can save vehicles.'
        ];
    }
    
    // Validate required fields
    $required_fields = ['registration_no', 'brand', 'model', 'capacity', 'length', 'body_type', 'rate_per_km'];
    foreach ($required_fields as $field) {
        if (empty($vehicle_data[$field])) {
            return [
                'success' => false,
                'message' => "Required field '$field' is missing."
            ];
        }
    }
    
    // Validate registration number format
    if (!preg_match('/^[A-Z]{2}\s\d{1,2}\s[A-Z]{1,2}\s\d{1,4}$/i', $vehicle_data['registration_no'])) {
        return [
            'success' => false,
            'message' => 'Invalid vehicle registration number format.'
        ];
    }
    
    // Validate capacity
    if ($vehicle_data['capacity'] <= 0) {
        return [
            'success' => false,
            'message' => 'Capacity must be greater than 0.'
        ];
    }
    
    // Validate rate
    if ($vehicle_data['rate_per_km'] <= 0) {
        return [
            'success' => false,
            'message' => 'Rate per KM must be greater than 0.'
        ];
    }
    
    // In real app, save to database
    $vehicle_id = $vehicle_data['id'] ?? uniqid();
    $user = currentUser();
    $transporter_id = $transporter_id ?? ($user['transporter_id'] ?? $user['id']);
    
    logActivity('save_vehicle', "Vehicle ID: $vehicle_id saved for transporter ID: $transporter_id");
    
    return [
        'success' => true,
        'message' => 'Vehicle saved successfully.',
        'vehicle_id' => $vehicle_id
    ];
}

/**
 * Handle file upload
 */
function uploadVehiclePhoto($file, $vehicle_id, $photo_type = 'front') {
    // Validate file
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return [
            'success' => false,
            'message' => 'File upload error.'
        ];
    }
    
    // Validate file size (5MB max)
    $max_size = 5 * 1024 * 1024;
    if ($file['size'] > $max_size) {
        return [
            'success' => false,
            'message' => 'File is too large. Maximum size is 5MB.'
        ];
    }
    
    // Validate file type
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    $file_type = mime_content_type($file['tmp_name']);
    if (!in_array($file_type, $allowed_types)) {
        return [
            'success' => false,
            'message' => 'Invalid file type. Only JPG and PNG are allowed.'
        ];
    }
    
    // Create upload directory
    $upload_dir = __DIR__ . "/../uploads/vehicles/$vehicle_id/";
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = $photo_type . '_' . time() . '_' . uniqid() . '.' . $extension;
    $destination = $upload_dir . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return [
            'success' => true,
            'message' => 'File uploaded successfully.',
            'filename' => $filename,
            'path' => "vehicles/$vehicle_id/$filename",
            'full_path' => $destination
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Failed to save uploaded file.'
    ];
}

/**
 * Delete vehicle photo
 */
function deleteVehiclePhoto($vehicle_id, $filename) {
    $file_path = __DIR__ . "/../uploads/vehicles/$vehicle_id/$filename";
    
    if (file_exists($file_path)) {
        if (unlink($file_path)) {
            // Remove directory if empty
            $dir = dirname($file_path);
            if (count(scandir($dir)) == 2) { // Only . and ..
                rmdir($dir);
            }
            return [
                'success' => true,
                'message' => 'Photo deleted successfully.'
            ];
        }
    }
    
    return [
        'success' => false,
        'message' => 'Photo not found or could not be deleted.'
    ];
}

/**
 * Get vehicle photo URL
 */
function getVehiclePhotoUrl($path, $default = '') {
    if (empty($path)) {
        return $default ?: 'https://via.placeholder.com/400x250/3498db/ffffff?text=Vehicle+Photo';
    }
    
    // Check if it's a local file
    if (file_exists(__DIR__ . "/../uploads/$path")) {
        return SITE_URL . "uploads/$path";
    }
    
    return $path; // Could be external URL
}

/**
 * Get vehicle status badge
 */
function getVehicleStatusBadge($status) {
    $statuses = [
        'available' => ['class' => 'bg-success', 'text' => 'Available', 'icon' => '✅'],
        'unavailable' => ['class' => 'bg-danger', 'text' => 'Unavailable', 'icon' => '⛔'],
        'on_trip' => ['class' => 'bg-warning', 'text' => 'On Trip', 'icon' => '🚚'],
        'maintenance' => ['class' => 'bg-info', 'text' => 'Maintenance', 'icon' => '🔧']
    ];
    
    $status_info = $statuses[$status] ?? $statuses['unavailable'];
    return "<span class='badge {$status_info['class']}'>
                {$status_info['icon']} {$status_info['text']}
            </span>";
}

/**
 * Get vehicle type label
 */
function getVehicleTypeLabel($type) {
    $types = [
        'pickup' => 'Pickup Van',
        'tempo' => 'Tempo',
        'lcv' => 'Light Commercial Vehicle (LCV)',
        'tipper' => 'Tipper',
        'truck' => 'Truck',
        'container' => 'Container Carrier',
        'trailer' => 'Trailer',
        'tanker' => 'Tanker',
        'reefer' => 'Reefer Truck'
    ];
    
    return $types[$type] ?? ucfirst($type);
}

/**
 * Get body type label
 */
function getBodyTypeLabel($type) {
    $types = [
        'open' => 'Open Body',
        'closed' => 'Closed Body',
        'container' => 'Container',
        'flatbed' => 'Flatbed',
        'tipper' => 'Tipper',
        'tanker' => 'Tanker',
        'reefer' => 'Reefer (Refrigerated)'
    ];
    
    return $types[$type] ?? ucfirst($type);
}

/**
 * Generate vehicle ID
 */
function generateVehicleId() {
    return 'VH' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}
?>