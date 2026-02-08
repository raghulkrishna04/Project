<?php
// This would handle form submission and show confirmation
// You'll need to add 'book_confirm' to valid pages array

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Process booking
    // Save to database (in real app)
    
    $booking_id = 'CC' . date('Ymd') . rand(1000, 9999);
    $_SESSION['last_booking'] = $booking_id;
    
    redirect('dashboard', 'Booking confirmed! Your Booking ID: ' . $booking_id, 'success');
} else {
    redirect('book', 'Please fill the booking form first.');
}
?>