<?php
/**
 * Functii Utilitare
 * 
 * Acest fisier contine functii utilitare generale folosite in toata aplicatia
 */

/**
 * Curata input-ul utilizatorului pentru a preveni atacurile XSS
 * 
 * @param string $data Datele de intrare
 * @return string Date curatate
 */
function sanitize($data) {
    if (is_array($data)) {
        return array_map('sanitize', $data);
    }
    
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Escapeaza output-ul pentru randarea sigura HTML
 * 
 * @param string $data
 * @return string
 */
function esc($data) {
    if (is_null($data)) {
        return '';
    }
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

/**
 * Format currency amount
 * 
 * @param float $amount
 * @param string $currency
 * @return string
 */
function formatCurrency($amount, $currency = '$') {
    return $currency . number_format($amount, 2);
}

/**
 * Format date for display
 * 
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'M j, Y') {
    if (empty($date) || $date === '0000-00-00') {
        return 'N/A';
    }
    
    return date($format, strtotime($date));
}

/**
 * Format datetime for display
 * 
 * @param string $datetime
 * @param string $format
 * @return string
 */
function formatDateTime($datetime, $format = 'M j, Y g:i A') {
    if (empty($datetime)) {
        return 'N/A';
    }
    
    return date($format, strtotime($datetime));
}

/**
 * Calculate days between two dates
 * 
 * @param string $startDate
 * @param string $endDate
 * @return int
 */
function daysBetween($startDate, $endDate) {
    $start = new DateTime($startDate);
    $end = new DateTime($endDate);
    $diff = $start->diff($end);
    return $diff->days;
}

/**
 * Get days remaining until expiry
 * 
 * @param string $expiryDate
 * @return int Positive number for days remaining, negative for expired
 */
function daysRemaining($expiryDate) {
    $today = new DateTime();
    $expiry = new DateTime($expiryDate);
    $diff = $today->diff($expiry);
    
    if ($today > $expiry) {
        return -$diff->days; // Expired
    }
    
    return $diff->days;
}

/**
 * Generate random string
 * 
 * @param int $length
 * @return string
 */
function generateRandomString($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Validate uploaded file
 * 
 * @param array $file $_FILES array element
 * @param array $allowedTypes Array of allowed MIME types
 * @param int $maxSize Maximum file size in bytes
 * @return array Result array with success status and message
 */
function validateUploadedFile($file, $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'], $maxSize = 3145728) {
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        return ['success' => false, 'message' => 'No file was uploaded'];
    }
    
    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        switch ($file['error']) {
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['success' => false, 'message' => 'File is too large'];
            case UPLOAD_ERR_PARTIAL:
                return ['success' => false, 'message' => 'File was only partially uploaded'];
            case UPLOAD_ERR_NO_FILE:
                return ['success' => false, 'message' => 'No file was uploaded'];
            default:
                return ['success' => false, 'message' => 'File upload error'];
        }
    }
    
    // Check file size
    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'File is too large. Maximum size is ' . formatBytes($maxSize)];
    }
    
    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Invalid file type. Only images are allowed.'];
    }
    
    // Additional security check for images
    if (strpos($mimeType, 'image/') === 0) {
        $imageInfo = getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            return ['success' => false, 'message' => 'Invalid image file'];
        }
    }
    
    return [
        'success' => true, 
        'mime_type' => $mimeType,
        'size' => $file['size'],
        'dimensions' => $imageInfo ?? null
    ];
}

/**
 * Upload file to specified directory
 * 
 * @param array $file $_FILES array element
 * @param string $uploadDir Upload directory path
 * @param string $fileName Optional custom filename
 * @return array Result array with success status and file info
 */
function uploadFile($file, $uploadDir, $fileName = null) {
    // Validate file first
    $validation = validateUploadedFile($file);
    if (!$validation['success']) {
        return $validation;
    }
    
    // Create upload directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            return ['success' => false, 'message' => 'Failed to create upload directory'];
        }
    }
    
    // Generate unique filename if not provided
    if ($fileName === null) {
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $fileName = generateRandomString(20) . '.' . $extension;
    }
    
    // Sanitize filename
    $fileName = preg_replace('/[^a-zA-Z0-9._-]/', '', $fileName);
    $filePath = $uploadDir . '/' . $fileName;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $filePath)) {
        return [
            'success' => true,
            'filename' => $fileName,
            'filepath' => $filePath,
            'size' => $file['size'],
            'mime_type' => $validation['mime_type']
        ];
    } else {
        return ['success' => false, 'message' => 'Failed to save uploaded file'];
    }
}

/**
 * Format bytes into human readable format
 * 
 * @param int $size Size in bytes
 * @return string
 */
function formatBytes($size) {
    $units = ['B', 'KB', 'MB', 'GB'];
    $unitIndex = 0;
    
    while ($size >= 1024 && $unitIndex < count($units) - 1) {
        $size /= 1024;
        $unitIndex++;
    }
    
    return round($size, 2) . ' ' . $units[$unitIndex];
}

/**
 * Generate pagination HTML
 * 
 * @param int $currentPage Current page number
 * @param int $totalPages Total number of pages
 * @param string $baseUrl Base URL for pagination links
 * @return string HTML pagination
 */
function generatePagination($currentPage, $totalPages, $baseUrl) {
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<nav aria-label="Pagination"><ul class="pagination">';
    
    // Previous button
    if ($currentPage > 1) {
        $prevPage = $currentPage - 1;
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $prevPage . '">Previous</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
    }
    
    // Page numbers
    $startPage = max(1, $currentPage - 2);
    $endPage = min($totalPages, $currentPage + 2);
    
    if ($startPage > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=1">1</a></li>';
        if ($startPage > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for ($i = $startPage; $i <= $endPage; $i++) {
        if ($i == $currentPage) {
            $html .= '<li class="page-item active"><span class="page-link">' . $i . '</span></li>';
        } else {
            $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $i . '">' . $i . '</a></li>';
        }
    }
    
    if ($endPage < $totalPages) {
        if ($endPage < $totalPages - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $totalPages . '">' . $totalPages . '</a></li>';
    }
    
    // Next button
    if ($currentPage < $totalPages) {
        $nextPage = $currentPage + 1;
        $html .= '<li class="page-item"><a class="page-link" href="' . $baseUrl . '?page=' . $nextPage . '">Next</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Next</span></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}

/**
 * Send JSON response
 * 
 * @param array $data Response data
 * @param int $statusCode HTTP status code
 */
function sendJsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit();
}

/**
 * Redirect to URL
 * 
 * @param string $url
 * @param int $statusCode
 */
function redirect($url, $statusCode = 302) {
    header("Location: $url", true, $statusCode);
    exit();
}

/**
 * Get client IP address
 * 
 * @return string
 */
function getClientIpAddress() {
    $ipKeys = ['HTTP_CF_CONNECTING_IP', 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
    
    foreach ($ipKeys as $key) {
        if (isset($_SERVER[$key]) && !empty($_SERVER[$key])) {
            $ips = explode(',', $_SERVER[$key]);
            $ip = trim($ips[0]);
            
            if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return $ip;
            }
        }
    }
    
    return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
}

/**
 * Generate breadcrumb navigation
 * 
 * @param array $items Array of ['title' => 'Title', 'url' => 'URL'] items
 * @return string HTML breadcrumb
 */
function generateBreadcrumb($items) {
    if (empty($items)) {
        return '';
    }
    
    $html = '<nav aria-label="breadcrumb"><ol class="breadcrumb">';
    
    $lastIndex = count($items) - 1;
    
    foreach ($items as $index => $item) {
        if ($index === $lastIndex) {
            // Last item (current page)
            $html .= '<li class="breadcrumb-item active" aria-current="page">' . esc($item['title']) . '</li>';
        } else {
            // Clickable items
            $html .= '<li class="breadcrumb-item"><a href="' . esc($item['url']) . '">' . esc($item['title']) . '</a></li>';
        }
    }
    
    $html .= '</ol></nav>';
    
    return $html;
}

/**
 * Truncate text to specified length
 * 
 * @param string $text
 * @param int $length
 * @param string $suffix
 * @return string
 */
function truncateText($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    
    return substr($text, 0, $length) . $suffix;
}

/**
 * Generate slug from text
 * 
 * @param string $text
 * @return string
 */
function generateSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Check if request is AJAX
 * 
 * @return bool
 */
function isAjaxRequest() {
    return isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
           strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

/**
 * Rate limiting check
 * 
 * @param string $key Unique identifier for the action
 * @param int $maxAttempts Maximum number of attempts
 * @param int $timeWindow Time window in seconds
 * @return bool True if action is allowed, false if rate limited
 */
function checkRateLimit($key, $maxAttempts = 5, $timeWindow = 300) {
    session_start();
    
    $rateLimitKey = "rate_limit_{$key}";
    $now = time();
    
    if (!isset($_SESSION[$rateLimitKey])) {
        $_SESSION[$rateLimitKey] = ['attempts' => 0, 'first_attempt' => $now];
    }
    
    $rateLimitData = $_SESSION[$rateLimitKey];
    
    // Reset if time window has passed
    if ($now - $rateLimitData['first_attempt'] > $timeWindow) {
        $_SESSION[$rateLimitKey] = ['attempts' => 1, 'first_attempt' => $now];
        return true;
    }
    
    // Check if limit exceeded
    if ($rateLimitData['attempts'] >= $maxAttempts) {
        return false;
    }
    
    // Increment attempts
    $_SESSION[$rateLimitKey]['attempts']++;
    return true;
}

/**
 * Get membership status badge HTML
 * 
 * @param array $membership
 * @return string
 */
function getMembershipStatusBadge($membership) {
    if (!$membership) {
        return '<span class="badge badge-secondary">No Active Membership</span>';
    }
    
    $daysLeft = daysRemaining($membership['end_date']);
    
    if ($daysLeft < 0) {
        return '<span class="badge badge-danger">Expired</span>';
    } elseif ($daysLeft <= 7) {
        return '<span class="badge badge-warning">Expires Soon</span>';
    } else {
        return '<span class="badge badge-success">Active</span>';
    }
}

/**
 * Get alert HTML
 * 
 * @param string $type (success, error, warning, info)
 * @param string $message
 * @param bool $dismissible
 * @return string
 */
function getAlert($type, $message, $dismissible = true) {
    $alertClass = 'alert-info';
    
    switch ($type) {
        case 'success':
            $alertClass = 'alert-success';
            break;
        case 'error':
        case 'danger':
            $alertClass = 'alert-danger';
            break;
        case 'warning':
            $alertClass = 'alert-warning';
            break;
    }
    
    $dismissBtn = $dismissible ? '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' : '';
    
    return "<div class=\"alert {$alertClass} " . ($dismissible ? 'alert-dismissible' : '') . "\" role=\"alert\">
                {$message}
                {$dismissBtn}
            </div>";
}
?>