<?php
// If already logged in as transporter, redirect to dashboard
if (isLoggedIn() && getUserType() === 'transporter') {
    redirect('transporter_dashboard', 'Welcome back!');
}
?>

<div class="hero-section" style="
    background: linear-gradient(135deg, #3498db, #8e44ad);
    color: white;
    padding: 60px 0;
    text-align: center;
">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">
            <i class="fas fa-truck-loading"></i> List Your Lorry
        </h1>
        <p class="lead">Join India's largest transporter network and grow your business</p>
    </div>
</div>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Registration Steps -->
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <div class="progress-steps">
                        <div class="step active">
                            <div class="step-circle">1</div>
                            <div class="step-label">Owner Details</div>
                        </div>
                        <div class="step">
                            <div class="step-circle">2</div>
                            <div class="step-label">Vehicle Details</div>
                        </div>
                        <div class="step">
                            <div class="step-circle">3</div>
                            <div class="step-label">Documents</div>
                        </div>
                        <div class="step">
                            <div class="step-circle">4</div>
                            <div class="step-label">Verification</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-tie me-2"></i> Transporter Registration</h4>
                </div>
                <div class="card-body p-4">
                    <form id="transporterForm" method="POST" enctype="multipart/form-data">
                        <!-- Owner Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-user me-2"></i> Owner Information
                                </h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="owner_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number *</label>
                                <input type="tel" class="form-control" name="mobile" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" name="email" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Aadhaar Number *</label>
                                <input type="text" class="form-control" name="aadhaar" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Address *</label>
                                <textarea class="form-control" name="address" rows="2" required></textarea>
                            </div>
                        </div>

                        <!-- Business Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-building me-2"></i> Business Information
                                </h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Business Name *</label>
                                <input type="text" class="form-control" name="business_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">GST Number (if applicable)</label>
                                <input type="text" class="form-control" name="gst_number">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">PAN Number *</label>
                                <input type="text" class="form-control" name="pan_number" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Years in Business</label>
                                <input type="number" class="form-control" name="experience_years" min="0">
                            </div>
                        </div>

                        <!-- Vehicle Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-truck me-2"></i> Vehicle Information
                                </h5>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Vehicle Type *</label>
                                <select class="form-select" name="vehicle_type" required>
                                    <option value="">Select Type</option>
                                    <option value="pickup">Pickup Van</option>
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
                                <label class="form-label">Vehicle Brand *</label>
                                <input type="text" class="form-control" name="vehicle_brand" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Vehicle Model *</label>
                                <input type="text" class="form-control" name="vehicle_model" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Registration Number *</label>
                                <input type="text" class="form-control" name="registration_no" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Year of Manufacture *</label>
                                <input type="number" class="form-control" name="manufacture_year" 
                                       min="1990" max="<?php echo date('Y'); ?>" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Capacity (Tons) *</label>
                                <input type="number" class="form-control" name="capacity" step="0.1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Length (Feet) *</label>
                                <input type="number" class="form-control" name="vehicle_length" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Body Type *</label>
                                <select class="form-select" name="body_type" required>
                                    <option value="open">Open Body</option>
                                    <option value="closed">Closed Body</option>
                                    <option value="container">Container</option>
                                    <option value="flatbed">Flatbed</option>
                                    <option value="tipper">Tipper</option>
                                    <option value="tanker">Tanker</option>
                                    <option value="reefer">Reefer</option>
                                </select>
                            </div>
                        </div>

                        <!-- Documents Upload -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-file-upload me-2"></i> Required Documents
                                </h5>
                                <p class="text-muted small">Upload clear photos of the following documents</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">RC Book *</label>
                                <input type="file" class="form-control" name="rc_book" accept="image/*,.pdf" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Insurance *</label>
                                <input type="file" class="form-control" name="insurance" accept="image/*,.pdf" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Fitness Certificate *</label>
                                <input type="file" class="form-control" name="fitness_certificate" accept="image/*,.pdf" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pollution Certificate *</label>
                                <input type="file" class="form-control" name="pollution_certificate" accept="image/*,.pdf" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Photo (Front) *</label>
                                <input type="file" class="form-control" name="vehicle_photo" accept="image/*" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Vehicle Photo (Side)</label>
                                <input type="file" class="form-control" name="vehicle_photo_side" accept="image/*">
                            </div>
                        </div>

                        <!-- Bank Details -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-university me-2"></i> Bank Details (For Payments)
                                </h5>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Account Holder Name *</label>
                                <input type="text" class="form-control" name="account_holder" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Account Number *</label>
                                <input type="text" class="form-control" name="account_number" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Bank Name *</label>
                                <input type="text" class="form-control" name="bank_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">IFSC Code *</label>
                                <input type="text" class="form-control" name="ifsc_code" required>
                            </div>
                        </div>

                        <!-- Service Areas -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-map-marked-alt me-2"></i> Service Areas
                                </h5>
                                <p class="text-muted small">Select cities/states where you operate</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">From States/Cities *</label>
                                <textarea class="form-control" name="service_from" 
                                          placeholder="e.g., Maharashtra, Mumbai, Pune, Nagpur" required></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">To States/Cities *</label>
                                <textarea class="form-control" name="service_to" 
                                          placeholder="e.g., All India, Gujarat, Delhi, Bangalore" required></textarea>
                            </div>
                        </div>

                        <!-- Pricing -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-rupee-sign me-2"></i> Pricing Information
                                </h5>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Rate per KM (₹) *</label>
                                <input type="number" class="form-control" name="rate_per_km" step="0.5" required>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Minimum Charge (₹)</label>
                                <input type="number" class="form-control" name="minimum_charge" value="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Toll & Fuel Charges</label>
                                <select class="form-select" name="toll_fuel">
                                    <option value="inclusive">Inclusive in rate</option>
                                    <option value="extra">Extra (as actual)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Terms & Submit -->
                        <div class="row">
                            <div class="col-12">
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="transporter_terms" required>
                                    <label class="form-check-label" for="transporter_terms">
                                        I declare that all information provided is true and accurate.
                                        I agree to the <a href="#" target="_blank">Transporter Agreement</a>.
                                    </label>
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-check-circle me-2"></i> Submit for Verification
                                    </button>
                                </div>
                                
                                <div class="text-center mt-3">
                                    <p class="text-muted">
                                        Already have an account? 
                                        <a href="?page=transporter_login" class="text-decoration-none">Login here</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Benefits -->
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h6 class="text-primary mb-3">
                        <i class="fas fa-star me-2"></i> Benefits of Joining
                    </h6>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="benefit-icon mb-2">
                                    <i class="fas fa-calendar-check fa-2x text-primary"></i>
                                </div>
                                <h6>Regular Bookings</h6>
                                <p class="small text-muted">Get daily booking requests</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="benefit-icon mb-2">
                                    <i class="fas fa-shield-alt fa-2x text-primary"></i>
                                </div>
                                <h6>Verified Badge</h6>
                                <p class="small text-muted">Build trust with shippers</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="benefit-icon mb-2">
                                    <i class="fas fa-rupee-sign fa-2x text-primary"></i>
                                </div>
                                <h6>Timely Payments</h6>
                                <p class="small text-muted">Secure & on-time payments</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.benefit-icon {
    width: 60px;
    height: 60px;
    margin: 0 auto;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(52, 152, 219, 0.1);
    border-radius: 50%;
}

.form-control[type="file"] {
    padding: 8px;
}

.form-control[type="file"]::file-selector-button {
    background: #3498db;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    margin-right: 10px;
    cursor: pointer;
}
</style>

<script>
document.getElementById('transporterForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Validate Aadhaar number (12 digits)
    const aadhaar = document.querySelector('input[name="aadhaar"]').value;
    if (!/^\d{12}$/.test(aadhaar)) {
        alert('Please enter a valid 12-digit Aadhaar number');
        return;
    }
    
    // Validate PAN number
    const pan = document.querySelector('input[name="pan_number"]').value;
    if (!/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(pan)) {
        alert('Please enter a valid PAN number (Format: ABCDE1234F)');
        return;
    }
    
    // Validate vehicle registration number
    const regNo = document.querySelector('input[name="registration_no"]').value;
    if (regNo.length < 10) {
        alert('Please enter a valid vehicle registration number');
        return;
    }
    
    // Show loading
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
    submitBtn.disabled = true;
    
    // Simulate submission
    setTimeout(() => {
        alert('Registration submitted successfully! Our team will contact you within 24 hours for verification.');
        window.location.href = '?page=home';
    }, 2000);
});
</script>