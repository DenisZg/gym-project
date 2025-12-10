<?php
/**
 * User Registration Page
 */

require_once __DIR__ . '/../php/auth.php';
require_once __DIR__ . '/../php/functions.php';
require_once __DIR__ . '/../php/mailer.php';
require_once 'includes/csrf.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$pageTitle = 'Create Account';
$error = '';
$success = '';

// Obtine planul de abonament selectat daca este furnizat
$selectedPlan = null;
if (isset($_GET['plan'])) {
    try {
        $planId = (int)$_GET['plan'];
        $stmt = executeQuery("SELECT * FROM memberships WHERE id = ? AND is_active = 1", [$planId]);
        $selectedPlan = $stmt->fetch();
    } catch (Exception $e) {
        error_log("Error fetching membership plan: " . $e->getMessage());
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        $address = sanitize($_POST['address'] ?? '');
        $terms = isset($_POST['terms']);
        
        // Validation
        if (empty($name) || empty($email) || empty($password)) {
            $error = 'Please fill in all required fields.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } elseif (!$terms) {
            $error = 'You must agree to the Terms of Service and Privacy Policy.';
        } else {
            // Rate limiting
            if (!checkRateLimit('register_' . getClientIpAddress(), 3, 3600)) {
                $error = 'Too many registration attempts. Please try again in 1 hour.';
            } else {
                $result = registerUser($name, $email, $password, $phone, $address);
                
                if ($result['success']) {
                    // Send welcome email
                    sendWelcomeEmail([
                        'name' => $name,
                        'email' => $email
                    ]);
                    
                    // If a membership plan was selected, store it in session for after login
                    if ($selectedPlan) {
                        session_start();
                        $_SESSION['selected_membership'] = $selectedPlan['id'];
                    }
                    
                    $success = 'Account created successfully! Please log in to continue.';
                } else {
                    $error = $result['message'];
                }
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="auth-page">
    <div class="auth-container">
        <div class="auth-content">
            <!-- Left Side - Branding -->
            <div class="auth-brand">
                <div class="brand-content">
                    <h1 class="brand-title">
                        <i class="fas fa-dumbbell"></i>
                        Join <span class="text-gradient">FitnessGym Pro</span><br>
                        Today
                    </h1>
                    <p class="brand-subtitle">
                        Start your fitness transformation with expert guidance, state-of-the-art equipment, 
                        and a supportive community.
                    </p>
                    <?php if ($selectedPlan): ?>
                    <div class="selected-plan">
                        <h3><i class="fas fa-crown"></i> Selected Plan</h3>
                        <div class="plan-info">
                            <h4><?php echo esc($selectedPlan['name']); ?></h4>
                            <div class="plan-price">
                                <span class="currency">$</span>
                                <span class="amount"><?php echo number_format($selectedPlan['price'], 0); ?></span>
                                <span class="period">/<?php echo $selectedPlan['duration_days'] <= 31 ? 'month' : 'year'; ?></span>
                            </div>
                            <p><?php echo esc($selectedPlan['description']); ?></p>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="brand-features">
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Free Trial Available</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Expert Personal Trainers</span>
                        </div>
                        <div class="feature-item">
                            <i class="fas fa-check-circle"></i>
                            <span>Modern Equipment</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Registration Form -->
            <div class="auth-form-section">
                <div class="auth-form-container">
                    <div class="auth-header">
                        <h2>Create Your Account</h2>
                        <p>Join thousands of members on their fitness journey</p>
                    </div>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo esc($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <?php echo esc($success); ?>
                            <a href="login.php" class="btn btn-primary btn-sm">Login Now</a>
                        </div>
                    <?php else: ?>
                    
                    <form method="POST" class="auth-form" id="registerForm">
                        <?php echo getCSRFTokenField(); ?>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <div class="input-group">
                                    <i class="fas fa-user"></i>
                                    <input type="text" id="name" name="name" 
                                           value="<?php echo esc($_POST['name'] ?? ''); ?>" 
                                           placeholder="Enter your full name" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <div class="input-group">
                                    <i class="fas fa-envelope"></i>
                                    <input type="email" id="email" name="email" 
                                           value="<?php echo esc($_POST['email'] ?? ''); ?>" 
                                           placeholder="Enter your email address" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <div class="input-group">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel" id="phone" name="phone" 
                                           value="<?php echo esc($_POST['phone'] ?? ''); ?>" 
                                           placeholder="Enter your phone number">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="address">Address</label>
                                <div class="input-group">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <input type="text" id="address" name="address" 
                                           value="<?php echo esc($_POST['address'] ?? ''); ?>" 
                                           placeholder="Enter your address">
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="password">Password *</label>
                                <div class="input-group">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" id="password" name="password" 
                                           placeholder="Create a password" required>
                                    <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="password-requirements">
                                    <small>Password must be at least 6 characters long</small>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password *</label>
                                <div class="input-group">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" id="confirm_password" name="confirm_password" 
                                           placeholder="Confirm your password" required>
                                    <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="terms" required>
                                <span class="checkmark"></span>
                                I agree to the <a href="terms.php" target="_blank">Terms of Service</a> 
                                and <a href="privacy.php" target="_blank">Privacy Policy</a>
                            </label>
                        </div>
                        
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="newsletter" <?php echo isset($_POST['newsletter']) ? 'checked' : ''; ?>>
                                <span class="checkmark"></span>
                                Subscribe to our newsletter for fitness tips and updates
                            </label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-user-plus"></i>
                            Create Account
                        </button>
                    </form>
                    
                    <div class="auth-divider">
                        <span>or</span>
                    </div>
                    
                    <div class="social-login">
                        <button class="btn btn-social btn-google" disabled>
                            <i class="fab fa-google"></i>
                            Sign up with Google
                        </button>
                        <button class="btn btn-social btn-facebook" disabled>
                            <i class="fab fa-facebook"></i>
                            Sign up with Facebook
                        </button>
                    </div>
                    
                    <?php endif; ?>
                    
                    <div class="auth-footer">
                        <p>Already have an account? <a href="login.php" class="link">Sign In</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const registerForm = document.getElementById('registerForm');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    
    if (registerForm) {
        // Form submission
        registerForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating Account...';
            submitBtn.disabled = true;
            
            // Re-enable button after a short delay if form submission fails
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 5000);
        });
        
        // Password confirmation validation
        function validatePasswords() {
            const password = passwordInput.value;
            const confirmPassword = confirmPasswordInput.value;
            
            if (password && confirmPassword && password !== confirmPassword) {
                confirmPasswordInput.setCustomValidity('Passwords do not match');
            } else {
                confirmPasswordInput.setCustomValidity('');
            }
        }
        
        passwordInput.addEventListener('input', validatePasswords);
        confirmPasswordInput.addEventListener('input', validatePasswords);
        
        // Password strength indicator
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const requirements = document.querySelector('.password-requirements small');
            
            if (password.length >= 6) {
                requirements.style.color = 'var(--success-color)';
                requirements.innerHTML = '<i class="fas fa-check"></i> Password meets requirements';
            } else {
                requirements.style.color = 'var(--text-muted)';
                requirements.innerHTML = 'Password must be at least 6 characters long';
            }
        });
    }
});

function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    const toggle = input.parentElement.querySelector('.password-toggle i');
    
    if (input.type === 'password') {
        input.type = 'text';
        toggle.className = 'fas fa-eye-slash';
    } else {
        input.type = 'password';
        toggle.className = 'fas fa-eye';
    }
}
</script>

<?php include 'includes/footer.php'; ?>