<?php
/**
 * User Dashboard Page
 */

// Start output buffering to prevent header issues
ob_start();

require_once __DIR__ . '/../php/auth.php';
require_once __DIR__ . '/../php/functions.php';
require_once 'includes/csrf.php';

// Require login
requireLogin();

$pageTitle = 'Dashboard';
$user = getCurrentUser();
$activeMembership = getUserActiveMembership($_SESSION['user_id']);

// Gestioneaza actualizarea profilului
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request. Please try again.';
        $messageType = 'error';
    } else {
        if ($_POST['action'] === 'update_profile') {
            $result = updateUserProfile($_SESSION['user_id'], $_POST);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'error';
            
            if ($result['success']) {
                $user = getCurrentUser(); // Refresh user data
            }
        }
    }
}

// Obtine statusul abonamentului
$membershipStatus = 'No Active Membership';
$membershipExpiry = null;
$daysRemaining = 0;

if ($activeMembership) {
    $daysRemaining = daysRemaining($activeMembership['end_date']);
    if ($daysRemaining > 0) {
        $membershipStatus = 'Active';
        $membershipExpiry = $activeMembership['end_date'];
    } else {
        $membershipStatus = 'Expired';
        $membershipExpiry = $activeMembership['end_date'];
    }
}

include 'includes/header.php';
?>

<div class="dashboard-page">
    <div class="container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <div class="user-welcome">
                <h1>Welcome back, <?php echo esc($user['name']); ?>!</h1>
                <p>Track your progress and manage your fitness journey</p>
            </div>
            <div class="dashboard-actions">
                <a href="contact.php" class="btn btn-outline-primary">
                    <i class="fas fa-calendar-check"></i> Book Session
                </a>
                <a href="gallery.php" class="btn btn-primary">
                    <i class="fas fa-images"></i> View Gallery
                </a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?>">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo esc($message); ?>
            </div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <!-- Membership Status Card -->
            <div class="dashboard-card membership-card">
                <div class="card-header">
                    <h3><i class="fas fa-crown"></i> Membership Status</h3>
                    <?php echo getMembershipStatusBadge($activeMembership); ?>
                </div>
                <div class="card-content">
                    <?php if ($activeMembership): ?>
                        <div class="membership-info">
                            <h4><?php echo esc($activeMembership['membership_name']); ?></h4>
                            <div class="membership-details">
                                <div class="detail-item">
                                    <span class="label">Start Date:</span>
                                    <span class="value"><?php echo formatDate($activeMembership['start_date']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="label">End Date:</span>
                                    <span class="value"><?php echo formatDate($activeMembership['end_date']); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="label">Days Remaining:</span>
                                    <span class="value <?php echo $daysRemaining <= 7 ? 'text-warning' : ''; ?>">
                                        <?php echo $daysRemaining > 0 ? $daysRemaining . ' days' : 'Expired'; ?>
                                    </span>
                                </div>
                            </div>
                            
                            <?php if ($daysRemaining <= 30 && $daysRemaining > 0): ?>
                                <div class="renewal-prompt">
                                    <p><i class="fas fa-info-circle"></i> Your membership expires soon!</p>
                                    <a href="contact.php" class="btn btn-primary btn-sm">Renew Now</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-membership">
                            <i class="fas fa-plus-circle"></i>
                            <h4>No Active Membership</h4>
                            <p>Choose a membership plan to get started with your fitness journey.</p>
                            <a href="index.php#membership" class="btn btn-primary">View Plans</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="dashboard-card stats-card">
                <div class="card-header">
                    <h3><i class="fas fa-chart-line"></i> Quick Stats</h3>
                </div>
                <div class="card-content">
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-calendar"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-number">
                                    <?php echo $user['created_at'] ? daysBetween($user['created_at'], date('Y-m-d')) : 0; ?>
                                </span>
                                <span class="stat-label">Days Member</span>
                            </div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-dumbbell"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-number">0</span>
                                <span class="stat-label">Workouts</span>
                            </div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-number">0</span>
                                <span class="stat-label">Hours Trained</span>
                            </div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-icon">
                                <i class="fas fa-trophy"></i>
                            </div>
                            <div class="stat-info">
                                <span class="stat-number">0</span>
                                <span class="stat-label">Goals Achieved</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Information -->
            <div class="dashboard-card profile-card">
                <div class="card-header">
                    <h3><i class="fas fa-user"></i> Profile Information</h3>
                    <button class="btn btn-outline-primary btn-sm" onclick="toggleProfileEdit()">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                </div>
                <div class="card-content">
                    <!-- Profile View Mode -->
                    <div id="profileView" class="profile-view">
                        <div class="profile-avatar">
                            <img src="<?php echo $user['profile_image'] ? '/gym-project/public/assets/images/uploads/profiles/' . esc($user['profile_image']) : 'https://ui-avatars.com/api/?name=' . urlencode($user['name']) . '&background=2c5aa0&color=fff&size=100'; ?>" 
                                 alt="Profile Picture">
                        </div>
                        <div class="profile-details">
                            <div class="detail-row">
                                <span class="label">Name:</span>
                                <span class="value"><?php echo esc($user['name']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Email:</span>
                                <span class="value"><?php echo esc($user['email']); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Phone:</span>
                                <span class="value"><?php echo esc($user['phone'] ?: 'Not provided'); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Address:</span>
                                <span class="value"><?php echo esc($user['address'] ?: 'Not provided'); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="label">Member Since:</span>
                                <span class="value"><?php echo formatDate($user['created_at']); ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Edit Mode -->
                    <div id="profileEdit" class="profile-edit" style="display: none;">
                        <form method="POST" class="profile-form">
                            <?php echo getCSRFTokenField(); ?>
                            <input type="hidden" name="action" value="update_profile">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="name">Full Name</label>
                                    <input type="text" id="name" name="name" value="<?php echo esc($user['name']); ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number</label>
                                    <input type="tel" id="phone" name="phone" value="<?php echo esc($user['phone']); ?>">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="address">Address</label>
                                <textarea id="address" name="address" rows="3"><?php echo esc($user['address']); ?></textarea>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="date_of_birth">Date of Birth</label>
                                    <input type="date" id="date_of_birth" name="date_of_birth" value="<?php echo esc($user['date_of_birth']); ?>">
                                </div>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="emergency_contact">Emergency Contact</label>
                                    <input type="text" id="emergency_contact" name="emergency_contact" value="<?php echo esc($user['emergency_contact']); ?>">
                                </div>
                                <div class="form-group">
                                    <label for="emergency_phone">Emergency Phone</label>
                                    <input type="tel" id="emergency_phone" name="emergency_phone" value="<?php echo esc($user['emergency_phone']); ?>">
                                </div>
                            </div>
                            
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                                <button type="button" class="btn btn-secondary" onclick="cancelProfileEdit()">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="dashboard-card activity-card">
                <div class="card-header">
                    <h3><i class="fas fa-history"></i> Recent Activity</h3>
                    <a href="#" class="link">View All</a>
                </div>
                <div class="card-content">
                    <div class="activity-list">
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="activity-content">
                                <h4>Account Created</h4>
                                <p>Welcome to FitnessGym Pro!</p>
                                <span class="activity-time"><?php echo formatDateTime($user['created_at']); ?></span>
                            </div>
                        </div>
                        
                        <?php if ($activeMembership): ?>
                        <div class="activity-item">
                            <div class="activity-icon">
                                <i class="fas fa-crown"></i>
                            </div>
                            <div class="activity-content">
                                <h4>Membership Activated</h4>
                                <p><?php echo esc($activeMembership['membership_name']); ?> membership started</p>
                                <span class="activity-time"><?php echo formatDateTime($activeMembership['created_at']); ?></span>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <div class="activity-placeholder">
                            <i class="fas fa-info-circle"></i>
                            <p>Your workout and training activity will appear here once you start using our facilities.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="dashboard-card actions-card">
                <div class="card-header">
                    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                </div>
                <div class="card-content">
                    <div class="actions-grid">
                        <a href="trainers.php" class="action-item">
                            <i class="fas fa-users"></i>
                            <span>Find a Trainer</span>
                        </a>
                        <a href="contact.php" class="action-item">
                            <i class="fas fa-calendar-plus"></i>
                            <span>Book Session</span>
                        </a>
                        <a href="gallery.php" class="action-item">
                            <i class="fas fa-images"></i>
                            <span>View Gallery</span>
                        </a>
                        <a href="testimonials.php" class="action-item">
                            <i class="fas fa-star"></i>
                            <span>Leave Review</span>
                        </a>
                        <a href="contact.php" class="action-item">
                            <i class="fas fa-question-circle"></i>
                            <span>Get Support</span>
                        </a>
                        <a href="index.php#membership" class="action-item">
                            <i class="fas fa-upgrade"></i>
                            <span>Upgrade Plan</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleProfileEdit() {
    const profileView = document.getElementById('profileView');
    const profileEdit = document.getElementById('profileEdit');
    
    profileView.style.display = 'none';
    profileEdit.style.display = 'block';
}

function cancelProfileEdit() {
    const profileView = document.getElementById('profileView');
    const profileEdit = document.getElementById('profileEdit');
    
    profileView.style.display = 'block';
    profileEdit.style.display = 'none';
}

// Auto-hide success/error messages
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
});
</script>

<?php 
// Flush output buffer
ob_end_flush();
include 'includes/footer.php'; 
?>