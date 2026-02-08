<?php
// pages/book.php
$db = getDB();

// Get available lorries for selection
$stmt = $db->query("SELECT * FROM vehicles WHERE status = 'available' ORDER BY created_at DESC LIMIT 10");
$lorries = $stmt->fetchAll();
?>

<!-- Booking Hero Section -->
<section class="booking-hero py-5" style="
    background: linear-gradient(135deg, rgba(var(--primary-color-rgb), 0.9) 0%, rgba(var(--secondary-color-rgb), 0.9) 100%),
                url('https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
    background-size: cover;
    background-position: center;
    margin-top: -20px;
    margin-bottom: 40px;
    border-radius: 0 0 20px 20px;
">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h1 class="text-white display-4 fw-bold mb-4">
                    <i class="fas fa-truck-loading me-3"></i>Book a Lorry
                </h1>
                <p class="text-white-50 lead mb-0">Fast, reliable, and secure transportation for your goods</p>
                <div class="mt-4">
                    <span class="badge bg-white text-primary px-3 py-2 me-2">
                        <i class="fas fa-shield-alt me-1"></i> Secure
                    </span>
                    <span class="badge bg-white text-primary px-3 py-2 me-2">
                        <i class="fas fa-clock me-1"></i> 24/7 Support
                    </span>
                    <span class="badge bg-white text-primary px-3 py-2">
                        <i class="fas fa-rupee-sign me-1"></i> Best Price
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-lg overflow-hidden">
                <!-- Progress Steps -->
                <div class="booking-progress p-4" style="background: linear-gradient(to right, rgba(var(--primary-color-rgb), 0.1), transparent);">
                    <div class="steps">
                        <div class="step active">
                            <div class="step-circle">1</div>
                            <div class="step-label">Details</div>
                        </div>
                        <div class="step">
                            <div class="step-circle">2</div>
                            <div class="step-label">Vehicle</div>
                        </div>
                        <div class="step">
                            <div class="step-circle">3</div>
                            <div class="step-label">Confirm</div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-5">
                    <form id="bookingForm" action="?page=book_confirm" method="POST">
                        <!-- Step 1: Booking Details -->
                        <div class="step-content active" id="step1">
                            <h4 class="mb-4 text-primary">
                                <i class="fas fa-clipboard-list me-2"></i>Booking Details
                            </h4>
                            
                            <div class="row g-4">
                                <!-- Pickup Location -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>Pickup Location <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-primary text-white">
                                            <i class="fas fa-location-arrow"></i>
                                        </span>
                                        <input type="text" class="form-control" name="pickup_location" 
                                               placeholder="Enter pickup address" required
                                               id="pickupLocation">
                                        <button type="button" class="btn btn-outline-primary" onclick="getCurrentLocation('pickup')">
                                            <i class="fas fa-crosshairs"></i>
                                        </button>
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i> Enter complete address with landmark
                                        </small>
                                    </div>
                                </div>

                                <!-- Delivery Location -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-flag-checkered text-success me-2"></i>Delivery Location <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-success text-white">
                                            <i class="fas fa-map-pin"></i>
                                        </span>
                                        <input type="text" class="form-control" name="delivery_location" 
                                               placeholder="Enter delivery address" required
                                               id="deliveryLocation">
                                    </div>
                                    <div class="mt-2">
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i> Receiver's complete address
                                        </small>
                                    </div>
                                </div>

                                <!-- Load Type -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-box text-warning me-2"></i>Load Type <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-select" name="load_type" required>
                                        <option value="">Select load type</option>
                                        <option value="general">📦 General Goods</option>
                                        <option value="perishable">🥶 Perishable Items</option>
                                        <option value="fragile">🔮 Fragile Items</option>
                                        <option value="construction">🏗️ Construction Material</option>
                                        <option value="vehicle">🚗 Vehicles</option>
                                        <option value="hazardous">⚠️ Hazardous Material</option>
                                        <option value="agriculture">🌾 Agricultural Products</option>
                                    </select>
                                </div>

                                <!-- Weight -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-weight text-info me-2"></i>Weight (in tons) <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="weight" 
                                               step="0.1" min="0.1" max="100" required
                                               placeholder="e.g., 5.5">
                                        <span class="input-group-text">tons</span>
                                    </div>
                                    <div class="mt-2">
                                        <div class="range-slider">
                                            <input type="range" class="form-range" min="0.1" max="100" step="0.1" 
                                                   oninput="document.querySelector('input[name=\"weight\"]').value = this.value">
                                            <div class="range-labels d-flex justify-content-between mt-1">
                                                <small>0.1T</small>
                                                <small>50T</small>
                                                <small>100T</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Date -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-calendar-alt text-danger me-2"></i>Pickup Date <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-danger text-white">
                                            <i class="fas fa-calendar"></i>
                                        </span>
                                        <input type="date" class="form-control" name="date" 
                                               min="<?php echo date('Y-m-d'); ?>" required>
                                    </div>
                                </div>

                                <!-- Time -->
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-clock text-purple me-2"></i>Preferred Time
                                    </label>
                                    <select class="form-select" name="time">
                                        <option value="any">Any Time</option>
                                        <option value="morning">Morning (6 AM - 12 PM)</option>
                                        <option value="afternoon">Afternoon (12 PM - 4 PM)</option>
                                        <option value="evening">Evening (4 PM - 8 PM)</option>
                                        <option value="night">Night (8 PM - 6 AM)</option>
                                    </select>
                                </div>

                                <!-- Special Instructions -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">
                                        <i class="fas fa-sticky-note text-secondary me-2"></i>Special Instructions
                                    </label>
                                    <textarea class="form-control" name="instructions" rows="3" 
                                              placeholder="Any special requirements, handling instructions, or notes for the transporter"></textarea>
                                </div>

                                <!-- Quick Load Types -->
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Quick Select Load Type:</label>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="setLoadType('general')">
                                            <i class="fas fa-box me-1"></i> General Goods
                                        </button>
                                        <button type="button" class="btn btn-outline-success btn-sm" onclick="setLoadType('perishable')">
                                            <i class="fas fa-snowflake me-1"></i> Perishable
                                        </button>
                                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="setLoadType('fragile')">
                                            <i class="fas fa-exclamation-triangle me-1"></i> Fragile
                                        </button>
                                        <button type="button" class="btn btn-outline-info btn-sm" onclick="setLoadType('construction')">
                                            <i class="fas fa-hard-hat me-1"></i> Construction
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-top">
                                <div class="d-flex justify-content-between">
                                    <a href="?page=dashboard" class="btn btn-outline-secondary px-4">
                                        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                                    </a>
                                    <button type="button" class="btn btn-primary px-4" onclick="nextStep()">
                                        Next Step <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Vehicle Selection -->
                        <div class="step-content" id="step2">
                            <h4 class="mb-4 text-primary">
                                <i class="fas fa-truck me-2"></i>Select Vehicle
                            </h4>
                            
                            <?php if (!empty($lorries)): ?>
                                <div class="row g-4">
                                    <?php foreach ($lorries as $lorry): ?>
                                        <div class="col-md-6">
                                            <div class="vehicle-card card border h-100">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-start mb-3">
                                                        <div class="vehicle-icon bg-primary rounded-3 p-3 me-3">
                                                            <i class="fas fa-truck fa-2x text-white"></i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <h5 class="mb-1"><?php echo htmlspecialchars($lorry['vehicle_type']); ?></h5>
                                                            <p class="text-muted small mb-0">
                                                                <i class="fas fa-id-badge me-1"></i> 
                                                                <?php echo htmlspecialchars($lorry['vehicle_number']); ?>
                                                            </p>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio" 
                                                                   name="vehicle_id" value="<?php echo $lorry['id']; ?>"
                                                                   id="vehicle<?php echo $lorry['id']; ?>">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="vehicle-details">
                                                        <div class="row">
                                                            <div class="col-6 mb-2">
                                                                <small class="text-muted">Capacity</small>
                                                                <div class="fw-semibold"><?php echo $lorry['capacity']; ?> tons</div>
                                                            </div>
                                                            <div class="col-6 mb-2">
                                                                <small class="text-muted">Price</small>
                                                                <div class="fw-semibold text-success">₹<?php echo number_format($lorry['rate_per_km'], 2); ?>/km</div>
                                                            </div>
                                                            <div class="col-6 mb-2">
                                                                <small class="text-muted">Transporter</small>
                                                                <div class="fw-semibold"><?php echo htmlspecialchars($lorry['transporter_name']); ?></div>
                                                            </div>
                                                            <div class="col-6 mb-2">
                                                                <small class="text-muted">Rating</small>
                                                                <div class="fw-semibold">
                                                                    <i class="fas fa-star text-warning"></i> 4.5
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="mt-3">
                                                        <span class="badge bg-success">
                                                            <i class="fas fa-check-circle me-1"></i> Available Now
                                                        </span>
                                                        <?php if ($lorry['insurance_verified']): ?>
                                                            <span class="badge bg-info ms-1">
                                                                <i class="fas fa-shield-alt me-1"></i> Insured
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <div class="mt-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="vehicle_id" value="any" id="vehicleAny" checked>
                                        <label class="form-check-label" for="vehicleAny">
                                            <strong>Any Available Vehicle</strong> (We'll assign the best match)
                                        </label>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    No vehicles available at the moment. Please try again later.
                                </div>
                            <?php endif; ?>

                            <div class="mt-5 pt-4 border-top">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="prevStep()">
                                        <i class="fas fa-arrow-left me-2"></i> Previous
                                    </button>
                                    <button type="button" class="btn btn-primary px-4" onclick="nextStep()">
                                        Next Step <i class="fas fa-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Confirmation -->
                        <div class="step-content" id="step3">
                            <h4 class="mb-4 text-primary">
                                <i class="fas fa-check-circle me-2"></i>Confirmation
                            </h4>
                            
                            <div class="confirmation-card card border-0 bg-light">
                                <div class="card-body p-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-muted mb-3">Booking Summary</h6>
                                            <div class="summary-details">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Pickup:</span>
                                                    <strong id="summaryPickup"></strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Delivery:</span>
                                                    <strong id="summaryDelivery"></strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Load Type:</span>
                                                    <strong id="summaryLoadType"></strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Weight:</span>
                                                    <strong id="summaryWeight"></strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3">
                                                    <span>Pickup Date:</span>
                                                    <strong id="summaryDate"></strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-muted mb-3">Estimated Cost</h6>
                                            <div class="cost-breakdown">
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Base Fare:</span>
                                                    <strong>₹1,500.00</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Distance Charge:</span>
                                                    <strong>₹3,200.00</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Weight Charge:</span>
                                                    <strong>₹800.00</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <span>Insurance:</span>
                                                    <strong>₹200.00</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-3 pt-2 border-top">
                                                    <span class="fw-bold">Total:</span>
                                                    <strong class="text-success fs-5">₹5,700.00</strong>
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i> Final cost may vary based on actual distance
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Terms and Conditions -->
                            <div class="mt-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="termsCheck" required>
                                    <label class="form-check-label" for="termsCheck">
                                        I agree to the <a href="#" class="text-primary">Terms and Conditions</a> and 
                                        confirm that all information provided is accurate.
                                    </label>
                                </div>
                            </div>

                            <div class="mt-5 pt-4 border-top">
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="prevStep()">
                                        <i class="fas fa-arrow-left me-2"></i> Previous
                                    </button>
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="fas fa-check-circle me-2"></i> Confirm Booking
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Help Section -->
            <div class="mt-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="mb-3">
                            <i class="fas fa-question-circle text-primary me-2"></i>Need Help?
                        </h5>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-help bg-primary rounded-circle p-2 me-3">
                                        <i class="fas fa-phone text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">Call Us</small>
                                        <div class="fw-semibold">+91 98765 43210</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-help bg-success rounded-circle p-2 me-3">
                                        <i class="fas fa-comments text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">Chat Support</small>
                                        <div class="fw-semibold">Available 24/7</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-help bg-warning rounded-circle p-2 me-3">
                                        <i class="fas fa-envelope text-white"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted">Email</small>
                                        <div class="fw-semibold">support@cargoconnect.com</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.booking-hero {
    position: relative;
    overflow: hidden;
}

.booking-hero::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 20px;
    background: linear-gradient(to bottom, transparent, rgba(255,255,255,0.1));
}

.booking-progress .steps {
    display: flex;
    justify-content: space-between;
    position: relative;
}

.booking-progress .steps::before {
    content: '';
    position: absolute;
    top: 24px;
    left: 10%;
    right: 10%;
    height: 4px;
    background: #e0e0e0;
    z-index: 1;
}

.booking-progress .step {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 2;
}

.step-circle {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #e0e0e0;
    color: #666;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    margin-bottom: 8px;
    border: 4px solid white;
    transition: all 0.3s ease;
}

.step.active .step-circle {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(var(--primary-color-rgb), 0.3);
}

.step-label {
    font-weight: 500;
    color: #666;
    font-size: 0.9rem;
}

.step.active .step-label {
    color: var(--primary-color);
    font-weight: 600;
}

.step-content {
    display: none;
    animation: fadeIn 0.5s ease;
}

.step-content.active {
    display: block;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.vehicle-card {
    transition: all 0.3s ease;
    cursor: pointer;
}

.vehicle-card:hover {
    border-color: var(--primary-color) !important;
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.vehicle-card.selected {
    border-color: var(--primary-color) !important;
    background: rgba(var(--primary-color-rgb), 0.05);
}

.vehicle-icon {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.form-check-input:checked {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.icon-help {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.range-slider input[type="range"] {
    height: 6px;
    border-radius: 3px;
    background: #e0e0e0;
}

.range-slider input[type="range"]::-webkit-slider-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: var(--primary-color);
    cursor: pointer;
    -webkit-appearance: none;
}

.confirmation-card {
    border-radius: 15px;
    background: linear-gradient(135deg, rgba(var(--primary-color-rgb), 0.05), transparent);
}

.input-group-text {
    min-width: 45px;
    justify-content: center;
}

.btn {
    padding: 12px 24px;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    border: none;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(var(--primary-color-rgb), 0.3);
}

.btn-success {
    background: linear-gradient(135deg, var(--success-color), #2ecc71);
    border: none;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(var(--success-color-rgb), 0.3);
}

@media (max-width: 768px) {
    .booking-hero {
        padding: 40px 0;
    }
    
    .booking-hero h1 {
        font-size: 2.5rem;
    }
    
    .step-circle {
        width: 40px;
        height: 40px;
        font-size: 0.9rem;
    }
}
</style>

<script>
let currentStep = 1;

function nextStep() {
    // Validate current step
    if (!validateStep(currentStep)) {
        return;
    }
    
    // Hide current step
    document.getElementById(`step${currentStep}`).classList.remove('active');
    document.querySelector(`.step:nth-child(${currentStep})`).classList.remove('active');
    
    // Show next step
    currentStep++;
    document.getElementById(`step${currentStep}`).classList.add('active');
    document.querySelector(`.step:nth-child(${currentStep})`).classList.add('active');
    
    // Update summary if on last step
    if (currentStep === 3) {
        updateSummary();
    }
}

function prevStep() {
    // Hide current step
    document.getElementById(`step${currentStep}`).classList.remove('active');
    document.querySelector(`.step:nth-child(${currentStep})`).classList.remove('active');
    
    // Show previous step
    currentStep--;
    document.getElementById(`step${currentStep}`).classList.add('active');
    document.querySelector(`.step:nth-child(${currentStep})`).classList.add('active');
}

function validateStep(step) {
    const form = document.getElementById('bookingForm');
    
    if (step === 1) {
        const pickup = form.querySelector('input[name="pickup_location"]');
        const delivery = form.querySelector('input[name="delivery_location"]');
        const loadType = form.querySelector('select[name="load_type"]');
        const weight = form.querySelector('input[name="weight"]');
        const date = form.querySelector('input[name="date"]');
        
        if (!pickup.value.trim()) {
            showValidationError(pickup, 'Please enter pickup location');
            return false;
        }
        
        if (!delivery.value.trim()) {
            showValidationError(delivery, 'Please enter delivery location');
            return false;
        }
        
        if (!loadType.value) {
            showValidationError(loadType, 'Please select load type');
            return false;
        }
        
        if (!weight.value || parseFloat(weight.value) < 0.1) {
            showValidationError(weight, 'Please enter valid weight (min 0.1 tons)');
            return false;
        }
        
        if (!date.value) {
            showValidationError(date, 'Please select pickup date');
            return false;
        }
        
        const selectedDate = new Date(date.value);
        const today = new Date();
        if (selectedDate < today.setHours(0,0,0,0)) {
            showValidationError(date, 'Please select a future date');
            return false;
        }
    }
    
    return true;
}

function showValidationError(element, message) {
    // Remove existing error
    const existingError = element.parentElement.querySelector('.validation-error');
    if (existingError) existingError.remove();
    
    // Add error styling
    element.classList.add('is-invalid');
    
    // Show error message
    const errorDiv = document.createElement('div');
    errorDiv.className = 'validation-error invalid-feedback d-block mt-1';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle me-1"></i> ${message}`;
    element.parentElement.appendChild(errorDiv);
    
    // Focus on element
    element.focus();
    
    // Remove error on input
    element.addEventListener('input', function() {
        this.classList.remove('is-invalid');
        const error = this.parentElement.querySelector('.validation-error');
        if (error) error.remove();
    }, { once: true });
}

function updateSummary() {
    const form = document.getElementById('bookingForm');
    
    document.getElementById('summaryPickup').textContent = form.querySelector('input[name="pickup_location"]').value;
    document.getElementById('summaryDelivery').textContent = form.querySelector('input[name="delivery_location"]').value;
    document.getElementById('summaryLoadType').textContent = form.querySelector('select[name="load_type"]').selectedOptions[0].text;
    document.getElementById('summaryWeight').textContent = form.querySelector('input[name="weight"]').value + ' tons';
    document.getElementById('summaryDate').textContent = form.querySelector('input[name="date"]').value;
}

function setLoadType(type) {
    const select = document.querySelector('select[name="load_type"]');
    select.value = type;
    
    // Visual feedback
    const buttons = document.querySelectorAll('.btn-outline-primary, .btn-outline-success, .btn-outline-warning, .btn-outline-info');
    buttons.forEach(btn => btn.classList.remove('active'));
    
    const activeBtn = event.target.closest('button');
    if (activeBtn) {
        activeBtn.classList.remove('btn-outline-primary', 'btn-outline-success', 'btn-outline-warning', 'btn-outline-info');
        activeBtn.classList.add('btn-primary', 'active');
    }
}

function getCurrentLocation(type) {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser');
        return;
    }
    
    const button = event.target.closest('button');
    const originalHtml = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    button.disabled = true;
    
    navigator.geolocation.getCurrentPosition(
        function(position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;
            
            // Reverse geocoding (in a real app, use Google Maps API)
            const inputId = type === 'pickup' ? 'pickupLocation' : 'deliveryLocation';
            const input = document.getElementById(inputId);
            input.value = `Current Location (${lat.toFixed(6)}, ${lng.toFixed(6)})`;
            
            button.innerHTML = originalHtml;
            button.disabled = false;
        },
        function(error) {
            alert('Unable to retrieve your location: ' + error.message);
            button.innerHTML = originalHtml;
            button.disabled = false;
        }
    );
}

// Vehicle selection
document.querySelectorAll('.vehicle-card').forEach(card => {
    card.addEventListener('click', function() {
        const radio = this.querySelector('input[type="radio"]');
        if (radio) {
            radio.checked = true;
            
            // Remove selected class from all cards
            document.querySelectorAll('.vehicle-card').forEach(c => {
                c.classList.remove('selected');
            });
            
            // Add selected class to clicked card
            this.classList.add('selected');
        }
    });
});

// Form submission
document.getElementById('bookingForm').addEventListener('submit', function(e) {
    if (!document.getElementById('termsCheck').checked) {
        e.preventDefault();
        alert('Please accept the terms and conditions');
        return;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing Booking...';
    submitBtn.disabled = true;
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Set min date to today
    const dateInput = document.querySelector('input[name="date"]');
    dateInput.min = new Date().toISOString().split('T')[0];
    
    // Animate progress bar
    const progressBar = document.querySelector('.booking-progress .steps::before');
    if (progressBar) {
        setTimeout(() => {
            progressBar.style.transition = 'background 0.5s ease';
            progressBar.style.background = 'linear-gradient(to right, var(--primary-color) 33%, #e0e0e0 33%)';
        }, 500);
    }
});
</script>