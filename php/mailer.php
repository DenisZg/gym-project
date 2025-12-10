<?php
/**
 * Functii Email/Mailer folosind PHPMailer
 * 
 * Acest fisier gestioneaza functionalitatea de trimitere email
 * Necesita biblioteca PHPMailer - instaleaza prin Composer: composer require phpmailer/phpmailer
 */


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * SMTP Configuration
 * Update these settings with your email provider details
 */
class MailConfig {
    // Gmail SMTP settings (with App Password)
    const SMTP_HOST = 'smtp.gmail.com';
    const SMTP_PORT = 587;
    const SMTP_SECURE = PHPMailer::ENCRYPTION_STARTTLS;
    const SMTP_AUTH = true;
    
    // Your email credentials
    const SMTP_USERNAME = 'your-email@gmail.com';  // Replace with your email
    const SMTP_PASSWORD = 'your-app-password';     // Replace with your app password
    
    // Sender information
    const FROM_EMAIL = 'noreply@fitnessgym.com';
    const FROM_NAME = 'FitnessGym Pro';
    const REPLY_TO_EMAIL = 'contact@fitnessgym.com';
    const REPLY_TO_NAME = 'FitnessGym Support';
    
    // Alternative settings for other providers:
    
    // Outlook/Hotmail
    // const SMTP_HOST = 'smtp-mail.outlook.com';
    // const SMTP_PORT = 587;
    
    // Yahoo
    // const SMTP_HOST = 'smtp.mail.yahoo.com';
    // const SMTP_PORT = 587;
    
    // Mailtrap (for testing)
    // const SMTP_HOST = 'smtp.mailtrap.io';
    // const SMTP_PORT = 2525;
    // const SMTP_USERNAME = 'your-mailtrap-username';
    // const SMTP_PASSWORD = 'your-mailtrap-password';
}

/**
 * Send email using PHPMailer
 * 
 * @param string $to Recipient email
 * @param string $subject Email subject
 * @param string $body Email body (HTML)
 * @param string $toName Recipient name (optional)
 * @param array $attachments Array of file paths to attach (optional)
 * @return array Result array with success status and message
 */
function sendEmail($to, $subject, $body, $toName = '', $attachments = []) {
    // Check if PHPMailer is available
    if (!class_exists('PHPMailer\PHPMailer\PHPMailer')) {
        // Fallback: log email instead of sending
        return logEmailFallback($to, $subject, $body);
    }
    
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host = MailConfig::SMTP_HOST;
        $mail->SMTPAuth = MailConfig::SMTP_AUTH;
        $mail->Username = MailConfig::SMTP_USERNAME;
        $mail->Password = MailConfig::SMTP_PASSWORD;
        $mail->SMTPSecure = MailConfig::SMTP_SECURE;
        $mail->Port = MailConfig::SMTP_PORT;
        
        // Recipients
        $mail->setFrom(MailConfig::FROM_EMAIL, MailConfig::FROM_NAME);
        $mail->addAddress($to, $toName);
        $mail->addReplyTo(MailConfig::REPLY_TO_EMAIL, MailConfig::REPLY_TO_NAME);
        
        // Attachments
        foreach ($attachments as $attachment) {
            if (file_exists($attachment)) {
                $mail->addAttachment($attachment);
            }
        }
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body;
        $mail->AltBody = strip_tags($body); // Plain text version
        
        // Send email
        $mail->send();
        
        return [
            'success' => true,
            'message' => 'Email sent successfully'
        ];
        
    } catch (Exception $e) {
        error_log("Email sending failed: " . $mail->ErrorInfo);
        
        // Fallback: log email instead of failing completely
        return logEmailFallback($to, $subject, $body);
    }
}

/**
 * Send contact form email
 * 
 * @param array $contactData Contact form data
 * @return array Result array
 */
function sendContactFormEmail($contactData) {
    $to = MailConfig::REPLY_TO_EMAIL;
    $subject = 'New Contact Form Submission: ' . sanitize($contactData['subject']);
    
    $body = getContactEmailTemplate([
        'name' => sanitize($contactData['name']),
        'email' => sanitize($contactData['email']),
        'phone' => sanitize($contactData['phone'] ?? ''),
        'subject' => sanitize($contactData['subject']),
        'message' => sanitize($contactData['message']),
        'ip_address' => getClientIpAddress(),
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
        'timestamp' => date('Y-m-d H:i:s')
    ]);
    
    return sendEmail($to, $subject, $body, 'FitnessGym Admin');
}

/**
 * Send welcome email to new users
 * 
 * @param array $userData User data
 * @return array Result array
 */
function sendWelcomeEmail($userData) {
    $to = $userData['email'];
    $toName = $userData['name'];
    $subject = 'Welcome to FitnessGym Pro!';
    
    $body = getWelcomeEmailTemplate([
        'name' => $userData['name'],
        'email' => $userData['email'],
        'login_url' => 'http://localhost/gym-project/public/login.php',
        'dashboard_url' => 'http://localhost/gym-project/public/dashboard.php'
    ]);
    
    return sendEmail($to, $subject, $body, $toName);
}

/**
 * Send membership confirmation email
 * 
 * @param array $userData User data
 * @param array $membershipData Membership data
 * @return array Result array
 */
function sendMembershipConfirmationEmail($userData, $membershipData) {
    $to = $userData['email'];
    $toName = $userData['name'];
    $subject = 'Membership Confirmation - ' . $membershipData['name'];
    
    $body = getMembershipEmailTemplate([
        'user_name' => $userData['name'],
        'membership_name' => $membershipData['name'],
        'start_date' => $membershipData['start_date'],
        'end_date' => $membershipData['end_date'],
        'amount' => $membershipData['price'],
        'dashboard_url' => 'http://localhost/gym-project/public/dashboard.php'
    ]);
    
    return sendEmail($to, $subject, $body, $toName);
}

/**
 * Send password reset email
 * 
 * @param array $userData User data
 * @param string $resetToken Reset token
 * @return array Result array
 */
function sendPasswordResetEmail($userData, $resetToken) {
    $to = $userData['email'];
    $toName = $userData['name'];
    $subject = 'Password Reset Request - FitnessGym Pro';
    
    $resetUrl = 'http://localhost/gym-project/public/reset-password.php?token=' . $resetToken;
    
    $body = getPasswordResetEmailTemplate([
        'name' => $userData['name'],
        'reset_url' => $resetUrl,
        'expiry_time' => '1 hour'
    ]);
    
    return sendEmail($to, $subject, $body, $toName);
}

/**
 * Log email instead of sending (fallback)
 * 
 * @param string $to
 * @param string $subject
 * @param string $body
 * @return array
 */
function logEmailFallback($to, $subject, $body) {
    $logMessage = "EMAIL FALLBACK - To: {$to}, Subject: {$subject}\n" .
                  "Body: " . strip_tags($body) . "\n" .
                  "Timestamp: " . date('Y-m-d H:i:s') . "\n" .
                  str_repeat('-', 50) . "\n";
    
    // Log to file
    $logFile = '../logs/emails.log';
    $logDir = dirname($logFile);
    
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    file_put_contents($logFile, $logMessage, FILE_APPEND | LOCK_EX);
    
    return [
        'success' => true,
        'message' => 'Email logged successfully (PHPMailer not available)'
    ];
}

/**
 * Get contact form email template
 * 
 * @param array $data Template data
 * @return string HTML email template
 */
function getContactEmailTemplate($data) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Contact Form Submission</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #2c5aa0; color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 20px; border: 1px solid #ddd; }
            .footer { background: #333; color: white; padding: 10px; text-align: center; font-size: 12px; }
            .field { margin: 10px 0; }
            .field strong { display: inline-block; width: 120px; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>New Contact Form Submission</h2>
            </div>
            <div class='content'>
                <div class='field'><strong>Name:</strong> {$data['name']}</div>
                <div class='field'><strong>Email:</strong> {$data['email']}</div>
                <div class='field'><strong>Phone:</strong> {$data['phone']}</div>
                <div class='field'><strong>Subject:</strong> {$data['subject']}</div>
                <div class='field'><strong>Message:</strong></div>
                <div style='margin-left: 20px; padding: 10px; border-left: 3px solid #2c5aa0;'>
                    {$data['message']}
                </div>
                <hr>
                <div class='field'><strong>IP Address:</strong> {$data['ip_address']}</div>
                <div class='field'><strong>User Agent:</strong> {$data['user_agent']}</div>
                <div class='field'><strong>Timestamp:</strong> {$data['timestamp']}</div>
            </div>
            <div class='footer'>
                This email was sent from the FitnessGym Pro contact form.
            </div>
        </div>
    </body>
    </html>";
}

/**
 * Get welcome email template
 * 
 * @param array $data Template data
 * @return string HTML email template
 */
function getWelcomeEmailTemplate($data) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Welcome to FitnessGym Pro</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
            .footer { background: #333; color: white; padding: 15px; text-align: center; }
            .btn { display: inline-block; background: #2c5aa0; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 10px 5px; }
            .btn:hover { background: #1e3f73; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>Welcome to FitnessGym Pro!</h1>
                <p>Your fitness journey starts here</p>
            </div>
            <div class='content'>
                <h2>Hello {$data['name']}!</h2>
                <p>Welcome to FitnessGym Pro! We're excited to have you as part of our fitness community.</p>
                
                <p>Your account has been successfully created with the email: <strong>{$data['email']}</strong></p>
                
                <h3>What's Next?</h3>
                <ul>
                    <li>Complete your profile in the member dashboard</li>
                    <li>Choose a membership plan that fits your needs</li>
                    <li>Book your first training session</li>
                    <li>Explore our group fitness classes</li>
                </ul>
                
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='{$data['login_url']}' class='btn'>Login to Your Account</a>
                    <a href='{$data['dashboard_url']}' class='btn'>View Dashboard</a>
                </div>
                
                <p>If you have any questions or need assistance, don't hesitate to contact our support team.</p>
                
                <p>Let's get fit together!</p>
                
                <p><strong>The FitnessGym Pro Team</strong></p>
            </div>
            <div class='footer'>
                <p>FitnessGym Pro | Your Partner in Fitness</p>
                <p>Contact us: contact@fitnessgym.com | +1-555-FIT-NESS</p>
            </div>
        </div>
    </body>
    </html>";
}

/**
 * Get membership confirmation email template
 * 
 * @param array $data Template data
 * @return string HTML email template
 */
function getMembershipEmailTemplate($data) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Membership Confirmation</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white; padding: 30px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
            .footer { background: #333; color: white; padding: 15px; text-align: center; }
            .membership-details { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
            .btn { display: inline-block; background: #28a745; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 10px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h1>🎉 Membership Confirmed!</h1>
                <p>Welcome to the FitnessGym Pro Family</p>
            </div>
            <div class='content'>
                <h2>Congratulations {$data['user_name']}!</h2>
                <p>Your membership has been successfully activated. Get ready to transform your fitness journey!</p>
                
                <div class='membership-details'>
                    <h3>Membership Details</h3>
                    <p><strong>Plan:</strong> {$data['membership_name']}</p>
                    <p><strong>Start Date:</strong> " . formatDate($data['start_date']) . "</p>
                    <p><strong>End Date:</strong> " . formatDate($data['end_date']) . "</p>
                    <p><strong>Amount Paid:</strong> " . formatCurrency($data['amount']) . "</p>
                </div>
                
                <h3>What You Can Do Now:</h3>
                <ul>
                    <li>Access all gym equipment during operating hours</li>
                    <li>Join group fitness classes</li>
                    <li>Book personal training sessions</li>
                    <li>Use locker room facilities</li>
                    <li>Access member-only areas</li>
                </ul>
                
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='{$data['dashboard_url']}' class='btn'>Access Your Dashboard</a>
                </div>
                
                <p><em>Remember to bring a valid ID when visiting the gym.</em></p>
                
                <p>Welcome aboard!</p>
                
                <p><strong>The FitnessGym Pro Team</strong></p>
            </div>
            <div class='footer'>
                <p>FitnessGym Pro | Your Partner in Fitness</p>
            </div>
        </div>
    </body>
    </html>";
}

/**
 * Get password reset email template
 * 
 * @param array $data Template data
 * @return string HTML email template
 */
function getPasswordResetEmailTemplate($data) {
    return "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Password Reset Request</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: #dc3545; color: white; padding: 20px; text-align: center; }
            .content { background: #f9f9f9; padding: 30px; border: 1px solid #ddd; }
            .footer { background: #333; color: white; padding: 15px; text-align: center; }
            .btn { display: inline-block; background: #dc3545; color: white; padding: 12px 30px; text-decoration: none; border-radius: 5px; margin: 20px 0; }
            .warning { background: #fff3cd; border: 1px solid #ffeaa7; padding: 15px; border-radius: 5px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class='container'>
            <div class='header'>
                <h2>Password Reset Request</h2>
            </div>
            <div class='content'>
                <p>Hello {$data['name']},</p>
                
                <p>We received a request to reset your password for your FitnessGym Pro account.</p>
                
                <div style='text-align: center;'>
                    <a href='{$data['reset_url']}' class='btn'>Reset Your Password</a>
                </div>
                
                <div class='warning'>
                    <p><strong>Important:</strong> This password reset link will expire in {$data['expiry_time']}.</p>
                </div>
                
                <p>If you did not request a password reset, please ignore this email. Your password will not be changed.</p>
                
                <p>For security reasons, never share this link with anyone.</p>
                
                <p>If you're having trouble clicking the button, copy and paste the following link into your browser:</p>
                <p><small>{$data['reset_url']}</small></p>
                
                <p>Best regards,<br><strong>The FitnessGym Pro Team</strong></p>
            </div>
            <div class='footer'>
                <p>FitnessGym Pro | Secure Account Management</p>
            </div>
        </div>
    </body>
    </html>";
}

/**
 * Test email configuration
 * 
 * @param string $testEmail Email to send test to
 * @return array Result array
 */
function testEmailConfig($testEmail) {
    $subject = 'FitnessGym Pro - Email Configuration Test';
    $body = "
    <h2>Email Configuration Test</h2>
    <p>If you received this email, your email configuration is working correctly!</p>
    <p>Test sent at: " . date('Y-m-d H:i:s') . "</p>
    ";
    
    return sendEmail($testEmail, $subject, $body, 'Test Recipient');
}
?>