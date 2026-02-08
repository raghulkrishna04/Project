<?php
if (!isLoggedIn() || getUserType() !== 'transporter') {
    redirect('login', 'Please login as transporter.');
}
?>

<div class="hero-section" style="
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    padding: 60px 0;
    text-align: center;
">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">
            <i class="fas fa-plus-circle"></i> Add New Vehicle
        </h1>
        <p class="lead">List another vehicle to increase your earning potential</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-truck me-2"></i> Vehicle Details</h4>
                </div>
                <div class="card-body p-4">
                    <!-- Similar form to transporter registration but only for vehicles -->
                    <form id="addVehicleForm">
                        <!-- Vehicle details form -->
                        <div class="text-center mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save me-2"></i> Save Vehicle
                            </button>
                            <a href="?page=transporter_dashboard" class="btn btn-outline-secondary ms-2">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>