<!-- Hero Section -->
<div class="hero-section" style="
    background: linear-gradient(rgba(41, 128, 185, 0.9), rgba(52, 73, 94, 0.9));
    color: white;
    padding: 80px 0;
    text-align: center;
">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Contact Us</h1>
        <p class="lead fs-4">Get in touch with our team for any queries</p>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-8 mb-5">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-envelope"></i> Send us a Message</h4>
                </div>
                <div class="card-body p-4">
                    <form id="contactForm">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Your Name *</label>
                                <input type="text" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" class="form-control" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject *</label>
                            <input type="text" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message *</label>
                            <textarea class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">User Type</label>
                            <select class="form-select">
                                <option value="">Select one</option>
                                <option value="shipper">Shipper</option>
                                <option value="transporter">Transporter</option>
                                <option value="driver">Driver</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-custom btn-lg">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-4 mb-5">
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="text-primary mb-4"><i class="fas fa-info-circle"></i> Contact Information</h5>
                    <div class="mb-4">
                        <h6><i class="fas fa-map-marker-alt text-primary me-2"></i> Address</h6>
                        <p class="text-muted">
                            Cargo Connect Pvt. Ltd.<br>
                            123 Logistics Street,<br>
                            Mumbai, Maharashtra 400001
                        </p>
                    </div>
                    <div class="mb-4">
                        <h6><i class="fas fa-phone text-primary me-2"></i> Phone Numbers</h6>
                        <p class="text-muted">
                            Customer Support: +91 98765 43210<br>
                            Business Enquiries: +91 98765 43211<br>
                            Emergency: +91 98765 43212
                        </p>
                    </div>
                    <div class="mb-4">
                        <h6><i class="fas fa-envelope text-primary me-2"></i> Email</h6>
                        <p class="text-muted">
                            Support: support@cargoconnect.com<br>
                            Business: business@cargoconnect.com<br>
                            Careers: careers@cargoconnect.com
                        </p>
                    </div>
                    <div>
                        <h6><i class="fas fa-clock text-primary me-2"></i> Business Hours</h6>
                        <p class="text-muted">
                            Monday - Friday: 9:00 AM - 7:00 PM<br>
                            Saturday: 10:00 AM - 5:00 PM<br>
                            Sunday: 10:00 AM - 2:00 PM
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-primary mb-4"><i class="fas fa-link"></i> Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a href="index.php?page=faq" class="text-decoration-none">
                                <i class="fas fa-question-circle me-2"></i> FAQ
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="index.php?page=support" class="text-decoration-none">
                                <i class="fas fa-headset me-2"></i> Support Center
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="index.php?page=terms" class="text-decoration-none">
                                <i class="fas fa-file-contract me-2"></i> Terms & Conditions
                            </a>
                        </li>
                        <li class="mb-2">
                            <a href="index.php?page=privacy" class="text-decoration-none">
                                <i class="fas fa-shield-alt me-2"></i> Privacy Policy
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Map -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-primary mb-3"><i class="fas fa-map-marked-alt"></i> Find Us</h5>
                    <div class="ratio ratio-16x9">
                        <!-- Embedded Google Map -->
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3771.7556795757345!2d72.83146731590236!3d19.075808387112894!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c8afbfffffff%3A0x1ad797cbfc78b6a5!2sMumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1642656789012!5m2!1sen!2sin" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('contactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Thank you for your message! We will get back to you within 24 hours.');
    this.reset();
});
</script>

<style>
    .form-label {
        font-weight: 500;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
    }
</style>