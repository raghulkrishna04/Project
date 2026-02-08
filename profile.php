<?php
// profile.php
$page_title = 'My Profile - ' . SITE_NAME;

// Check if user is logged in
if (!isLoggedIn()) {
    $_SESSION['error'] = 'Please login to access your profile';
    header('Location: ?page=login');
    exit();
}

include('header.php');

// Get current user data safely
$user = currentUser();
?>

<!-- Hero Section -->
<div class="profile-hero" style="
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 60px 0 40px;
    text-align: center;
    margin-top: -20px;
">
    <div class="container">
        <h1 class="display-5 fw-bold mb-3">
            <i class="fas fa-user-circle"></i> My Profile
        </h1>
        <p class="lead">Manage your account settings and preferences</p>
    </div>
</div>

<div class="container py-5">
    <div class="row">
        <!-- Profile Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center p-4">
                    <div class="profile-avatar mb-4">
                        <div class="user-avatar mx-auto" style="width: 150px; height: 150px; font-size: 3rem; line-height: 150px;">
                            <?php echo getUserInitials(getUserName()); ?>
                        </div>
                    </div>
                    <h4 class="mb-2"><?php echo htmlspecialchars(getUserName()); ?></h4>
                    <p class="text-muted mb-3">
                        <i class="fas fa-envelope me-1"></i> 
                        <?php echo $user && isset($user['email']) ? htmlspecialchars($user['email']) : getUserEmail(); ?>
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <span class="badge bg-primary">Verified</span>
                        <span class="badge bg-success">Active</span>
                    </div>
                    <div class="mt-4">
                        <button class="btn btn-outline-primary w-100" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                            <i class="fas fa-camera me-2"></i> Change Photo
                        </button>
                    </div>
                </div>
            </div>

            <!-- Account Stats -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i> Account Stats</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>Member Since</span>
                        <strong><?php echo date('M Y', strtotime('-6 months')); ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Bookings</span>
                        <strong>12</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Active Bookings</span>
                        <strong>3</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Last Login</span>
                        <strong>Today, <?php echo date('h:i A'); ?></strong>
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-bolt me-2"></i> Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="?page=dashboard" class="btn btn-outline-primary">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a href="?page=mybookings" class="btn btn-outline-success">
                            <i class="fas fa-history me-2"></i> My Bookings
                        </a>
                        <button class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                            <i class="fas fa-key me-2"></i> Change Password
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Profile Details -->
        <div class="col-lg-8">
            <!-- Personal Information -->
            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user-edit me-2"></i> Personal Information</h5>
                </div>
                <div class="card-body p-4">
                    <?php if ($user): ?>
                    <form id="profileForm" action="?page=update_profile" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" class="form-control" name="name" 
                                       value="<?php echo htmlspecialchars($user['name'] ?? getUserName()); ?>" 
                                       required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($user['email'] ?? getUserEmail()); ?>" 
                                       readonly>
                                <small class="text-muted">Contact support to change email</small>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" class="form-control" name="phone" 
                                       value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                                       placeholder="+91 98765 43210">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Account Type</label>
                                <input type="text" class="form-control" 
                                       value="<?php echo ucfirst(getUserType()); ?> Account" 
                                       readonly>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <textarea class="form-control" name="address" rows="3" 
                                      placeholder="Enter your complete address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Company/Organization</label>
                                <input type="text" class="form-control" name="company" 
                                       value="<?php echo htmlspecialchars($user['company'] ?? ''); ?>" 
                                       placeholder="Enter company name if applicable">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">GST Number (Optional)</label>
                                <input type="text" class="form-control" name="gst" 
                                       value="<?php echo htmlspecialchars($user['gst'] ?? ''); ?>" 
                                       placeholder="Enter GST number">
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-3 mt-4">
                            <button type="button" class="btn btn-secondary" onclick="resetForm()">
                                <i class="fas fa-times me-2"></i> Cancel
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i> Save Changes
                            </button>
                        </div>
                    </form>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            User information not available. Please login again.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Account Security -->
            <div class="card shadow-sm">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-shield-alt me-2"></i> Account Security</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-warning rounded-circle p-3 me-3">
                                    <i class="fas fa-key text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Password</h6>
                                    <p class="text-muted small mb-0">Last changed: 2 months ago</p>
                                </div>
                            </div>
                            <button class="btn btn-outline-warning w-100" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                <i class="fas fa-edit me-2"></i> Change Password
                            </button>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-info rounded-circle p-3 me-3">
                                    <i class="fas fa-bell text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Notifications</h6>
                                    <p class="text-muted small mb-0">Manage email & SMS alerts</p>
                                </div>
                            </div>
                            <a href="?page=notifications" class="btn btn-outline-info w-100">
                                <i class="fas fa-cog me-2"></i> Manage
                            </a>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-success rounded-circle p-3 me-3">
                                    <i class="fas fa-mobile-alt text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Two-Factor Auth</h6>
                                    <p class="text-muted small mb-0">Add extra security layer</p>
                                </div>
                            </div>
                            <button class="btn btn-outline-success w-100" data-bs-toggle="modal" data-bs-target="#twoFactorModal">
                                <i class="fas fa-lock me-2"></i> Enable 2FA
                            </button>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-danger rounded-circle p-3 me-3">
                                    <i class="fas fa-trash-alt text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Delete Account</h6>
                                    <p class="text-muted small mb-0">Permanently remove account</p>
                                </div>
                            </div>
                            <button class="btn btn-outline-danger w-100" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                                <i class="fas fa-trash me-2"></i> Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Photo Upload Modal -->
<div class="modal fade" id="uploadPhotoModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Profile Photo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="user-avatar mx-auto mb-3" style="width: 120px; height: 120px; font-size: 2.5rem;">
                        <?php echo getUserInitials(getUserName()); ?>
                    </div>
                </div>
                <form id="uploadPhotoForm" action="?page=upload_photo" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Upload New Photo</label>
                        <input type="file" class="form-control" name="profile_photo" accept="image/*" required>
                        <div class="form-text">Max file size: 2MB. Supported formats: JPG, PNG, GIF</div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="uploadPhotoForm" class="btn btn-primary">Save Photo</button>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Modal -->
<div class="modal fade" id="changePasswordModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="passwordForm" action="?page=change_password" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Current Password *</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password *</label>
                        <input type="password" class="form-control" name="new_password" required>
                        <div class="form-text">Minimum 8 characters with letters and numbers</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password *</label>
                        <input type="password" class="form-control" name="confirm_password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Two-Factor Authentication Modal -->
<div class="modal fade" id="twoFactorModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Two-Factor Authentication</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class="fas fa-shield-alt fa-3x text-success mb-3"></i>
                    <h5>Add Extra Security</h5>
                    <p class="text-muted">Protect your account with two-factor authentication using Google Authenticator</p>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    This feature is coming soon. Stay tuned for updates!
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-success" disabled>Enable 2FA</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Delete Account</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Warning:</strong> This action is irreversible!
                </div>
                <p>Are you sure you want to delete your account? This will:</p>
                <ul>
                    <li>Permanently delete all your data</li>
                    <li>Cancel all active bookings</li>
                    <li>Remove your profile from our system</li>
                    <li>This action cannot be undone</li>
                </ul>
                <div class="mb-3">
                    <label class="form-label">Type "DELETE" to confirm</label>
                    <input type="text" class="form-control" id="deleteConfirm" placeholder="Type DELETE here">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete" disabled>Permanently Delete Account</button>
            </div>
        </div>
    </div>
</div>

<script>
// Profile form submission
document.getElementById('profileForm')?.addEventListener('submit', function(e) {
    // Form validation can be added here
    // For now, let it submit normally
});

// Reset form button
function resetForm() {
    if (confirm('Are you sure you want to discard changes?')) {
        document.getElementById('profileForm').reset();
    }
}

// Photo upload
document.querySelector('#uploadPhotoModal .btn-primary')?.addEventListener('click', function() {
    document.getElementById('uploadPhotoForm').submit();
});

// Password form validation
document.getElementById('passwordForm')?.addEventListener('submit', function(e) {
    const newPass = this.querySelector('input[name="new_password"]').value;
    const confirmPass = this.querySelector('input[name="confirm_password"]').value;
    
    if (newPass !== confirmPass) {
        e.preventDefault();
        alert('New passwords do not match!');
        return false;
    }
    
    if (newPass.length < 8) {
        e.preventDefault();
        alert('Password must be at least 8 characters long!');
        return false;
    }
});

// Delete account confirmation
document.getElementById('deleteConfirm')?.addEventListener('input', function(e) {
    const deleteBtn = document.getElementById('confirmDelete');
    deleteBtn.disabled = e.target.value !== 'DELETE';
});

document.getElementById('confirmDelete')?.addEventListener('click', function() {
    if (confirm('Are you absolutely sure? This cannot be undone!')) {
        // In a real app, this would submit to a delete_account endpoint
        alert('Account deletion requested. This feature requires backend implementation.');
        $('#deleteAccountModal').modal('hide');
    }
});

// Add form submission feedback
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing...';
                submitBtn.disabled = true;
            }
        });
    });
});
</script>

<style>
.profile-hero {
    border-bottom: 4px solid rgba(255, 255, 255, 0.2);
    margin-bottom: 30px;
}

.user-avatar {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}

.profile-avatar {
    position: relative;
    display: inline-block;
}

.profile-avatar:hover::after {
    content: '\f030'; /* Font Awesome camera icon */
    font-family: 'Font Awesome 6 Free';
    font-weight: 900;
    position: absolute;
    bottom: 10px;
    right: 10px;
    width: 35px;
    height: 35px;
    background-color: var(--secondary-color);
    border: 3px solid white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 14px;
    cursor: pointer;
}

.card {
    border-radius: var(--border-radius);
    border: 1px solid rgba(0, 0, 0, 0.08);
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg) !important;
}

.card-header {
    background: linear-gradient(to right, rgba(var(--primary-color-rgb), 0.05), transparent);
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
}

.form-label {
    font-weight: 500;
    color: var(--dark-color);
}

.btn-outline-primary, .btn-outline-success, .btn-outline-warning, 
.btn-outline-info, .btn-outline-danger {
    transition: all 0.2s;
}

.btn-outline-primary:hover { background-color: var(--primary-color); }
.btn-outline-success:hover { background-color: var(--success-color); }
.btn-outline-warning:hover { background-color: var(--warning-color); }
.btn-outline-info:hover { background-color: var(--secondary-color); }
.btn-outline-danger:hover { background-color: var(--danger-color); }

.bg-warning, .bg-info, .bg-success, .bg-danger {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 768px) {
    .profile-hero {
        padding: 40px 0 30px;
    }
    
    .profile-hero h1 {
        font-size: 2rem;
    }
}
</style>

<?php include('footer.php'); ?>