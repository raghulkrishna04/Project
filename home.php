<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 mx-auto text-center">
                <h1 class="display-4 fw-bold mb-4">Ship Smart, Move Faster</h1>
                <p class="lead mb-5">
                    India's #1 platform connecting shippers with verified lorry owners. 
                    Streamline your logistics with our intelligent freight matching system.
                </p>
                
                <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                    <?php if (!isLoggedIn()): ?>
                        <a href="?page=register" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="fas fa-rocket me-2"></i> Get Started Free
                        </a>
                        <a href="?page=services" class="btn btn-outline-light btn-lg px-5 py-3">
                            <i class="fas fa-play-circle me-2"></i> Watch Demo
                        </a>
                    <?php else: ?>
                        <a href="?page=dashboard" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="fas fa-tachometer-alt me-2"></i> Go to Dashboard
                        </a>
                        <a href="?page=services" class="btn btn-outline-light btn-lg px-5 py-3">
                            <i class="fas fa-shipping-fast me-2"></i> Book Shipment
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-box">
                    <i class="fas fa-truck-loading"></i>
                    <h3 class="counter" data-target="5000">5000+</h3>
                    <p>Verified Transporters</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-box">
                    <i class="fas fa-building"></i>
                    <h3 class="counter" data-target="12000">12,000+</h3>
                    <p>Business Partners</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-box">
                    <i class="fas fa-map-marked-alt"></i>
                    <h3 class="counter" data-target="150">150+</h3>
                    <p>Cities Covered</p>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-4">
                <div class="stat-box">
                    <i class="fas fa-boxes"></i>
                    <h3 class="counter" data-target="85000">85,000+</h3>
                    <p>Shipments Delivered</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">Why Choose CargoConnect?</h2>
                <p class="lead text-muted">Revolutionizing India's logistics with technology</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Verified Partners</h3>
                    <p>All transporters undergo rigorous verification including KYC, vehicle documents, and background checks.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <i class="fas fa-bolt"></i>
                    <h3>Instant Matching</h3>
                    <p>AI-powered algorithm matches your shipment with the most suitable transporters in seconds.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <i class="fas fa-rupee-sign"></i>
                    <h3>Best Price Guarantee</h3>
                    <p>Receive competitive quotes from multiple transporters and choose the best price for your budget.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <i class="fas fa-map-marker-alt"></i>
                    <h3>Real-time Tracking</h3>
                    <p>Track your shipment live with GPS-enabled tracking from pickup to final delivery.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <i class="fas fa-file-invoice-dollar"></i>
                    <h3>Digital Documentation</h3>
                    <p>All paperwork handled digitally - e-way bills, invoices, and delivery proofs in one place.</p>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <i class="fas fa-headset"></i>
                    <h3>24/7 Support</h3>
                    <p>Dedicated customer support team available round the clock to handle any issues.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="steps-section">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-3">How It Works</h2>
                <p class="lead opacity-90">Simple 4-step process to ship anything, anywhere</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h4>Post Shipment</h4>
                    <p>Enter shipment details including pickup, delivery locations, and cargo information.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h4>Get Quotes</h4>
                    <p>Receive competitive quotes from verified transporters within minutes.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h4>Select & Book</h4>
                    <p>Choose your preferred transporter and confirm booking with secure payment.</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="step-card">
                    <div class="step-number">4</div>
                    <h4>Track & Deliver</h4>
                    <p>Track shipment in real-time and receive delivery confirmation with digital proof.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="display-5 fw-bold mb-4">Ready to Transform Your Logistics?</h2>
                <p class="lead mb-5 opacity-90">Join thousands of businesses who trust CargoConnect for their shipping needs.</p>
                
                <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                    <?php if (!isLoggedIn()): ?>
                        <a href="?page=register" class="btn btn-light btn-lg px-5 py-3">
                            <i class="fas fa-user-plus me-2"></i> Sign Up Free
                        </a>
                        <a href="?page=contact" class="btn btn-outline-light btn-lg px-5 py-3">
                            <i class="fas fa-phone me-2"></i> Contact Sales
                        </a>
                    <?php else: ?>
                        <a href="?page=dashboard" class="btn btn-light btn-lg px-5 py-3">
                            <i class="fas fa-plus-circle me-2"></i> New Shipment
                        </a>
                        <a href="?page=services" class="btn btn-outline-light btn-lg px-5 py-3">
                            <i class="fas fa-question-circle me-2"></i> Need Help?
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // Counter Animation
    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.counter');
        
        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const increment = target / 200;
            let current = 0;
            
            const updateCounter = () => {
                if (current < target) {
                    current += increment;
                    counter.innerText = Math.ceil(current).toLocaleString();
                    setTimeout(updateCounter, 10);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            
            // Start counter when element is in viewport
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCounter();
                        observer.unobserve(entry.target);
                    }
                });
            });
            
            observer.observe(counter);
        });
    });
</script>