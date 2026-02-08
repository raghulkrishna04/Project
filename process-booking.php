<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please login to book.']);
    exit();
}

$user = currentUser();
if ($user['user_type'] != 'shipper') {
    echo json_encode(['success' => false, 'message' => 'Only shippers can book lorries.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $vehicle_id = intval($_POST['vehicle_id']);
    $pickup_location = sanitize($_POST['pickup_location']);
    $drop_location = sanitize($_POST['drop_location']);
    $goods_type = sanitize($_POST['goods_type']);
    $goods_weight = floatval($_POST['goods_weight']);
    
    // Get vehicle details
    $vehicle_result = $db->query("SELECT * FROM vehicles WHERE id = $vehicle_id");
    if ($vehicle_result->num_rows == 0) {
        echo json_encode(['success' => false, 'message' => 'Vehicle not found.']);
        exit();
    }
    
    $vehicle = $vehicle_result->fetch_assoc();
    
    // Calculate distance and amount
    $distance = calculateDistance($pickup_location, $drop_location);
    $total_amount = $distance * $vehicle['price_per_km'];
    
    // Create booking
    $shipper_id = $user['id'];
    $sql = "INSERT INTO bookings (shipper_id, vehicle_id, pickup_location, drop_location, 
            distance, total_amount, goods_type, goods_weight) 
            VALUES ($shipper_id, $vehicle_id, '$pickup_location', '$drop_location', 
            $distance, $total_amount, '$goods_type', $goods_weight)";
    
    if ($db->query($sql)) {
        $booking_id = $db->insertId();
        
        // Update vehicle availability
        $db->query("UPDATE vehicles SET availability = 'booked' WHERE id = $vehicle_id");
        
        echo json_encode([
            'success' => true, 
            'message' => 'Booking created successfully!',
            'booking_id' => $booking_id,
            'redirect' => '../index.php?page=dashboard'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to create booking.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>