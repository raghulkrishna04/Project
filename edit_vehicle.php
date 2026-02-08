<?php
// Only transporters can access
if (!isLoggedIn() || getUserType() !== 'transporter') {
    redirect('login', 'Please login as transporter to edit vehicles.');
}

// Get vehicle ID from URL
$vehicle_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($vehicle_id <= 0) {
    redirect('transporter_dashboard', 'Invalid vehicle ID.');
}
?>

<div class="hero-section" style="
    background: linear-gradient(135deg, #9b59b6, #8e44ad);
    color: white;
    padding: 60px 0;
    text-align: center;
">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">
            <i class="fas fa-edit"></i> Update Vehicle Details
        </h1>
        <p class="lead">Edit your vehicle information and photos</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Current Vehicle Image -->
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <h5 class="text-primary mb-3">Current Vehicle Photos</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="current-photo">
                                <img src="https://via.placeholder.com/400x250/3498db/ffffff?text=Front+View" 
                                     class="img-fluid rounded" 
                                     alt="Vehicle Front">
                                <div class="photo-label mt-2">Front View</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="current-photo">
                                <img src="https://via.placeholder.com/400x250/2ecc71/ffffff?text=Side+View" 
                                     class="img-fluid rounded" 
                                     alt="Vehicle Side">
                                <div class="photo-label mt-2">Side View</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Update Form -->
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-truck me-2"></i> Edit Vehicle #VH<?php echo $vehicle_id; ?></h4>
                </div>
                <div class="card-body p-4">
                    <form id="updateVehicleForm" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="vehicle_id" value="<?php echo $vehicle_id; ?>">
                        
                        <!-- Basic Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-info-circle me-2"></i> Basic Information
                                </h5>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Vehicle Type *</label>
                                <select class="form-select" name="vehicle_type" required>
                                    <option value="">Select Type</option>
                                    <option value="pickup" selected>Pickup Van</option>
                                    <option value="tempo">Tempo</option>
                                    <option value="lcv">LCV</option>
                                    <option value="tipper">Tipper</option>
                                    <option value="truck">Truck</option>
                                    <option value="container">Container Carrier</option>
                                    <option value="trailer">Trailer</option>
                                    <option value="tanker">Tanker</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Brand *</label>
                                <input type="text" class="form-control" name="brand" value="Tata" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Model *</label>
                                <input type="text" class="form-control" name="model" value="407" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Registration No *</label>
                                <input type="text" class="form-control" name="registration_no" value="MH 12 AB 1234" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Manufacture Year *</label>
                                <input type="number" class="form-control" name="manufacture_year" value="2020" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Vehicle Color</label>
                                <input type="text" class="form-control" name="color" value="White">
                            </div>
                        </div>

                        <!-- Capacity & Dimensions -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-ruler-combined me-2"></i> Capacity & Dimensions
                                </h5>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Capacity (Tons) *</label>
                                <input type="number" class="form-control" name="capacity" value="4" step="0.1" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Length (Feet) *</label>
                                <input type="number" class="form-control" name="length" value="14" required>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Width (Feet)</label>
                                <input type="number" class="form-control" name="width" value="7" step="0.1">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Height (Feet)</label>
                                <input type="number" class="form-control" name="height" value="7" step="0.1">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Body Type *</label>
                                <select class="form-select" name="body_type" required>
                                    <option value="open">Open Body</option>
                                    <option value="closed" selected>Closed Body</option>
                                    <option value="container">Container</option>
                                    <option value="flatbed">Flatbed</option>
                                    <option value="tipper">Tipper</option>
                                    <option value="tanker">Tanker</option>
                                    <option value="reefer">Reefer</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fuel Type</label>
                                <select class="form-select" name="fuel_type">
                                    <option value="diesel" selected>Diesel</option>
                                    <option value="petrol">Petrol</option>
                                    <option value="cng">CNG</option>
                                    <option value="electric">Electric</option>
                                </select>
                            </div>
                        </div>

                        <!-- Photos Upload -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-images me-2"></i> Update Vehicle Photos
                                </h5>
                                <p class="text-muted small">Upload new photos or keep existing ones</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Front View Photo</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="front_photo" accept="image/*">
                                    <button type="button" class="btn btn-outline-secondary" onclick="clearFileInput(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="form-text">Max size: 5MB. Formats: JPG, PNG</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Side View Photo</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="side_photo" accept="image/*">
                                    <button type="button" class="btn btn-outline-secondary" onclick="clearFileInput(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <div class="form-text">Max size: 5MB. Formats: JPG, PNG</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Back View Photo</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="back_photo" accept="image/*">
                                    <button type="button" class="btn btn-outline-secondary" onclick="clearFileInput(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Interior Photo</label>
                                <div class="input-group">
                                    <input type="file" class="form-control" name="interior_photo" accept="image/*">
                                    <button type="button" class="btn btn-outline-secondary" onclick="clearFileInput(this)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="keep_photos">
                                    <label class="form-check-label" for="keep_photos">
                                        Keep existing photos if no new ones uploaded
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing & Availability -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-rupee-sign me-2"></i> Pricing & Availability
                                </h5>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Rate per KM (₹) *</label>
                                <input type="number" class="form-control" name="rate_per_km" value="85" step="0.5" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Minimum Charge (₹)</label>
                                <input type="number" class="form-control" name="minimum_charge" value="1500">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Availability Status *</label>
                                <select class="form-select" name="availability" required>
                                    <option value="available" selected>Available</option>
                                    <option value="unavailable">Unavailable</option>
                                    <option value="on_trip">On Trip</option>
                                    <option value="maintenance">Under Maintenance</option>
                                </select>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Availability Notes</label>
                                <textarea class="form-control" name="availability_notes" rows="2" 
                                          placeholder="Any notes about availability..."></textarea>
                            </div>
                        </div>

                        <!-- Features -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-cogs me-2"></i> Vehicle Features
                                </h5>
                            </div>
                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="features[]" value="gps" checked>
                                            <label class="form-check-label">GPS Tracking</label>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="features[]" value="air_suspension">
                                            <label class="form-check-label">Air Suspension</label>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="features[]" value="hydraulic_lift">
                                            <label class="form-check-label">Hydraulic Lift</label>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="features[]" value="cooling_system">
                                            <label class="form-check-label">Cooling System</label>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="features[]" value="tarpaulin">
                                            <label class="form-check-label">Tarpaulin Cover</label>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="features[]" value="loading_ramp">
                                            <label class="form-check-label">Loading Ramp</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Additional Features</label>
                                <textarea class="form-control" name="additional_features" rows="4" 
                                          placeholder="List any other features or equipment..."></textarea>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <a href="?page=transporter_dashboard" class="btn btn-outline-secondary">
                                            <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                                        </a>
                                        <button type="button" class="btn btn-outline-danger ms-2" 
                                                data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <i class="fas fa-trash me-2"></i> Delete Vehicle
                                        </button>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-success btn-lg">
                                            <i class="fas fa-save me-2"></i> Update Vehicle
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i> Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="lead">Are you sure you want to delete this vehicle?</p>
                <p><strong>Vehicle:</strong> Tata 407 (MH 12 AB 1234)</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Warning:</strong> This action cannot be undone. All vehicle data and photos will be permanently deleted.
                </div>
                <div class="mb-3">
                    <label class="form-label">Please type "DELETE" to confirm:</label>
                    <input type="text" class="form-control" id="deleteConfirm" placeholder="Type DELETE here">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn" disabled>
                    <i class="fas fa-trash me-2"></i> Delete Permanently
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.current-photo {
    position: relative;
    border: 2px dashed #dee2e6;
    border-radius: 8px;
    padding: 10px;
    background: #f8f9fa;
}

.current-photo img {
    max-height: 200px;
    object-fit: cover;
}

.photo-label {
    font-size: 0.9rem;
    color: #6c757d;
    font-weight: 500;
}

.input-group .btn-outline-secondary {
    border-left: none;
}

.input-group .form-control:focus + .btn-outline-secondary {
    border-color: #86b7fe;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.form-check-input:checked {
    background-color: #3498db;
    border-color: #3498db;
}
</style>

<script>
// Clear file input
function clearFileInput(btn) {
    const input = btn.parentElement.querySelector('input[type="file"]');
    input.value = '';
}

// Delete confirmation
document.addEventListener('DOMContentLoaded', function() {
    const deleteConfirm = document.getElementById('deleteConfirm');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
    
    deleteConfirm.addEventListener('input', function() {
        confirmDeleteBtn.disabled = this.value.toUpperCase() !== 'DELETE';
    });
    
    confirmDeleteBtn.addEventListener('click', function() {
        // Show loading
        this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Deleting...';
        this.disabled = true;
        
        // Simulate delete request
        setTimeout(() => {
            alert('Vehicle deleted successfully!');
            window.location.href = '?page=transporter_dashboard';
        }, 1500);
    });
    
    // Form submission
    const updateForm = document.getElementById('updateVehicleForm');
    updateForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validate file sizes
        const fileInputs = this.querySelectorAll('input[type="file"]');
        let valid = true;
        
        fileInputs.forEach(input => {
            if (input.files.length > 0) {
                const file = input.files[0];
                const maxSize = 5 * 1024 * 1024; // 5MB
                
                if (file.size > maxSize) {
                    alert(`File "${file.name}" is too large. Maximum size is 5MB.`);
                    valid = false;
                }
                
                // Validate image type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!validTypes.includes(file.type)) {
                    alert(`File "${file.name}" must be JPG or PNG format.`);
                    valid = false;
                }
            }
        });
        
        if (!valid) return;
        
        // Show loading
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Updating...';
        submitBtn.disabled = true;
        
        // Simulate update
        setTimeout(() => {
            alert('Vehicle updated successfully!');
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            // In real app, submit form
            // this.submit();
        }, 2000);
    });
    
    // Image preview for new uploads
    const fileInputs = updateForm.querySelectorAll('input[type="file"]');
    fileInputs.forEach(input => {
        input.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Create preview if needed
                    console.log('File selected:', this.files[0].name);
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
});
</script>