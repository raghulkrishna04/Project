<?php
// upload_handler.php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';

// Only transporters can upload
if (!isLoggedIn() || getUserType() !== 'transporter') {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['vehicle_photos'])) {
    $vehicle_id = $_POST['vehicle_id'] ?? 0;
    $upload_dir = __DIR__ . '/uploads/vehicles/' . $vehicle_id . '/';
    
    // Create directory if doesn't exist
    if (!file_exists($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    $uploaded_files = [];
    $errors = [];
    
    foreach ($_FILES['vehicle_photos']['tmp_name'] as $key => $tmp_name) {
        $file_name = $_FILES['vehicle_photos']['name'][$key];
        $file_size = $_FILES['vehicle_photos']['size'][$key];
        $file_tmp = $_FILES['vehicle_photos']['tmp_name'][$key];
        $file_type = $_FILES['vehicle_photos']['type'][$key];
        
        // Validate file
        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
        $max_size = 5 * 1024 * 1024; // 5MB
        
        if (!in_array($file_type, $allowed_types)) {
            $errors[] = "$file_name is not a valid image type";
            continue;
        }
        
        if ($file_size > $max_size) {
            $errors[] = "$file_name exceeds 5MB limit";
            continue;
        }
        
        // Generate unique filename
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $new_filename = uniqid() . '_' . time() . '.' . $file_ext;
        $destination = $upload_dir . $new_filename;
        
        // Move uploaded file
        if (move_uploaded_file($file_tmp, $destination)) {
            $uploaded_files[] = [
                'original_name' => $file_name,
                'saved_name' => $new_filename,
                'path' => 'uploads/vehicles/' . $vehicle_id . '/' . $new_filename
            ];
        } else {
            $errors[] = "Failed to upload $file_name";
        }
    }
    
    if (empty($errors) && !empty($uploaded_files)) {
        // Save to database (in real app)
        echo json_encode([
            'success' => true,
            'message' => 'Photos uploaded successfully',
            'files' => $uploaded_files
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Some files failed to upload',
            'errors' => $errors,
            'uploaded' => $uploaded_files
        ]);
    }
} else {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'No files uploaded']);
}
?>