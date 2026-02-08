<?php
// Ensure session is started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get current page for active state highlighting
$current_page = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : SITE_NAME . ' - Ship Smart, Move Faster'; ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>assets/css/style.css">
    
    <style>
        :root {
            --primary-color: #1a365d;
            --secondary-color: #3182ce;
            --accent-color: #ed8936;
            --success-color: #38a169;
            --warning-color: #d69e2e;
            --danger-color: #e53e3e;
            --dark-color: #2d3748;
            --light-color: #f7fafc;
            --gray-color: #718096;
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.08);
            --shadow-sm: 0 2px 8px rgba(0, 0, 0, 0.06);
            --gradient-primary: linear-gradient(135deg, #1a365d, #2b6cb0);
            --gradient-secondary: linear-gradient(135deg, #3182ce, #63b3ed);
            --gradient-accent: linear-gradient(135deg, #ed8936, #f6ad55);
            --border-radius: 12px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            color: var(--dark-color);
            background-color: #ffffff;
            line-height: 1.6;
            overflow-x: hidden;
            padding-top: 80px;
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            line-height: 1.3;
        }
        
        /* Premium Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: var(--shadow-md);
            padding: 0;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1050;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            transition: var(--transition);
        }
        
        .navbar.scrolled {
            padding: 0;
            box-shadow: var(--shadow-lg);
        }
        
        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-color) !important;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px 0;
            transition: var(--transition);
        }
        
        .navbar-brand .brand-logo {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            box-shadow: var(--shadow-sm);
        }
        
        .navbar-brand .brand-text {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-link {
            color: var(--dark-color) !important;
            font-weight: 500;
            font-size: 0.95rem;
            padding: 12px 20px !important;
            margin: 0 4px;
            border-radius: var(--border-radius);
            transition: var(--transition);
            position: relative;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 3px 3px 0 0;
            transition: var(--transition);
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--secondary-color) !important;
            background: rgba(49, 130, 206, 0.05);
        }
        
        .nav-link:hover::before, .nav-link.active::before {
            width: 80%;
        }
        
        .nav-link i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        
        /* FIX: Services dropdown active state */
        .nav-item.dropdown .nav-link.active {
            background: rgba(49, 130, 206, 0.05);
        }
        
        .navbar-toggler {
            border: none;
            padding: 8px;
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
            background: rgba(49, 130, 206, 0.1);
        }
        
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%2826, 54, 93, 0.8%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }
        
        /* Premium Buttons */
        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            padding: 12px 28px;
            border-radius: var(--border-radius);
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.3px;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }
        
        .btn-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-primary:hover::after {
            left: 100%;
        }
        
        .btn-outline-light {
            border: 2px solid rgba(255, 255, 255, 0.9);
            color: white;
            padding: 10px 24px;
            border-radius: var(--border-radius);
            font-weight: 500;
            background: transparent;
            transition: var(--transition);
        }
        
        .btn-outline-light:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: white;
            transform: translateY(-2px);
        }
        
        /* Premium User Dropdown */
        .user-dropdown {
            background: rgba(49, 130, 206, 0.08);
            border-radius: var(--border-radius);
            padding: 10px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--dark-color);
            text-decoration: none;
            transition: var(--transition);
            border: 1px solid rgba(226, 232, 240, 0.5);
        }
        
        .user-dropdown:hover {
            background: rgba(49, 130, 206, 0.12);
            color: var(--primary-color);
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            background: var(--gradient-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            box-shadow: var(--shadow-sm);
        }
        
        .user-info {
            display: flex;
            flex-direction: column;
        }
        
        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .user-role {
            font-size: 0.75rem;
            color: var(--gray-color);
            text-transform: capitalize;
        }
        
        /* Premium Dropdown Menu */
        .dropdown-menu {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            padding: 8px;
            margin-top: 10px;
            min-width: 220px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }
        
        .dropdown-item {
            padding: 10px 16px;
            border-radius: 8px;
            font-weight: 500;
            color: var(--dark-color);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 2px 0;
        }
        
        .dropdown-item:hover {
            background: rgba(49, 130, 206, 0.08);
            color: var(--secondary-color);
            transform: translateX(5px);
        }
        
        .dropdown-item i {
            width: 20px;
            color: var(--gray-color);
        }
        
        .dropdown-divider {
            border-color: rgba(226, 232, 240, 0.8);
            margin: 8px 0;
        }
        
        /* Premium Flash Messages */
        .alert {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            margin-bottom: 20px;
            padding: 16px 20px;
            font-weight: 500;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: rgba(56, 161, 105, 0.1);
            border-left-color: var(--success-color);
            color: var(--success-color);
        }
        
        .alert-danger {
            background: rgba(229, 62, 62, 0.1);
            border-left-color: var(--danger-color);
            color: var(--danger-color);
        }
        
        .alert-warning {
            background: rgba(214, 158, 46, 0.1);
            border-left-color: var(--warning-color);
            color: var(--warning-color);
        }
        
        .alert-info {
            background: rgba(49, 130, 206, 0.1);
            border-left-color: var(--secondary-color);
            color: var(--secondary-color);
        }
        
        /* Premium Card Styling */
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            overflow: hidden;
            background: white;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        
        .card-header {
            background: var(--gradient-primary);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 20px 24px;
            font-weight: 600;
            border: none;
        }
        
        /* Badge Styling */
        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            letter-spacing: 0.3px;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--secondary-color);
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }
        
        /* Responsive Design */
        @media (max-width: 992px) {
            .navbar-collapse {
                background: white;
                border-radius: var(--border-radius);
                padding: 20px;
                margin-top: 10px;
                box-shadow: var(--shadow-lg);
            }
            
            .nav-link {
                padding: 12px 16px !important;
                margin: 4px 0;
            }
            
            .nav-link::before {
                display: none;
            }
            
            .user-dropdown {
                margin-top: 10px;
                justify-content: center;
            }
            
            .dropdown-menu {
                border: none;
                box-shadow: none;
                margin-top: 5px;
            }
        }
        
        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Utility Classes */
        .gradient-text {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .glass-effect {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .hover-lift {
            transition: var(--transition);
        }
        
        .hover-lift:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <!-- Premium Navigation -->
    <nav class="navbar navbar-expand-lg" id="mainNavbar">
        <div class="container-fluid navbar-container">
            <a class="navbar-brand" href="<?php echo SITE_URL; ?>">
                <div class="brand-logo">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <span class="brand-text">CargoConnect</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'home' ? 'active' : ''; ?>" href="?page=home">
                            <i class="fas fa-home"></i>
                            <span>Home</span>
                        </a>
                    </li>
                    
                    <!-- Available Lorries Link (Visible to all) -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'lorries' ? 'active' : ''; ?>" 
                           href="?page=lorries">
                            <i class="fas fa-truck"></i>
                            <span>Available Lorries</span>
                        </a>
                    </li>
                    
                    <!-- Services Link - NOW VISIBLE AS MAIN MENU ITEM -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'services' ? 'active' : ''; ?>" 
                           href="?page=services">
                            <i class="fas fa-cogs"></i>
                            <span>Our Services</span>
                        </a>
                    </li>
                    
                    <!-- Company Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?php echo in_array($current_page, ['about', 'contact']) ? 'active' : ''; ?>" 
                           href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-info-circle"></i>
                            <span>Company</span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?php echo $current_page == 'about' ? 'active' : ''; ?>" href="?page=about"><i class="fas fa-building"></i> About Us</a></li>
                            <li><a class="dropdown-item <?php echo $current_page == 'contact' ? 'active' : ''; ?>" href="?page=contact"><i class="fas fa-envelope"></i> Contact</a></li>
                        </ul>
                    </li>
                    
                    <?php if (isLoggedIn()): ?>
                    <!-- User Dashboard Links -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>" href="?page=dashboard">
                            <i class="fas fa-tachometer-alt"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    
                    <!-- Book Lorry Link (Only for logged-in users) -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'book' ? 'active' : ''; ?>" 
                           href="?page=book">
                            <i class="fas fa-calendar-plus"></i>
                            <span>Book Lorry</span>
                        </a>
                    </li>
                    
                    <!-- My Bookings Link (Only for logged-in users) -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page == 'mybookings' ? 'active' : ''; ?>" 
                           href="?page=mybookings">
                            <i class="fas fa-history"></i>
                            <span>My Bookings</span>
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
                
                <div class="navbar-nav ms-auto">
                    <?php if (isLoggedIn()): ?>
                        <!-- Premium User Dropdown -->
                        <div class="dropdown">
                            <a href="#" class="nav-link user-dropdown dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="user-avatar">
                                    <?php echo getUserInitials(getUserName()); ?>
                                </div>
                                <div class="user-info d-none d-lg-block">
                                    <span class="user-name"><?php echo getUserName(); ?></span>
                                    <span class="user-role"><?php echo ucfirst(getUserType()); ?></span>
                                </div>
                                <i class="fas fa-chevron-down ms-1"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <div class="dropdown-header px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="user-avatar me-3">
                                                <?php echo getUserInitials(getUserName()); ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold"><?php echo getUserName(); ?></div>
                                                <small class="text-muted"><?php echo ucfirst(getUserType()); ?> Account</small>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item <?php echo $current_page == 'profile' ? 'active' : ''; ?>" href="?page=profile">
                                        <i class="fas fa-user-circle"></i> My Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item <?php echo $current_page == 'dashboard' ? 'active' : ''; ?>" href="?page=dashboard">
                                        <i class="fas fa-tachometer-alt"></i> Dashboard
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item <?php echo $current_page == 'mybookings' ? 'active' : ''; ?>" href="?page=mybookings">
                                        <i class="fas fa-history"></i> My Bookings
                                    </a>
                                </li>
                                <?php if (isTransporter()): ?>
                                    <li>
                                        <a class="dropdown-item <?php echo $current_page == 'transporter_dashboard' ? 'active' : ''; ?>" href="?page=transporter_dashboard">
                                            <i class="fas fa-truck-loading"></i> Transporter Panel
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item text-danger" href="?page=logout" id="logoutLink">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <!-- Auth Buttons -->
                        <div class="d-flex align-items-center gap-2">
                            <a class="nav-link <?php echo $current_page == 'login' ? 'active' : ''; ?>" href="?page=login">
                                <i class="fas fa-sign-in-alt"></i>
                                <span class="d-none d-md-inline">Login</span>
                            </a>
                            <a href="?page=register" class="btn btn-primary">
                                <i class="fas fa-user-plus me-2"></i>
                                <span>Sign Up Free</span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="main-content fade-in">
        <!-- Flash Messages -->
        <div class="container mt-4">
            <?php showFlashMessage(); ?>
        </div>