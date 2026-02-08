<?php
// Only transporters can access
if (!isLoggedIn() || getUserType() !== 'transporter') {
    redirect('login', 'Please login as transporter to access dashboard.');
}
?>

<div class="hero-section" style="
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: white;
    padding: 60px 0 40px;
">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-3">
                    <i class="fas fa-tachometer-alt"></i> Transporter Dashboard
                </h1>
                <p class="lead mb-0">Welcome back, <?php echo htmlspecialchars(getUserName()); ?>!</p>
                <p class="mb-0">
                    <span class="badge bg-light text-success">Verified Transporter</span>
                    <span class="badge bg-light text-primary ms-2">5 Vehicles</span>
                </p>
            </div>
            <div class="col-md-4 text-end">
                <a href="?page=add_vehicle" class="btn btn-light btn-lg">
                    <i class="fas fa-plus-circle me-2"></i> Add New Vehicle
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Total Earnings</h6>
                            <h3 class="fw-bold mb-0">₹2,85,420</h3>
                        </div>
                        <div class="bg-primary rounded-circle p-3">
                            <i class="fas fa-rupee-sign fa-2x text-white"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">
                        <span class="text-success"><i class="fas fa-arrow-up"></i> 18%</span> this month
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Active Bookings</h6>
                            <h3 class="fw-bold mb-0">8</h3>
                        </div>
                        <div class="bg-success rounded-circle p-3">
                            <i class="fas fa-shipping-fast fa-2x text-white"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">
                        <span class="text-warning"><i class="fas fa-clock"></i> 3 in transit</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Available Vehicles</h6>
                            <h3 class="fw-bold mb-0">5</h3>
                        </div>
                        <div class="bg-warning rounded-circle p-3">
                            <i class="fas fa-truck fa-2x text-white"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">
                        <span class="text-success">2 available today</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Rating</h6>
                            <h3 class="fw-bold mb-0">4.7 <small class="fs-6">/5</small></h3>
                        </div>
                        <div class="bg-info rounded-circle p-3">
                            <i class="fas fa-star fa-2x text-white"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">
                        142 reviews <i class="fas fa-thumbs-up text-success"></i>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Tabs -->
    <ul class="nav nav-tabs mb-4" id="transporterTabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#vehicles">My Vehicles</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#bookings">Bookings</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#earnings">Earnings</button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#profile">Profile</button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- My Vehicles Tab -->
        <div class="tab-pane fade show active" id="vehicles">
            <div class="row">
                <!-- Vehicle Card 1 -->
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card vehicle-card">
                        <div class="card-header bg-primary text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">MH 12 AB 1234</h6>
                                <span class="badge bg-success">Available</span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="vehicle-image mb-3">
                                <img src="https://via.placeholder.com/300x150/3498db/ffffff?text=Tata+407" 
                                     class="img-fluid rounded" alt="Vehicle">
                            </div>
                            <h5 class="card-title">Tata 407</h5>
                            <p class="card-text">
                                <i class="fas fa-weight text-primary me-2"></i> 4 Tons Capacity<br>
                                <i class="fas fa-ruler text-primary me-2"></i> 14 Feet Length<br>
                                <i class="fas fa-tag text-primary me-2"></i> Closed Body
                            </p>
                            <div class="d-flex justify-content-between">
                                <span class="h5 text-primary">₹85/km</span>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary">Edit</button>
                                    <button class="btn btn-sm btn-outline-success">Availability</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add more vehicle cards -->
            </div>
            
            <div class="text-center mt-4">
                <a href="?page=add_vehicle" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Add Another Vehicle
                </a>
            </div>
        </div>

        <!-- Bookings Tab -->
        <div class="tab-pane fade" id="bookings">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Customer</th>
                                    <th>Route</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>#CC20240122001</td>
                                    <td>Rajesh Traders</td>
                                    <td>Mumbai → Pune</td>
                                    <td>₹8,500</td>
                                    <td><span class="badge bg-warning">In Transit</span></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary">Track</button>
                                        <button class="btn btn-sm btn-outline-success">Update</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings Tab -->
        <div class="tab-pane fade" id="earnings">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Earnings Overview</h5>
                            <!-- Chart would go here -->
                            <div class="text-center py-5">
                                <i class="fas fa-chart-line fa-4x text-muted"></i>
                                <p class="mt-3">Earnings chart will appear here</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Recent Payments</h5>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Payment #001</span>
                                    <span class="text-success">₹15,800</span>
                                </li>
                                <!-- More payments -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Tab -->
        <div class="tab-pane fade" id="profile">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Transporter Profile</h5>
                    <!-- Profile info -->
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.vehicle-card {
    transition: transform 0.3s;
}

.vehicle-card:hover {
    transform: translateY(-5px);
}

.vehicle-image {
    height: 150px;
    overflow: hidden;
    border-radius: 8px;
}

.vehicle-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.border-start {
    border-left-width: 4px !important;
}
</style>