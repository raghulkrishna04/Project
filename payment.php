<?php
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    redirect('../auth/login.php');
}

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

// Get booking details
$booking_result = $db->query("SELECT b.*, v.vehicle_type FROM bookings b 
                             JOIN vehicles v ON b.vehicle_id = v.id 
                             WHERE b.id = $booking_id AND b.shipper_id = " . $_SESSION['user_id']);
if ($booking_result->num_rows == 0) {
    die("Booking not found!");
}
$booking = $booking_result->fetch_assoc();

// Process payment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_method = sanitize($_POST['payment_method']);
    $transaction_id = generateTransactionId();
    
    // In real app, integrate with Razorpay/Stripe
    // For now, simulate payment
    $sql = "INSERT INTO payments (booking_id, transaction_id, amount, payment_method, status) 
            VALUES ($booking_id, '$transaction_id', {$booking['total_amount']}, 
            '$payment_method', 'completed')";
    
    if ($db->query($sql)) {
        // Update booking status
        $db->query("UPDATE bookings SET status = 'confirmed' WHERE id = $booking_id");
        
        $_SESSION['success'] = "Payment successful! Booking confirmed.";
        redirect("booking-details.php?id=$booking_id");
    }
}
?>

<?php 
$page_title = "Make Payment";
include '../includes/header.php'; 
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-credit-card"></i> Payment</h4>
            </div>
            <div class="card-body">
                <!-- Booking Summary -->
                <div class="alert alert-info">
                    <h5>Booking Summary:</h5>
                    <p>
                        <strong>Vehicle:</strong> <?php echo $booking['vehicle_type']; ?><br>
                        <strong>Pickup:</strong> <?php echo $booking['pickup_location']; ?><br>
                        <strong>Drop:</strong> <?php echo $booking['drop_location']; ?><br>
                        <strong>Distance:</strong> <?php echo $booking['distance']; ?> km<br>
                        <strong>Amount:</strong> ₹<?php echo $booking['total_amount']; ?>
                    </p>
                </div>
                
                <form method="POST" action="">
                    <div class="mb-4">
                        <label class="form-label">Select Payment Method</label>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check card border p-3">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           value="credit_card" id="credit_card" checked>
                                    <label class="form-check-label" for="credit_card">
                                        <i class="fas fa-credit-card fa-2x"></i><br>
                                        Credit/Debit Card
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check card border p-3">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           value="upi" id="upi">
                                    <label class="form-check-label" for="upi">
                                        <i class="fas fa-mobile-alt fa-2x"></i><br>
                                        UPI
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check card border p-3">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           value="netbanking" id="netbanking">
                                    <label class="form-check-label" for="netbanking">
                                        <i class="fas fa-university fa-2x"></i><br>
                                        Net Banking
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-check card border p-3">
                                    <input class="form-check-input" type="radio" name="payment_method" 
                                           value="cash" id="cash">
                                    <label class="form-check-label" for="cash">
                                        <i class="fas fa-money-bill-wave fa-2x"></i><br>
                                        Cash on Delivery
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- For demo, show mock payment fields -->
                    <div id="card_details" style="display: block;">
                        <div class="mb-3">
                            <label class="form-label">Card Number</label>
                            <input type="text" class="form-control" value="4111 1111 1111 1111" readonly>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Expiry Date</label>
                                <input type="text" class="form-control" value="12/25" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">CVV</label>
                                <input type="text" class="form-control" value="123" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i> 
                        This is a demo. No real payment will be processed.
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-lock"></i> Pay ₹<?php echo $booking['total_amount']; ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Show/hide payment method details
$('input[name="payment_method"]').change(function() {
    $('#card_details').hide();
    if($(this).val() == 'credit_card') {
        $('#card_details').show();
    }
});
</script>

<?php include '../includes/footer.php'; ?>