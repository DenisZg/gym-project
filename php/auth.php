<?php
/**
 * Functii de Autentificare
 * 
 * Acest fisier contine toate functiile legate de autentificare
 */

require_once 'db.php';
require_once 'functions.php';

// Porneste sesiunea daca nu este deja pornita
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Register a new user
 * 
 * @param string $name User's full name
 * @param string $email User's email address
 * @param string $password Plain text password
 * @param string $phone User's phone number
 * @param string $address User's address
 * @return array Result array with success status and message
 */
function registerUser($name, $email, $password, $phone = '', $address = '') {
    try {
        // Validate input
        $validation = validateUserData($name, $email, $password, $phone);
        if (!$validation['success']) {
            return $validation;
        }
        
        // Verifica daca email-ul exista deja
        $stmt = executeQuery("SELECT id FROM users WHERE email = ?", [$email]);
        if ($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email address is already registered'];
        }
        
        // Hash-uieste parola
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Insereaza utilizator nou
        $sql = "INSERT INTO users (name, email, password, phone, address, created_at) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = executeQuery($sql, [$name, $email, $hashedPassword, $phone, $address]);
        
        if ($stmt->rowCount() > 0) {
            $userId = getDB()->lastInsertId();
            
            // Logheaza inregistrarea
            logActivity($userId, 'user_registered', 'User registered successfully');
            
            return [
                'success' => true, 
                'message' => 'Registration successful! You can now log in.',
                'user_id' => $userId
            ];
        } else {
            return ['success' => false, 'message' => 'Registration failed. Please try again.'];
        }
        
    } catch (Exception $e) {
        error_log("Registration error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Registration failed due to server error'];
    }
}

/**
 * Authenticate user login
 * 
 * @param string $email User's email
 * @param string $password Plain text password
 * @return array Result array with success status and user data
 */
function loginUser($email, $password) {
    try {
        // Validate input
        if (empty($email) || empty($password)) {
            return ['success' => false, 'message' => 'Email and password are required'];
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Invalid email format'];
        }
        
        // Obtine utilizatorul din baza de date
        $stmt = executeQuery("SELECT id, name, email, password, role, is_active FROM users WHERE email = ?", [$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Verifica daca contul este activ
        if (!$user['is_active']) {
            return ['success' => false, 'message' => 'Account is deactivated. Please contact support.'];
        }
        
        // Verifica parola
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'message' => 'Invalid email or password'];
        }
        
        // Creeaza sesiunea
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['login_time'] = time();
        
        // Actualizeaza ultima logare
        executeQuery("UPDATE users SET updated_at = NOW() WHERE id = ?", [$user['id']]);
        
        // Logheaza login-ul
        logActivity($user['id'], 'user_login', 'User logged in successfully');
        
        return [
            'success' => true, 
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ];
        
    } catch (Exception $e) {
        error_log("Login error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Login failed due to server error'];
    }
}

/**
 * Log out current user
 */
function logoutUser() {
    if (isLoggedIn()) {
        logActivity($_SESSION['user_id'], 'user_logout', 'User logged out');
    }
    
    // Distruge sesiunea
    session_destroy();
    
    // Curata cookie-ul sesiunii
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
}

/**
 * Check if user is logged in
 * 
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if user is admin
 * 
 * @return bool
 */
function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Get current user data
 * 
 * @return array|null
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    try {
        $stmt = executeQuery("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Get current user error: " . $e->getMessage());
        return null;
    }
}

/**
 * Update user profile
 * 
 * @param int $userId User ID
 * @param array $data Updated user data
 * @return array Result array
 */
function updateUserProfile($userId, $data) {
    try {
        // Validate input
        $name = sanitize($data['name'] ?? '');
        $phone = sanitize($data['phone'] ?? '');
        $address = sanitize($data['address'] ?? '');
        $dateOfBirth = sanitize($data['date_of_birth'] ?? '');
        $emergencyContact = sanitize($data['emergency_contact'] ?? '');
        $emergencyPhone = sanitize($data['emergency_phone'] ?? '');
        
        if (empty($name)) {
            return ['success' => false, 'message' => 'Name is required'];
        }
        
        // Actualizeaza profilul utilizatorului
        $sql = "UPDATE users SET name = ?, phone = ?, address = ?, date_of_birth = ?, 
                emergency_contact = ?, emergency_phone = ?, updated_at = NOW() WHERE id = ?";
        $params = [$name, $phone, $address, $dateOfBirth, $emergencyContact, $emergencyPhone, $userId];
        
        $stmt = executeQuery($sql, $params);
        
        if ($stmt->rowCount() > 0) {
            // Actualizeaza datele sesiunii
            $_SESSION['user_name'] = $name;
            
            logActivity($userId, 'profile_updated', 'User profile updated');
            return ['success' => true, 'message' => 'Profile updated successfully'];
        } else {
            return ['success' => false, 'message' => 'No changes were made'];
        }
        
    } catch (Exception $e) {
        error_log("Update profile error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to update profile'];
    }
}

/**
 * Change user password
 * 
 * @param int $userId User ID
 * @param string $currentPassword Current password
 * @param string $newPassword New password
 * @return array Result array
 */
function changePassword($userId, $currentPassword, $newPassword) {
    try {
        // Obtine utilizatorul curent
        $stmt = executeQuery("SELECT password FROM users WHERE id = ?", [$userId]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'User not found'];
        }
        
        // Verify current password
        if (!password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect'];
        }
        
        // Valideaza parola noua
        if (strlen($newPassword) < 6) {
            return ['success' => false, 'message' => 'New password must be at least 6 characters long'];
        }
        
        // Hash new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        // Actualizeaza parola
        $stmt = executeQuery("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?", 
                           [$hashedPassword, $userId]);
        
        if ($stmt->rowCount() > 0) {
            logActivity($userId, 'password_changed', 'Password changed successfully');
            return ['success' => true, 'message' => 'Password changed successfully'];
        } else {
            return ['success' => false, 'message' => 'Failed to change password'];
        }
        
    } catch (Exception $e) {
        error_log("Change password error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Failed to change password'];
    }
}

/**
 * Validate user registration data
 * 
 * @param string $name
 * @param string $email
 * @param string $password
 * @param string $phone
 * @return array
 */
function validateUserData($name, $email, $password, $phone = '') {
    $errors = [];
    
    // Valideaza numele
    if (empty(trim($name))) {
        $errors[] = 'Name is required';
    } elseif (strlen(trim($name)) < 2) {
        $errors[] = 'Name must be at least 2 characters long';
    }
    
    // Valideaza email-ul
    if (empty($email)) {
        $errors[] = 'Email is required';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    
    // Valideaza parola
    if (empty($password)) {
        $errors[] = 'Password is required';
    } elseif (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long';
    }
    
    // Valideaza telefonul (optional)
    if (!empty($phone) && !preg_match('/^[\+]?[1-9][\d]{0,15}$/', $phone)) {
        $errors[] = 'Invalid phone number format';
    }
    
    if (empty($errors)) {
        return ['success' => true];
    } else {
        return ['success' => false, 'message' => implode(', ', $errors)];
    }
}

/**
 * Require user to be logged in
 * Redirects to login page if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /gym-project/public/login.php');
        exit();
    }
}

/**
 * Require admin privileges
 * Redirects to login or dashboard if not admin
 */
function requireAdmin() {
    if (!isLoggedIn()) {
        header('Location: /gym-project/public/login.php');
        exit();
    } elseif (!isAdmin()) {
        header('Location: /gym-project/public/dashboard.php');
        exit();
    }
}

/**
 * Get user's active membership
 * 
 * @param int $userId
 * @return array|null
 */
function getUserActiveMembership($userId) {
    try {
        $sql = "SELECT um.*, m.name as membership_name, m.price, m.features 
                FROM user_memberships um 
                JOIN memberships m ON um.membership_id = m.id 
                WHERE um.user_id = ? AND um.is_active = 1 
                AND um.end_date >= CURDATE() 
                ORDER BY um.end_date DESC LIMIT 1";
        
        $stmt = executeQuery($sql, [$userId]);
        return $stmt->fetch();
    } catch (Exception $e) {
        error_log("Get user membership error: " . $e->getMessage());
        return null;
    }
}

/**
 * Log user activity
 * 
 * @param int $userId
 * @param string $action
 * @param string $description
 */
function logActivity($userId, $action, $description) {
    try {
        // Simple activity logging - you can expand this table as needed
        $sql = "INSERT INTO user_activity (user_id, action, description, created_at) VALUES (?, ?, ?, NOW())";
        // This table doesn't exist in our schema, but you can add it if needed
        // executeQuery($sql, [$userId, $action, $description]);
    } catch (Exception $e) {
        // Silently fail activity logging to not affect main functionality
        error_log("Activity logging error: " . $e->getMessage());
    }
}
?>