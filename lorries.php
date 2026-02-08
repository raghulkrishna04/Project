<div class="hero-section" style="
    background: linear-gradient(135deg, #f39c12, #e74c3c);
    color: white;
    padding: 60px 0;
    text-align: center;
">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">
            <i class="fas fa-truck-moving"></i> Available Lorries
        </h1>
        <p class="lead">Browse and book from our verified fleet of transporters</p>
    </div>
</div>

<div class="container py-5">
    <!-- Search & Filters -->
    <div class="card shadow-sm mb-5">
        <div class="card-body p-4">
            <h5 class="text-primary mb-4">
                <i class="fas fa-filter me-2"></i> Find Your Perfect Transport
            </h5>
            <form id="searchForm">
                <div class="row g-3">
                    <!-- Vehicle Type -->
                    <div class="col-md-3">
                        <label class="form-label">Vehicle Type</label>
                        <select class="form-select" name="vehicle_type" id="vehicleType">
                            <option value="">All Types</option>
                            <option value="pickup">Pickup Van</option>
                            <option value="lcv">Light Commercial Vehicle (LCV)</option>
                            <option value="tipper">Tipper/Truck</option>
                            <option value="container">Container Carrier</option>
                            <option value="trailer">Trailer</option>
                            <option value="tanker">Tanker</option>
                            <option value="reefer">Reefer (Refrigerated)</option>
                            <option value="bulker">Bulk Carrier</option>
                        </select>
                    </div
                    <!-- Add this after the search form in lorries.php -->

<!-- Available Lorries Grid -->
<div class="row">
    <div class="col-12 mb-4">
        <h4 class="text-primary">
            <i class="fas fa-truck me-2"></i> Available Vehicles
            <small class="text-muted fs-6">(24 found)</small>
        </h4>
    </div>
    
    <!-- Lorry Card 1 -->
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card lorry-card h-100">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Tata 407</h5>
                    <span class="badge bg-success">Available Now</span>
                </div>
            </div>
            <div class="card-body">
                <div class="lorry-image mb-3 text-center">
                    <img src="https://via.placeholder.com/300x150/3498db/ffffff?text=Tata+407" 
                         alt="Tata 407" 
                         class="img-fluid rounded">
                </div>
                
                <div class="lorry-specs mb-3">
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted d-block">Type</small>
                            <strong>LCV</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Capacity</small>
                            <strong>4 Tons</strong>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-6">
                            <small class="text-muted d-block">Length</small>
                            <strong>14 Feet</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Body Type</small>
                            <strong>Closed</strong>
                        </div>
                    </div>
                </div>
                
                <div class="lorry-owner mb-3">
                    <div class="d-flex align-items-center">
                        <img src="https://ui-avatars.com/api/?name=Rajesh+Transport&background=2ecc71&color=fff&size=40" 
                             class="rounded-circle me-3" 
                             alt="Owner">
                        <div>
                            <strong>Rajesh Transport</strong>
                            <div class="small text-muted">
                                <i class="fas fa-star text-warning"></i> 4.8 (128 reviews)
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="lorry-price text-center mb-3">
                    <h4 class="text-primary mb-0">₹8,500</h4>
                    <small class="text-muted">per 100 km</small>
                </div>
                
                <div class="d-grid gap-2">
                    <a href="?page=book" class="btn btn-primary">
                        <i class="fas fa-calendar-check me-2"></i> Book Now
                    </a>
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewDetailsModal">
                        <i class="fas fa-eye me-2"></i> View Details
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Add more lorry cards similarly... -->
</div>

<!-- View Details Modal -->
<div class="modal fade" id="viewDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tata 407 - Full Specifications</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Modal content with full details -->
            </div>
        </div>
    </div>
</div>

<style>
.lorry-card {
    transition: transform 0.3s, box-shadow 0.3s;
    border: none;
    border-radius: 10px;
    overflow: hidden;
}

.lorry-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.lorry-specs {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
}

.lorry-price {
    background: linear-gradient(135deg, #3498db15, #2ecc7115);
    padding: 15px;
    border-radius: 8px;
    border: 1px dashed #3498db;
}
</style>