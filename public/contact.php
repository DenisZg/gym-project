<?php
/**
 * Contact Page
 */

require_once __DIR__ . '/../php/functions.php';
require_once __DIR__ . '/../php/mailer.php';
require_once __DIR__ . '/../php/auth.php';
require_once 'includes/csrf.php';

$pageTitle = 'Contact Us';
$message = '';
$messageType = '';

// Gestioneaza trimiterea formularului
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $message = 'Invalid request. Please try again.';
        $messageType = 'error';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $subject = sanitize($_POST['subject'] ?? '');
        $messageText = sanitize($_POST['message'] ?? '');
        
        // Validarea
        if (empty($name) || empty($email) || empty($subject) || empty($messageText)) {
            $message = 'Please fill in all required fields.';
            $messageType = 'error';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $message = 'Please enter a valid email address.';
            $messageType = 'error';
        } else {
            // Limitarea ratei
            if (!checkRateLimit('contact_' . getClientIpAddress(), 5, 3600)) {
                $message = 'Too many messages sent. Please try again in 1 hour.';
                $messageType = 'error';
            } else {
                try {
                    // Salveaza mesajul in baza de date
                    $sql = "INSERT INTO messages (name, email, phone, subject, message, ip_address, user_agent, created_at) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
                    $params = [$name, $email, $phone, $subject, $messageText, getClientIpAddress(), $_SERVER['HTTP_USER_AGENT'] ?? ''];
                    executeQuery($sql, $params);
                    
                    // Trimite notificare prin email
                    $emailResult = sendContactFormEmail([
                        'name' => $name,
                        'email' => $email,
                        'phone' => $phone,
                        'subject' => $subject,
                        'message' => $messageText
                    ]);
                    
                    $message = 'Thank you for your message! We will get back to you soon.';
                    $messageType = 'success';
                    
                    // Curata datele formularului la succes
                    if ($messageType === 'success') {
                        $_POST = [];
                    }
                    
                } catch (Exception $e) {
                    error_log("Contact form error: " . $e->getMessage());
                    $message = 'Sorry, there was an error sending your message. Please try again.';
                    $messageType = 'error';
                }
            }
        }
    }
}

include 'includes/header.php';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="header-background">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Contact us">
        <div class="header-overlay"></div>
    </div>
    <div class="container">
        <div class="header-content">
            <h1>Contact Us</h1>
            <p>Get in touch with our team - we're here to help with your fitness journey</p>
            <nav class="breadcrumb">
                <a href="index.php">Home</a>
                <span>/</span>
                <span>Contact</span>
            </nav>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section">
    <div class="container">
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType === 'success' ? 'success' : 'danger'; ?>" data-aos="fade-up">
                <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo esc($message); ?>
            </div>
        <?php endif; ?>
        
        <div class="contact-grid">
            <!-- Contact Information -->
            <div class="contact-info" data-aos="fade-right">
                <h2>Get In Touch</h2>
                <p>Ready to start your fitness journey? Have questions about our services? We'd love to hear from you!</p>
                
                <div class="contact-details">
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-content">
                            <h3>Visit Us</h3>
                            <p>123 Fitness Street<br>Workout City, FC 12345<br>United States</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-content">
                            <h3>Call Us</h3>
                            <p>Main: +1-555-FIT-NESS<br>Support: +1-555-348-6377</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-content">
                            <h3>Email Us</h3>
                            <p>info@fitnessgym.com<br>support@fitnessgym.com</p>
                        </div>
                    </div>
                    
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-content">
                            <h3>Hours</h3>
                            <p>Mon-Sun: 5:00 AM - 11:00 PM<br>24/7 for VIP Members</p>
                        </div>
                    </div>
                </div>
                
                <div class="social-links">
                    <h3>Follow Us</h3>
                    <div class="social-grid">
                        <a href="#" class="social-link facebook" aria-label="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="social-link instagram" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link twitter" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link youtube" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-container" data-aos="fade-left">
                <div class="form-header">
                    <h2>Send Us a Message</h2>
                    <p>Fill out the form below and we'll get back to you as soon as possible.</p>
                </div>
                
                <form method="POST" class="contact-form" id="contactForm">
                    <?php echo getCSRFTokenField(); ?>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <div class="input-group">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" value="<?php echo esc($_POST['name'] ?? ''); ?>" placeholder="Enter your full name" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <div class="input-group">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" value="<?php echo esc($_POST['email'] ?? ''); ?>" placeholder="Enter your email address" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <div class="input-group">
                                <i class="fas fa-phone"></i>
                                <input type="tel" id="phone" name="phone" value="<?php echo esc($_POST['phone'] ?? ''); ?>" placeholder="Enter your phone number">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <div class="input-group">
                                <i class="fas fa-tag"></i>
                                <select id="subject" name="subject" required>
                                    <option value="">Choose a subject...</option>
                                    <option value="General Inquiry" <?php echo ($_POST['subject'] ?? '') === 'General Inquiry' ? 'selected' : ''; ?>>General Inquiry</option>
                                    <option value="Membership Information" <?php echo ($_POST['subject'] ?? '') === 'Membership Information' ? 'selected' : ''; ?>>Membership Information</option>
                                    <option value="Personal Training" <?php echo ($_POST['subject'] ?? '') === 'Personal Training' ? 'selected' : ''; ?>>Personal Training</option>
                                    <option value="Group Classes" <?php echo ($_POST['subject'] ?? '') === 'Group Classes' ? 'selected' : ''; ?>>Group Classes</option>
                                    <option value="Facility Tour" <?php echo ($_POST['subject'] ?? '') === 'Facility Tour' ? 'selected' : ''; ?>>Facility Tour</option>
                                    <option value="Technical Support" <?php echo ($_POST['subject'] ?? '') === 'Technical Support' ? 'selected' : ''; ?>>Technical Support</option>
                                    <option value="Feedback" <?php echo ($_POST['subject'] ?? '') === 'Feedback' ? 'selected' : ''; ?>>Feedback</option>
                                    <option value="Other" <?php echo ($_POST['subject'] ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <div class="input-group">
                            <i class="fas fa-comment"></i>
                            <textarea id="message" name="message" rows="6" placeholder="Tell us how we can help you..." required><?php echo esc($_POST['message'] ?? ''); ?></textarea>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="newsletter" <?php echo isset($_POST['newsletter']) ? 'checked' : ''; ?>>
                            <span class="checkmark"></span>
                            Subscribe to our newsletter for fitness tips and updates
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i>
                        Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <h2>Frequently Asked Questions</h2>
            <p>Quick answers to common questions about our gym and services</p>
        </div>
        
        <div class="faq-grid">
            <div class="faq-item" data-aos="fade-up" data-aos-delay="100">
                <h3>What are your operating hours?</h3>
                <p>We're open Monday through Sunday from 5:00 AM to 11:00 PM. VIP members enjoy 24/7 access to our facilities.</p>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="200">
                <h3>Do you offer free trials?</h3>
                <p>Yes! We offer a complimentary 1-day trial for new members. Contact us to schedule your visit and tour our facilities.</p>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="300">
                <h3>What equipment do you have?</h3>
                <p>Our facility features state-of-the-art cardio equipment, free weights, resistance machines, functional training areas, and specialized spaces for group classes.</p>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="400">
                <h3>Can I freeze my membership?</h3>
                <p>Yes, we offer membership freeze options for extended travel, medical reasons, or other circumstances. Contact our member services team for details.</p>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="500">
                <h3>Do you provide personal training?</h3>
                <p>Absolutely! Our certified personal trainers offer one-on-one sessions, small group training, and customized workout plans to help you reach your goals.</p>
            </div>
            
            <div class="faq-item" data-aos="fade-up" data-aos-delay="600">
                <h3>What should I bring to my first visit?</h3>
                <p>Bring comfortable workout clothes, athletic shoes, a water bottle, and a valid ID. We provide towels and basic amenities.</p>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const contactForm = document.getElementById('contactForm');
    
    // Initializare AOS (simplificata)
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    document.querySelectorAll('[data-aos]').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(50px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
    
    // Gestionarea trimiterii formularului
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
            submitBtn.disabled = true;
            
            // Reactiveaza butonul dupa intarziere daca formularul esueaza
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 5000);
        });
    }
    
    // Ascunde automat alertele dupa 5 secunde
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

<?php include 'includes/footer.php'; ?>