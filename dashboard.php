<?php
// Check if user is logged in (already handled by index.php)
$user = currentUser();

// Get transporter vehicles if user is transporter
$vehicles = [];
if (isTransporter()) {
    $vehicles = getTransporterVehicles();
}
?>

<!-- Dashboard Hero -->
<div class="dashboard-hero" style="
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    padding: 60px 0 40px;
">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-3">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </h1>
                <p class="lead mb-0">
                    Welcome back, <strong><?php echo htmlspecialchars(getUserName()); ?></strong>!
                    <?php if ($user && isset($user['type'])): ?>
                        <span class="badge bg-light text-dark ms-2"><?php echo ucfirst($user['type']); ?></span>
                        <?php if (isTransporter() && isTransporterVerified()): ?>
                            <span class="badge bg-success ms-2"><i class="fas fa-check-circle"></i> Verified</span>
                        <?php endif; ?>
                    <?php endif; ?>
                </p>
                <p class="mb-0">Last login: Today at <?php echo date('h:i A'); ?></p>
            </div>
            <div class="col-md-4 text-end">
                <div class="alert alert-light mb-0" style="max-width: 300px; display: inline-block;">
                    <i class="fas fa-calendar-day text-primary"></i>
                    <?php echo date('l, F j, Y'); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Dashboard Content -->
<div class="container py-4">
    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-primary border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <?php if (isShipper()): ?>
                                <h6 class="text-muted mb-2">Total Shipments</h6>
                                <h3 class="fw-bold mb-0">42</h3>
                            <?php elseif (isTransporter()): ?>
                                <h6 class="text-muted mb-2">My Vehicles</h6>
                                <h3 class="fw-bold mb-0"><?php echo count($vehicles); ?></h3>
                            <?php else: ?>
                                <h6 class="text-muted mb-2">Activities</h6>
                                <h3 class="fw-bold mb-0">0</h3>
                            <?php endif; ?>
                        </div>
                        <div class="bg-primary rounded-circle p-3">
                            <?php if (isShipper()): ?>
                                <i class="fas fa-box fa-2x text-white"></i>
                            <?php elseif (isTransporter()): ?>
                                <i class="fas fa-truck fa-2x text-white"></i>
                            <?php else: ?>
                                <i class="fas fa-chart-line fa-2x text-white"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">
                        <?php if (isShipper()): ?>
                            <span class="text-success"><i class="fas fa-arrow-up"></i> 12%</span> from last month
                        <?php elseif (isTransporter()): ?>
                            <?php
                            $available_vehicles = array_filter($vehicles, function($v) {
                                return $v['status'] === 'available';
                            });
                            ?>
                            <span class="text-success"><?php echo count($available_vehicles); ?> available</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-success border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <?php if (isShipper()): ?>
                                <h6 class="text-muted mb-2">Active Bookings</h6>
                                <h3 class="fw-bold mb-0">8</h3>
                            <?php elseif (isTransporter()): ?>
                                <h6 class="text-muted mb-2">Active Bookings</h6>
                                <h3 class="fw-bold mb-0">5</h3>
                            <?php else: ?>
                                <h6 class="text-muted mb-2">Pending Actions</h6>
                                <h3 class="fw-bold mb-0">0</h3>
                            <?php endif; ?>
                        </div>
                        <div class="bg-success rounded-circle p-3">
                            <?php if (isTransporter()): ?>
                                <i class="fas fa-calendar-check fa-2x text-white"></i>
                            <?php else: ?>
                                <i class="fas fa-shipping-fast fa-2x text-white"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">
                        <?php if (isShipper()): ?>
                            <span class="text-danger"><i class="fas fa-clock"></i> 3 pending</span>
                        <?php elseif (isTransporter()): ?>
                            <span class="text-warning"><i class="fas fa-clock"></i> 2 in transit</span>
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-warning border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <?php if (isShipper()): ?>
                                <h6 class="text-muted mb-2">Total Spent</h6>
                                <h3 class="fw-bold mb-0">₹1,85,420</h3>
                            <?php elseif (isTransporter()): ?>
                                <h6 class="text-muted mb-2">Total Earnings</h6>
                                <h3 class="fw-bold mb-0">₹2,85,420</h3>
                            <?php else: ?>
                                <h6 class="text-muted mb-2">Balance</h6>
                                <h3 class="fw-bold mb-0">₹0</h3>
                            <?php endif; ?>
                        </div>
                        <div class="bg-warning rounded-circle p-3">
                            <i class="fas fa-rupee-sign fa-2x text-white"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">
                        <?php if (isShipper()): ?>
                            <span class="text-success"><i class="fas fa-arrow-up"></i> ₹24,500</span> this month
                        <?php elseif (isTransporter()): ?>
                            <span class="text-success"><i class="fas fa-arrow-up"></i> 18%</span> this month
                        <?php endif; ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-start border-info border-4 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">Rating</h6>
                            <h3 class="fw-bold mb-0">4.8 <small class="fs-6">/5</small></h3>
                        </div>
                        <div class="bg-info rounded-circle p-3">
                            <i class="fas fa-star fa-2x text-white"></i>
                        </div>
                    </div>
                    <p class="text-muted mb-0 mt-2">
                        128 reviews <i class="fas fa-thumbs-up text-success"></i>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="row">
        <!-- Left Column -->
        <div class="col-lg-8 mb-4">
            <!-- Quick Actions -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-bolt text-warning me-2"></i> Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php if (isShipper()): ?>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="?page=book" class="btn btn-outline-primary w-100 py-3">
                                    <i class="fas fa-plus fa-2x mb-2"></i><br>
                                    New Shipment
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="?page=lorries" class="btn btn-outline-success w-100 py-3">
                                    <i class="fas fa-search fa-2x mb-2"></i><br>
                                    Find Transport
                                </a>
                            </div>
                        <?php elseif (isTransporter()): ?>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="?page=add_vehicle" class="btn btn-outline-primary w-100 py-3">
                                    <i class="fas fa-plus-circle fa-2x mb-2"></i><br>
                                    Add Vehicle
                                </a>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <a href="?page=transporter_dashboard#vehicles" class="btn btn-outline-success w-100 py-3">
                                    <i class="fas fa-truck fa-2x mb-2"></i><br>
                                    My Vehicles
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="col-md-3 col-6 mb-3">
                            <a href="?page=profile" class="btn btn-outline-info w-100 py-3">
                                <i class="fas fa-user-edit fa-2x mb-2"></i><br>
                                Edit Profile
                            </a>
                        </div>
                        <div class="col-md-3 col-6 mb-3">
                            <a href="?page=mybookings" class="btn btn-outline-warning w-100 py-3">
                                <i class="fas fa-file-invoice-dollar fa-2x mb-2"></i><br>
                                My Bookings
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-history text-primary me-2"></i> 
                        <?php echo isTransporter() ? 'My Vehicles' : 'Recent Shipments'; ?>
                    </h5>
                </div>
                <div class="card-body p-0">
                    <?php if (isTransporter() && !empty($vehicles)): ?>
                        <!-- Transporter: Show Vehicles -->
                        <div class="row p-3">
                            <?php foreach ($vehicles as $vehicle): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card vehicle-card h-100">
                                        <div class="card-body">
                                            <div class="vehicle-image mb-3" style="position: relative;">
                                                <img src="<?php echo getVehiclePhotoUrl($vehicle['photos']['front'] ?? ''); ?>" 
                                                     class="img-fluid rounded" 
                                                     alt="<?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?>"
                                                     style="height: 150px; width: 100%; object-fit: cover;">
                                                <div class="image-count-badge">
                                                    <i class="fas fa-camera"></i> <?php echo count($vehicle['photos']); ?>
                                                </div>
                                            </div>
                                            <h6 class="card-title"><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h6>
                                            <p class="card-text small mb-2">
                                                <strong><?php echo $vehicle['registration_no']; ?></strong><br>
                                                <i class="fas fa-weight text-primary me-1"></i> <?php echo $vehicle['capacity']; ?> Tons<br>
                                                <i class="fas fa-ruler text-primary me-1"></i> <?php echo $vehicle['length']; ?> Feet<br>
                                                <i class="fas fa-rupee-sign text-primary me-1"></i> ₹<?php echo $vehicle['rate_per_km']; ?>/km
                                            </p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <?php echo getVehicleStatusBadge($vehicle['status']); ?>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="?page=edit_vehicle&id=<?php echo $vehicle['id']; ?>" 
                                                       class="btn btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button class="btn btn-outline-success" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#availabilityModal<?php echo $vehicle['id']; ?>">
                                                        <i class="fas fa-toggle-on"></i>
                                                    </button>
                                                    <button class="btn btn-outline-danger" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#deleteModal<?php echo $vehicle['id']; ?>">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Availability Update Modal for each vehicle -->
                                <div class="modal fade" id="availabilityModal<?php echo $vehicle['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-primary text-white">
                                                <h5 class="modal-title">Update Vehicle Status</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?> (<?php echo $vehicle['registration_no']; ?>)</p>
                                                <div class="mb-3">
                                                    <label class="form-label">Availability Status</label>
                                                    <select class="form-select status-select" data-vehicle-id="<?php echo $vehicle['id']; ?>">
                                                        <option value="available" <?php echo $vehicle['status'] == 'available' ? 'selected' : ''; ?>>✅ Available</option>
                                                        <option value="unavailable" <?php echo $vehicle['status'] == 'unavailable' ? 'selected' : ''; ?>>⛔ Unavailable</option>
                                                        <option value="on_trip" <?php echo $vehicle['status'] == 'on_trip' ? 'selected' : ''; ?>>🚚 On Trip</option>
                                                        <option value="maintenance" <?php echo $vehicle['status'] == 'maintenance' ? 'selected' : ''; ?>>🔧 Under Maintenance</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Status Notes (Optional)</label>
                                                    <textarea class="form-control status-notes" data-vehicle-id="<?php echo $vehicle['id']; ?>" rows="2" 
                                                              placeholder="e.g., Available from Monday, Under repair until Friday..."><?php echo htmlspecialchars($vehicle['availability_notes'] ?? ''); ?></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="button" class="btn btn-primary update-status-btn" data-vehicle-id="<?php echo $vehicle['id']; ?>">
                                                    <i class="fas fa-save me-2"></i> Update Status
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Delete Confirmation Modal for each vehicle -->
                                <div class="modal fade" id="deleteModal<?php echo $vehicle['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i> Confirm Deletion</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p class="lead">Are you sure you want to delete this vehicle?</p>
                                                <p><strong>Vehicle:</strong> <?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?> (<?php echo $vehicle['registration_no']; ?>)</p>
                                                <div class="alert alert-warning">
                                                    <i class="fas fa-exclamation-circle me-2"></i>
                                                    <strong>Warning:</strong> This action cannot be undone.
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="button" class="btn btn-danger delete-vehicle-btn" data-vehicle-id="<?php echo $vehicle['id']; ?>">
                                                    <i class="fas fa-trash me-2"></i> Delete Vehicle
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <?php if (empty($vehicles)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-truck fa-4x text-muted mb-3"></i>
                                <h5>No Vehicles Added</h5>
                                <p class="text-muted">Add your first vehicle to start receiving bookings</p>
                                <a href="?page=add_vehicle" class="btn btn-primary">
                                    <i class="fas fa-plus-circle me-2"></i> Add Your First Vehicle
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <!-- Shipper/Guest: Show Shipments Table -->
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Route</th>
                                        <th>Status</th>
                                        <th>Amount</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#CC2024-001</td>
                                        <td>Mumbai → Delhi</td>
                                        <td><span class="badge bg-success">Delivered</span></td>
                                        <td>₹15,800</td>
                                        <td>Jan 20, 2024</td>
                                    </tr>
                                    <tr>
                                        <td>#CC2024-002</td>
                                        <td>Bangalore → Chennai</td>
                                        <td><span class="badge bg-warning">In Transit</span></td>
                                        <td>₹12,500</td>
                                        <td>Jan 22, 2024</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-lg-4 mb-4">
            <!-- Profile Summary -->
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <img src="<?php echo getUserAvatar(100); ?>" 
                         class="rounded-circle mb-3" 
                         alt="Profile">
                    <h5><?php echo htmlspecialchars(getUserName()); ?></h5>
                    <p class="text-muted">
                        <?php echo htmlspecialchars($user['type'] ?? 'Member'); ?> Account
                        <?php if (isTransporter()): ?>
                            <br><small><?php echo count($vehicles); ?> vehicles listed</small>
                        <?php endif; ?>
                    </p>
                    <div class="d-grid gap-2">
                        <a href="?page=profile" class="btn btn-outline-primary">
                            <i class="fas fa-user-cog me-2"></i> Profile Settings
                        </a>
                        <?php if (isTransporter()): ?>
                            <a href="?page=transporter_dashboard" class="btn btn-outline-success">
                                <i class="fas fa-tachometer-alt me-2"></i> Transporter Panel
                            </a>
                        <?php else: ?>
                            <a href="#" class="btn btn-outline-secondary">
                                <i class="fas fa-cog me-2"></i> Account Settings
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-bell text-warning me-2"></i> Notifications</h5>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    <div class="list-group list-group-flush">
                        <?php if (isTransporter()): ?>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <small class="text-success"><i class="fas fa-check-circle"></i> Payment Received</small>
                                    <small>2 hours ago</small>
                                </div>
                                <p class="mb-1 small">₹15,800 received for booking #CC2024-001</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <small class="text-primary"><i class="fas fa-truck"></i> New Booking</small>
                                    <small>5 hours ago</small>
                                </div>
                                <p class="mb-1 small">New booking request for Mumbai → Pune</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <small class="text-info"><i class="fas fa-star"></i> New Review</small>
                                    <small>1 day ago</small>
                                </div>
                                <p class="mb-1 small">Customer rated your service 5 stars</p>
                            </a>
                        <?php else: ?>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <small class="text-success"><i class="fas fa-check-circle"></i> Payment Received</small>
                                    <small>2 hours ago</small>
                                </div>
                                <p class="mb-1 small">₹15,800 received for shipment #CC2024-001</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <small class="text-primary"><i class="fas fa-truck"></i> Shipment Update</small>
                                    <small>5 hours ago</small>
                                </div>
                                <p class="mb-1 small">Your shipment has reached Nagpur</p>
                            </a>
                            <a href="#" class="list-group-item list-group-item-action">
                                <div class="d-flex w-100 justify-content-between">
                                    <small class="text-info"><i class="fas fa-user-plus"></i> New Transporter</small>
                                    <small>1 day ago</small>
                                </div>
                                <p class="mb-1 small">2 new transporters available on Mumbai-Delhi route</p>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Quick Stats for Transporters -->
            <?php if (isTransporter() && !empty($vehicles)): ?>
                <div class="card shadow-sm mt-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-chart-pie text-primary me-2"></i> Vehicle Stats</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $status_counts = [
                            'available' => 0,
                            'unavailable' => 0,
                            'on_trip' => 0,
                            'maintenance' => 0
                        ];
                        
                        foreach ($vehicles as $vehicle) {
                            if (isset($status_counts[$vehicle['status']])) {
                                $status_counts[$vehicle['status']]++;
                            }
                        }
                        ?>
                        <div class="mb-2">
                            <small class="text-muted">Available</small>
                            <div class="d-flex justify-content-between">
                                <span><?php echo $status_counts['available']; ?> vehicles</span>
                                <span class="text-success"><?php echo round(($status_counts['available'] / count($vehicles)) * 100); ?>%</span>
                            </div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">On Trip</small>
                            <div class="d-flex justify-content-between">
                                <span><?php echo $status_counts['on_trip']; ?> vehicles</span>
                                <span class="text-warning"><?php echo round(($status_counts['on_trip'] / count($vehicles)) * 100); ?>%</span>
                            </div>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Unavailable</small>
                            <div class="d-flex justify-content-between">
                                <span><?php echo $status_counts['unavailable']; ?> vehicles</span>
                                <span class="text-danger"><?php echo round(($status_counts['unavailable'] / count($vehicles)) * 100); ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.dashboard-hero {
    border-bottom: 5px solid #3498db;
}

.card {
    border-radius: 10px;
    transition: transform 0.2s;
}

.card:hover {
    transform: translateY(-2px);
}

.border-start {
    border-left-width: 4px !important;
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.list-group-item {
    border-left: none;
    border-right: none;
}

.list-group-item:first-child {
    border-top: none;
}

.list-group-item:last-child {
    border-bottom: none;
}

.vehicle-card {
    border: 1px solid #dee2e6;
}

.vehicle-card .card-body {
    padding: 15px;
}

.vehicle-image {
    position: relative;
}

.image-count-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: rgba(0,0,0,0.7);
    color: white;
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
}

.btn-group-sm .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}
</style>

<script>
// Update vehicle status
document.addEventListener('DOMContentLoaded', function() {
    // Status update buttons
    document.querySelectorAll('.update-status-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const vehicleId = this.getAttribute('data-vehicle-id');
            const statusSelect = document.querySelector(`.status-select[data-vehicle-id="${vehicleId}"]`);
            const notesTextarea = document.querySelector(`.status-notes[data-vehicle-id="${vehicleId}"]`);
            
            const status = statusSelect.value;
            const notes = notesTextarea.value;
            
            // Show loading
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Updating...';
            this.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                alert('Vehicle status updated successfully!');
                
                // Close modal
                const modal = document.getElementById(`availabilityModal${vehicleId}`);
                const bsModal = bootstrap.Modal.getInstance(modal);
                bsModal.hide();
                
                // Reset button
                this.innerHTML = originalText;
                this.disabled = false;
                
                // In real app, update UI without refresh
                // For now, reload
                location.reload();
            }, 1000);
        });
    });
    
    // Delete vehicle buttons
    document.querySelectorAll('.delete-vehicle-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const vehicleId = this.getAttribute('data-vehicle-id');
            
            if (!confirm('Are you sure you want to delete this vehicle? This action cannot be undone.')) {
                return;
            }
            
            // Show loading
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Deleting...';
            this.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                alert('Vehicle deleted successfully!');
                
                // Close modal
                const modal = document.getElementById(`deleteModal${vehicleId}`);
                const bsModal = bootstrap.Modal.getInstance(modal);
                bsModal.hide();
                
                // In real app, remove from UI without refresh
                // For now, reload
                location.reload();
            }, 1000);
        });
    });
    
    // Quick status update from modal
    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const vehicleId = this.getAttribute('data-vehicle-id');
            // Could update UI immediately if needed
        });
    });
});
</script>