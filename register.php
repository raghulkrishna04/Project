<?php
// auth/register.php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $user_type = $_POST['user_type'];
    
    // Set session
    $_SESSION['user_id'] = 2;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_type'] = $user_type;
    $_SESSION['email'] = $email;
    
    header('Location: ../index.php?page=dashboard');
    exit();
}

$page_title = "Register";
include '../includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-plus"></i> Register</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">I want to:</label>
                            <select name="user_type" class="form-select" required>
                                <option value="">Select</option>
                                <option value="shipper">Book/Ship Goods</option>
                                <option value="owner">Register My Lorry</option>
                                <option value="driver">Work as Driver</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" class="form-control" value="demo123" readonly>
                            <small class="text-muted">For demo, password is not required</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>
                    <div class="mt-3 text-center">
                        <p class="mb-0">Already have account? <a href="login.php">Login</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>