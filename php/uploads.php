<?php
/**
 * Gestionar Upload Fisiere
 * 
 * Acest fisier gestioneaza upload-urile de fisiere cu validare de securitate
 */

require_once 'functions.php';

/**
 * Handle trainer image upload
 * 
 * @param array $file $_FILES array element
 * @return array Result array with success status and file info
 */
function uploadTrainerImage($file) {
    $uploadDir = '../public/assets/images/uploads/trainers';
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    return uploadFile($file, $uploadDir);
}

/**
 * Handle gallery image upload
 * 
 * @param array $file $_FILES array element
 * @return array Result array with success status and file info
 */
function uploadGalleryImage($file) {
    $uploadDir = '../public/assets/images/uploads/gallery';
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    return uploadFile($file, $uploadDir);
}

/**
 * Handle user profile image upload
 * 
 * @param array $file $_FILES array element
 * @param int $userId User ID for filename
 * @return array Result array with success status and file info
 */
function uploadProfileImage($file, $userId) {
    $uploadDir = '../public/assets/images/uploads/profiles';
    
    // Create directory if it doesn't exist
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generate filename with user ID
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = 'profile_' . $userId . '_' . time() . '.' . $extension;
    
    return uploadFile($file, $uploadDir, $fileName);
}

/**
 * Delete uploaded file
 * 
 * @param string $filename Filename to delete
 * @param string $type File type (trainer, gallery, profile)
 * @return bool Success status
 */
function deleteUploadedFile($filename, $type) {
    $uploadDirs = [
        'trainer' => '../public/assets/images/uploads/trainers/',
        'gallery' => '../public/assets/images/uploads/gallery/',
        'profile' => '../public/assets/images/uploads/profiles/'
    ];
    
    if (!isset($uploadDirs[$type])) {
        return false;
    }
    
    $filePath = $uploadDirs[$type] . $filename;
    
    if (file_exists($filePath)) {
        return unlink($filePath);
    }
    
    return false;
}

/**
 * Create thumbnail image
 * 
 * @param string $sourcePath Source image path
 * @param string $thumbPath Thumbnail path
 * @param int $maxWidth Maximum width
 * @param int $maxHeight Maximum height
 * @return bool Success status
 */
function createThumbnail($sourcePath, $thumbPath, $maxWidth = 300, $maxHeight = 200) {
    if (!file_exists($sourcePath)) {
        return false;
    }
    
    // Get image info
    $imageInfo = getimagesize($sourcePath);
    if ($imageInfo === false) {
        return false;
    }
    
    $sourceWidth = $imageInfo[0];
    $sourceHeight = $imageInfo[1];
    $mimeType = $imageInfo['mime'];
    
    // Create source image resource
    switch ($mimeType) {
        case 'image/jpeg':
            $sourceImage = imagecreatefromjpeg($sourcePath);
            break;
        case 'image/png':
            $sourceImage = imagecreatefrompng($sourcePath);
            break;
        case 'image/gif':
            $sourceImage = imagecreatefromgif($sourcePath);
            break;
        default:
            return false;
    }
    
    if (!$sourceImage) {
        return false;
    }
    
    // Calculate thumbnail dimensions
    $ratio = min($maxWidth / $sourceWidth, $maxHeight / $sourceHeight);
    $thumbWidth = round($sourceWidth * $ratio);
    $thumbHeight = round($sourceHeight * $ratio);
    
    // Create thumbnail
    $thumbImage = imagecreatetruecolor($thumbWidth, $thumbHeight);
    
    // Preserve transparency for PNG and GIF
    if ($mimeType === 'image/png' || $mimeType === 'image/gif') {
        imagealphablending($thumbImage, false);
        imagesavealpha($thumbImage, true);
        $transparent = imagecolorallocatealpha($thumbImage, 255, 255, 255, 127);
        imagefilledrectangle($thumbImage, 0, 0, $thumbWidth, $thumbHeight, $transparent);
    }
    
    // Resize image
    imagecopyresampled($thumbImage, $sourceImage, 0, 0, 0, 0, 
                      $thumbWidth, $thumbHeight, $sourceWidth, $sourceHeight);
    
    // Create thumbnail directory if it doesn't exist
    $thumbDir = dirname($thumbPath);
    if (!file_exists($thumbDir)) {
        mkdir($thumbDir, 0755, true);
    }
    
    // Save thumbnail
    $success = false;
    switch ($mimeType) {
        case 'image/jpeg':
            $success = imagejpeg($thumbImage, $thumbPath, 85);
            break;
        case 'image/png':
            $success = imagepng($thumbImage, $thumbPath, 8);
            break;
        case 'image/gif':
            $success = imagegif($thumbImage, $thumbPath);
            break;
    }
    
    // Clean up memory
    imagedestroy($sourceImage);
    imagedestroy($thumbImage);
    
    return $success;
}

/**
 * Get image dimensions as string
 * 
 * @param string $imagePath Path to image
 * @return string Dimensions in format "1920x1080"
 */
function getImageDimensions($imagePath) {
    $imageInfo = getimagesize($imagePath);
    if ($imageInfo === false) {
        return 'unknown';
    }
    
    return $imageInfo[0] . 'x' . $imageInfo[1];
}

/**
 * Process batch upload (multiple files)
 * 
 * @param array $files $_FILES array
 * @param string $type Upload type (gallery, trainer, etc.)
 * @return array Results for each file
 */
function processBatchUpload($files, $type = 'gallery') {
    $results = [];
    $uploadFunction = $type === 'trainer' ? 'uploadTrainerImage' : 'uploadGalleryImage';
    
    // Handle multiple file upload format
    if (isset($files['name']) && is_array($files['name'])) {
        $fileCount = count($files['name']);
        
        for ($i = 0; $i < $fileCount; $i++) {
            $file = [
                'name' => $files['name'][$i],
                'type' => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error' => $files['error'][$i],
                'size' => $files['size'][$i]
            ];
            
            // Skip empty files
            if (empty($file['tmp_name'])) {
                continue;
            }
            
            $result = $uploadFunction($file);
            $result['original_name'] = $file['name'];
            $results[] = $result;
        }
    } else {
        // Single file upload
        $result = $uploadFunction($files);
        $result['original_name'] = $files['name'];
        $results[] = $result;
    }
    
    return $results;
}

/**
 * Clean up old uploaded files
 * 
 * @param string $directory Directory to clean
 * @param int $olderThanDays Delete files older than this many days
 * @return array Cleanup results
 */
function cleanupOldUploads($directory, $olderThanDays = 30) {
    $results = ['deleted' => 0, 'errors' => 0];
    $cutoffTime = time() - ($olderThanDays * 24 * 60 * 60);
    
    if (!is_dir($directory)) {
        return $results;
    }
    
    $files = scandir($directory);
    
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }
        
        $filePath = $directory . '/' . $file;
        
        if (is_file($filePath)) {
            $fileTime = filemtime($filePath);
            
            if ($fileTime < $cutoffTime) {
                if (unlink($filePath)) {
                    $results['deleted']++;
                } else {
                    $results['errors']++;
                }
            }
        }
    }
    
    return $results;
}

/**
 * Get upload directory info
 * 
 * @param string $directory Directory path
 * @return array Directory information
 */
function getUploadDirectoryInfo($directory) {
    if (!is_dir($directory)) {
        return ['exists' => false];
    }
    
    $files = array_diff(scandir($directory), ['.', '..']);
    $totalSize = 0;
    $fileCount = 0;
    
    foreach ($files as $file) {
        $filePath = $directory . '/' . $file;
        if (is_file($filePath)) {
            $totalSize += filesize($filePath);
            $fileCount++;
        }
    }
    
    return [
        'exists' => true,
        'file_count' => $fileCount,
        'total_size' => $totalSize,
        'total_size_formatted' => formatBytes($totalSize),
        'writable' => is_writable($directory)
    ];
}

/**
 * Validate image upload configuration
 * 
 * @return array Configuration validation results
 */
function validateUploadConfig() {
    $results = ['errors' => [], 'warnings' => []];
    
    // Check upload_max_filesize
    $maxFilesize = ini_get('upload_max_filesize');
    $maxFilesizeBytes = return_bytes($maxFilesize);
    if ($maxFilesizeBytes < 3145728) { // 3MB
        $results['warnings'][] = "upload_max_filesize is {$maxFilesize}, consider increasing to at least 3M";
    }
    
    // Check post_max_size
    $postMaxSize = ini_get('post_max_size');
    $postMaxSizeBytes = return_bytes($postMaxSize);
    if ($postMaxSizeBytes < 8388608) { // 8MB
        $results['warnings'][] = "post_max_size is {$postMaxSize}, consider increasing to at least 8M";
    }
    
    // Check if GD extension is loaded
    if (!extension_loaded('gd')) {
        $results['errors'][] = 'GD extension is not loaded - image processing will not work';
    }
    
    // Check upload directories
    $uploadDirs = [
        'trainers' => '../public/assets/images/uploads/trainers',
        'gallery' => '../public/assets/images/uploads/gallery',
        'profiles' => '../public/assets/images/uploads/profiles'
    ];
    
    foreach ($uploadDirs as $name => $dir) {
        if (!file_exists($dir)) {
            if (!mkdir($dir, 0755, true)) {
                $results['errors'][] = "Cannot create upload directory: {$dir}";
            }
        } elseif (!is_writable($dir)) {
            $results['errors'][] = "Upload directory is not writable: {$dir}";
        }
    }
    
    return $results;
}

/**
 * Convert PHP size format to bytes
 * 
 * @param string $val Size value (e.g., "2M", "512K")
 * @return int Size in bytes
 */
function return_bytes($val) {
    $val = trim($val);
    $last = strtolower($val[strlen($val) - 1]);
    $val = (int)$val;
    
    switch ($last) {
        case 'g':
            $val *= 1024;
            // fall through
        case 'm':
            $val *= 1024;
            // fall through
        case 'k':
            $val *= 1024;
    }
    
    return $val;
}
?>