    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand">
                        <h3 class="text-white mb-3">
                            <i class="fas fa-shipping-fast"></i> CargoConnect
                        </h3>
                        <p class="text-light opacity-75">
                            India's fastest growing digital freight platform connecting shippers with verified transporters.
                        </p>
                        <div class="social-icons mt-4">
                            <a href="#" class="me-3"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="me-3"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="me-3"><i class="fab fa-linkedin-in"></i></a>
                            <a href="#" class="me-3"><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4 mb-4">
                    <div class="footer-links">
                        <h5>Quick Links</h5>
                        <ul>
                            <li><a href="?page=home">Home</a></li>
                            <li><a href="?page=about">About Us</a></li>
                            <li><a href="?page=services">Services</a></li>
                            <li><a href="?page=contact">Contact</a></li>
                            <li><a href="#">Careers</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-4">
                    <div class="footer-links">
                        <h5>For Shippers</h5>
                        <ul>
                            <li><a href="#">Post Shipment</a></li>
                            <li><a href="#">Track Shipment</a></li>
                            <li><a href="#">Get Quotes</a></li>
                            <li><a href="#">Rate Calculator</a></li>
                            <li><a href="#">Shipping Guide</a></li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-4 mb-4">
                    <div class="footer-links">
                        <h5>For Transporters</h5>
                        <ul>
                            <li><a href="#">Register Vehicle</a></li>
                            <li><a href="#">Find Loads</a></li>
                            <li><a href="#">Manage Fleet</a></li>
                            <li><a href="#">Transporter App</a></li>
                            <li><a href="#">Partner Program</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">&copy; <?php echo date('Y'); ?> CargoConnect. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">
                            <a href="#" class="text-light me-3">Privacy Policy</a>
                            <a href="#" class="text-light me-3">Terms of Service</a>
                            <a href="#" class="text-light">Cookie Policy</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Initialize popovers
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
        
        // Auto-dismiss alerts after 5 seconds
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                var bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
        
        // Mobile menu fix
        document.addEventListener('DOMContentLoaded', function() {
            var navbarToggler = document.querySelector('.navbar-toggler');
            var navbarCollapse = document.querySelector('.navbar-collapse');
            
            if (navbarToggler && navbarCollapse) {
                navbarToggler.addEventListener('click', function() {
                    navbarCollapse.classList.toggle('show');
                });
            }
        });
    </script>
    <!-- Chatbot Widget -->
<div id="chatbot-container" class="chatbot-container">
    <!-- Chatbot Header -->
    <div id="chatbot-header" class="chatbot-header">
        <div class="d-flex align-items-center">
            <div class="chatbot-avatar me-3">
                <i class="fas fa-robot"></i>
            </div>
            <div>
                <h6 class="mb-0">Cargo Connect Assistant</h6>
                <small class="text-success">
                    <i class="fas fa-circle"></i> Online
                </small>
            </div>
        </div>
        <button id="chatbot-minimize" class="btn btn-sm btn-link text-white">
            <i class="fas fa-minus"></i>
        </button>
        <button id="chatbot-close" class="btn btn-sm btn-link text-white">
            <i class="fas fa-times"></i>
        </button>
    </div>
    
    <!-- Chatbot Messages -->
    <div id="chatbot-messages" class="chatbot-messages">
        <div class="message bot-message">
            <div class="message-content">
                <strong>Cargo Bot:</strong> Hello! 👋 I'm your Cargo Connect assistant. How can I help you today?
            </div>
            <div class="message-time">Just now</div>
        </div>
        
        <div class="message bot-message">
            <div class="message-content">
                <strong>Cargo Bot:</strong> You can ask me about:
                <ul class="mb-0 mt-2 ps-3">
                    <li>Booking shipments</li>
                    <li>Tracking orders</li>
                    <li>Pricing information</li>
                    <li>Account issues</li>
                    <li>Or type your question!</li>
                </ul>
            </div>
            <div class="message-time">Just now</div>
        </div>
    </div>
    
    <!-- Chatbot Input -->
    <div class="chatbot-input">
        <div class="input-group">
            <input type="text" 
                   id="chatbot-input" 
                   class="form-control" 
                   placeholder="Type your message here..."
                   autocomplete="off">
            <button id="chatbot-send" class="btn btn-primary">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
        <div class="quick-actions mt-2">
            <button class="btn btn-sm btn-outline-primary quick-action" data-question="How to book a shipment?">
                📦 Book Shipment
            </button>
            <button class="btn btn-sm btn-outline-primary quick-action" data-question="Track my order">
                🚚 Track Order
            </button>
            <button class="btn btn-sm btn-outline-primary quick-action" data-question="Pricing rates">
                💰 Pricing
            </button>
        </div>
    </div>
</div>

<!-- Chatbot Toggle Button -->
<button id="chatbot-toggle" class="chatbot-toggle-btn">
    <i class="fas fa-comment-dots fa-2x"></i>
    <span class="chatbot-notification">1</span>
</button>

<style>
/* Chatbot Container */
.chatbot-container {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 350px;
    height: 500px;
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    z-index: 9999;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    transform: translateY(20px);
    opacity: 0;
    transition: all 0.3s ease;
    overflow: hidden;
}

.chatbot-container.open {
    transform: translateY(0);
    opacity: 1;
}

.chatbot-container.minimized {
    height: 60px;
}

.chatbot-container.minimized .chatbot-messages,
.chatbot-container.minimized .chatbot-input {
    display: none;
}

/* Chatbot Header */
.chatbot-header {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    padding: 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-radius: 15px 15px 0 0;
}

.chatbot-avatar {
    width: 40px;
    height: 40px;
    background: white;
    color: #3498db;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.chatbot-header h6 {
    margin: 0;
    font-weight: 600;
}

.chatbot-header small {
    font-size: 0.75rem;
    opacity: 0.9;
}

.chatbot-header .fa-circle {
    font-size: 0.5rem;
    margin-right: 5px;
}

.chatbot-header button {
    padding: 0;
    background: none;
    border: none;
    color: white;
    opacity: 0.8;
    transition: opacity 0.2s;
}

.chatbot-header button:hover {
    opacity: 1;
}

/* Chatbot Messages */
.chatbot-messages {
    flex: 1;
    padding: 15px;
    overflow-y: auto;
    background: #f8f9fa;
}

.message {
    margin-bottom: 15px;
    max-width: 80%;
}

.bot-message {
    align-self: flex-start;
}

.user-message {
    align-self: flex-end;
    margin-left: auto;
}

.message-content {
    padding: 12px 15px;
    border-radius: 15px;
    background: white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    line-height: 1.4;
}

.bot-message .message-content {
    background: #e3f2fd;
    border-bottom-left-radius: 5px;
}

.user-message .message-content {
    background: #3498db;
    color: white;
    border-bottom-right-radius: 5px;
}

.message-time {
    font-size: 0.7rem;
    color: #6c757d;
    margin-top: 5px;
    text-align: right;
}

/* Chatbot Input */
.chatbot-input {
    padding: 15px;
    border-top: 1px solid #dee2e6;
    background: white;
}

.chatbot-input .input-group {
    border-radius: 25px;
    overflow: hidden;
    border: 1px solid #dee2e6;
}

.chatbot-input input {
    border: none;
    padding: 12px 15px;
}

.chatbot-input input:focus {
    box-shadow: none;
}

.chatbot-input button {
    border-radius: 0 25px 25px 0;
    padding: 12px 20px;
    border: none;
}

.quick-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.quick-action {
    font-size: 0.8rem;
    padding: 5px 10px;
    border-radius: 15px;
    white-space: nowrap;
}

/* Toggle Button */
.chatbot-toggle-btn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3498db, #8e44ad);
    color: white;
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.4);
    z-index: 9998;
    transition: all 0.3s ease;
}

.chatbot-toggle-btn:hover {
    transform: scale(1.1);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.6);
}

.chatbot-toggle-btn.active {
    background: linear-gradient(135deg, #e74c3c, #c0392b);
}

.chatbot-notification {
    position: absolute;
    top: -5px;
    right: -5px;
    background: #e74c3c;
    color: white;
    font-size: 0.7rem;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Scrollbar Styling */
.chatbot-messages::-webkit-scrollbar {
    width: 5px;
}

.chatbot-messages::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}

.chatbot-messages::-webkit-scrollbar-thumb {
    background: #3498db;
    border-radius: 10px;
}

.chatbot-messages::-webkit-scrollbar-thumb:hover {
    background: #2980b9;
}

/* Responsive */
@media (max-width: 768px) {
    .chatbot-container {
        width: calc(100vw - 40px);
        right: 20px;
        bottom: 90px;
        height: 60vh;
    }
    
    .chatbot-toggle-btn {
        bottom: 20px;
        right: 20px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Chatbot elements
    const chatbotContainer = document.getElementById('chatbot-container');
    const chatbotToggle = document.getElementById('chatbot-toggle');
    const chatbotMinimize = document.getElementById('chatbot-minimize');
    const chatbotClose = document.getElementById('chatbot-close');
    const chatbotSend = document.getElementById('chatbot-send');
    const chatbotInput = document.getElementById('chatbot-input');
    const chatbotMessages = document.getElementById('chatbot-messages');
    const quickActions = document.querySelectorAll('.quick-action');
    
    // Bot responses
    const botResponses = {
        'hi': 'Hello! 👋 How can I assist you with Cargo Connect today?',
        'hello': 'Hi there! Ready to ship or transport?',
        'how to book': 'To book a shipment:\n1. Go to Dashboard\n2. Click "New Shipment"\n3. Enter pickup/delivery details\n4. Choose transporter\n5. Confirm booking! 🚚',
        'track my order': 'To track your order:\n1. Go to Dashboard\n2. Click "Recent Shipments"\n3. Select your shipment\n4. View real-time tracking\n📍 Or share your tracking number with me!',
        'pricing': 'Our pricing depends on:\n• Distance (per km)\n• Vehicle type\n• Load weight\n• Urgency\n💰 Get instant quotes on the booking page!',
        'contact support': 'Contact our support team:\n📞 Phone: +91 98765 43210\n✉️ Email: support@cargoconnect.com\n⏰ Hours: 24/7',
        'account': 'For account issues:\n1. Try resetting password\n2. Check email verification\n3. Contact support\n🔐 We\'re here to help!',
        'payment': 'We accept:\n• Credit/Debit Cards\n• Net Banking\n• UPI\n• Bank Transfer\n💳 Secure payments guaranteed!',
        'thanks': 'You\'re welcome! 😊 Happy to help!',
        'thank you': 'You\'re welcome! 😊 Happy to help!',
        'default': 'I\'m not sure about that. You can:\n1. Check our Help Center\n2. Contact support\n3. Try rephrasing your question\n🤖 I\'m still learning!'
    };
    
    // Common questions mapping
    const questionMapping = {
        'how to book a shipment?': 'how to book',
        'track my order': 'track my order',
        'pricing rates': 'pricing',
        'contact customer support': 'contact support',
        'account problems': 'account',
        'payment methods': 'payment'
    };
    
    // Initialize chatbot
    let isOpen = false;
    let isMinimized = false;
    
    // Open/close chatbot
    chatbotToggle.addEventListener('click', function() {
        if (!isOpen) {
            openChatbot();
        } else {
            closeChatbot();
        }
    });
    
    // Minimize chatbot
    chatbotMinimize.addEventListener('click', function() {
        isMinimized = !isMinimized;
        chatbotContainer.classList.toggle('minimized');
        chatbotToggle.classList.toggle('active');
    });
    
    // Close chatbot
    chatbotClose.addEventListener('click', closeChatbot);
    
    // Send message
    chatbotSend.addEventListener('click', sendMessage);
    chatbotInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            sendMessage();
        }
    });
    
    // Quick actions
    quickActions.forEach(button => {
        button.addEventListener('click', function() {
            const question = this.getAttribute('data-question');
            chatbotInput.value = question;
            sendMessage();
        });
    });
    
    // Functions
    function openChatbot() {
        isOpen = true;
        chatbotContainer.classList.add('open');
        chatbotToggle.classList.add('active');
        chatbotToggle.innerHTML = '<i class="fas fa-times fa-2x"></i>';
        
        // Remove notification
        const notification = document.querySelector('.chatbot-notification');
        if (notification) {
            notification.style.display = 'none';
        }
        
        // Auto focus input
        setTimeout(() => {
            chatbotInput.focus();
        }, 300);
    }
    
    function closeChatbot() {
        isOpen = false;
        chatbotContainer.classList.remove('open');
        chatbotToggle.classList.remove('active');
        chatbotToggle.innerHTML = '<i class="fas fa-comment-dots fa-2x"></i>';
    }
    
    function sendMessage() {
        const message = chatbotInput.value.trim();
        if (!message) return;
        
        // Add user message
        addMessage(message, 'user');
        chatbotInput.value = '';
        
        // Simulate typing
        setTimeout(() => {
            // Get bot response
            const response = getBotResponse(message);
            addMessage(response, 'bot');
            
            // Auto-scroll to bottom
            chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
        }, 500);
    }
    
    function addMessage(text, sender) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${sender}-message`;
        
        const now = new Date();
        const time = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        
        messageDiv.innerHTML = `
            <div class="message-content">
                <strong>${sender === 'bot' ? 'Cargo Bot' : 'You'}:</strong> ${text.replace(/\n/g, '<br>')}
            </div>
            <div class="message-time">${time}</div>
        `;
        
        chatbotMessages.appendChild(messageDiv);
        
        // Auto-scroll
        chatbotMessages.scrollTop = chatbotMessages.scrollHeight;
    }
    
    function getBotResponse(userMessage) {
        const lowerMessage = userMessage.toLowerCase();
        
        // Check for mapped questions
        for (const [question, key] of Object.entries(questionMapping)) {
            if (lowerMessage.includes(question.toLowerCase())) {
                return botResponses[key];
            }
        }
        
        // Check for direct matches
        for (const [key, response] of Object.entries(botResponses)) {
            if (lowerMessage.includes(key) && key !== 'default') {
                return response;
            }
        }
        
        // Default response
        return botResponses.default;
    }
    
    // Auto-open chatbot after 10 seconds on first visit
    if (!localStorage.getItem('chatbot_shown')) {
        setTimeout(() => {
            if (!isOpen) {
                openChatbot();
                localStorage.setItem('chatbot_shown', 'true');
            }
        }, 10000);
    }
    
    // Add welcome message if chat is empty
    if (chatbotMessages.children.length === 0) {
        addMessage(botResponses.hi, 'bot');
        addMessage(botResponses.default.split('\n')[0], 'bot');
    }
});
</script>
<!-- Footer content... -->

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            offset: 100,
            once: true
        });
        
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Confirm logout
        document.addEventListener('DOMContentLoaded', function() {
            const logoutLinks = document.querySelectorAll('a[href*="logout"]');
            
            logoutLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to logout?')) {
                        e.preventDefault();
                    }
                });
            });
            
            // Tooltip initialization
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Add active class to dropdown parent
            document.querySelectorAll('.dropdown-item').forEach(item => {
                item.addEventListener('click', function() {
                    const page = this.getAttribute('href').split('page=')[1];
                    if (page) {
                        // Remove active from all
                        document.querySelectorAll('.nav-link.active').forEach(link => {
                            link.classList.remove('active');
                        });
                        // Add to parent dropdown
                        const dropdown = this.closest('.dropdown');
                        if (dropdown) {
                            dropdown.querySelector('.nav-link').classList.add('active');
                        }
                    }
                });
            });
        });
        
        // Add loading animation to buttons
        document.querySelectorAll('button[type="submit"], .btn-primary').forEach(button => {
            button.addEventListener('click', function() {
                if (this.getAttribute('type') === 'submit' || this.classList.contains('btn-primary')) {
                    const originalText = this.innerHTML;
                    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
                    this.disabled = true;
                    
                    // Reset after 3 seconds (for demo)
                    setTimeout(() => {
                        this.innerHTML = originalText;
                        this.disabled = false;
                    }, 3000);
                }
            });
        });
    </script>
    <!-- Add this right before the closing </body> tag in your footer.php -->

<script>
// Fix for dropdown and profile button issues
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all dropdowns
    var dropdownElements = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    dropdownElements.map(function (dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });
    
    // Fix for services dropdown active state
    const servicesDropdown = document.querySelector('.nav-item.dropdown .nav-link.dropdown-toggle');
    if (servicesDropdown) {
        const servicesPages = ['services', 'about', 'contact'];
        const currentPage = window.location.search.match(/page=([^&]*)/)?.[1] || 'home';
        
        if (servicesPages.includes(currentPage)) {
            servicesDropdown.classList.add('active');
        }
    }
    
    // Fix for profile link in dropdown
    const profileLinks = document.querySelectorAll('a[href*="profile"]');
    profileLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Allow normal navigation
            console.log('Profile link clicked');
        });
    });
    
    // Fix logout confirmation
    const logoutLink = document.getElementById('logoutLink');
    if (logoutLink) {
        logoutLink.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
                e.stopPropagation();
                return false;
            }
        });
    }
    
    // Ensure all dropdown items work
    document.querySelectorAll('.dropdown-item').forEach(item => {
        item.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href !== '#') {
                // Allow normal navigation
                console.log('Navigating to:', href);
            }
        });
    });
    
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('mainNavbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Add active class based on current page
    function updateActiveNav() {
        const urlParams = new URLSearchParams(window.location.search);
        const currentPage = urlParams.get('page') || 'home';
        
        // Remove all active classes
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });
        
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.classList.remove('active');
        });
        
        // Add active to main nav
        document.querySelectorAll('.nav-link').forEach(link => {
            const href = link.getAttribute('href');
            if (href && href.includes(`page=${currentPage}`)) {
                link.classList.add('active');
                
                // If it's in a dropdown, activate parent too
                const dropdown = link.closest('.dropdown');
                if (dropdown) {
                    dropdown.querySelector('.dropdown-toggle').classList.add('active');
                }
            }
        });
        
        // Add active to dropdown items
        document.querySelectorAll('.dropdown-item').forEach(item => {
            const href = item.getAttribute('href');
            if (href && href.includes(`page=${currentPage}`)) {
                item.classList.add('active');
                
                // Activate parent dropdown
                const dropdown = item.closest('.dropdown');
                if (dropdown) {
                    dropdown.querySelector('.dropdown-toggle').classList.add('active');
                }
            }
        });
    }
    
    // Update on page load
    updateActiveNav();
    
    // Update on any link click
    document.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', function() {
            setTimeout(updateActiveNav, 100);
        });
    });
});
</script>
</body>
</html>
</body>
</html>