<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['user_name'] = 'Rahul Sharma';
$_SESSION['user_email'] = 'rahul@example.com';
$_SESSION['user_phone'] = '+91 9876543210';
$_SESSION['user_type'] = 'shipper';
$_SESSION['user_company'] = 'Sharma Traders';
$_SESSION['joined_date'] = '2023-01-15';

echo '<div class="container mt-5">
        <div class="alert alert-success">
            <h4>Test Login Successful!</h4>
            <p>Session has been set with test user data.</p>
            <a href="index.php" class="btn btn-primary">Go to Home</a>
            <a href="?page=profile" class="btn btn-outline-primary">View Profile</a>
            <a href="?page=dashboard" class="btn btn-outline-success">Go to Dashboard</a>
        </div>
      </div>';
?>