<?php
/**
 * HTML Head Template
 * Common head elements for all pages
 */
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo isset($pageDescription) ? esc($pageDescription) : 'FitnessGym Pro - Transform your fitness journey with professional training, state-of-the-art equipment, and supportive community.'; ?>">
    <meta name="keywords" content="fitness, gym, training, workout, health, membership, personal trainer">
    <meta name="author" content="FitnessGym Pro">
    <title><?php echo isset($pageTitle) ? esc($pageTitle) . ' - FitnessGym Pro' : 'FitnessGym Pro - Your Fitness Journey Starts Here'; ?></title>
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 640 512%22><path fill=%22%23ff6b35%22 d=%22M96 64c0-17.7 14.3-32 32-32h32c17.7 0 32 14.3 32 32V224v64V416c0 17.7-14.3 32-32 32H128c-17.7 0-32-14.3-32-32V320H64c-17.7 0-32-14.3-32-32V224c0-17.7 14.3-32 32-32H96V64zm448 0v128h32c17.7 0 32 14.3 32 32v64c0 17.7-14.3 32-32 32H544V448c0 17.7-14.3 32-32 32H480c-17.7 0-32-14.3-32-32V288v-64V96c0-17.7 14.3-32 32-32h32c17.7 0 32 14.3 32 32zM416 224V288H224V224H416z%22/></svg>"
    <link rel="apple-touch-icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 640 512%22><path fill=%22%23ff6b35%22 d=%22M96 64c0-17.7 14.3-32 32-32h32c17.7 0 32 14.3 32 32V224v64V416c0 17.7-14.3 32-32 32H128c-17.7 0-32-14.3-32-32V320H64c-17.7 0-32-14.3-32-32V224c0-17.7 14.3-32 32-32H96V64zm448 0v128h32c17.7 0 32 14.3 32 32v64c0 17.7-14.3 32-32 32H544V448c0 17.7-14.3 32-32 32H480c-17.7 0-32-14.3-32-32V288v-64V96c0-17.7 14.3-32 32-32h32c17.7 0 32 14.3 32 32zM416 224V288H224V224H416z%22/></svg>">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="/gym-project/public/assets/css/styles.css">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="<?php echo isset($pageTitle) ? esc($pageTitle) . ' - FitnessGym Pro' : 'FitnessGym Pro'; ?>">
    <meta property="og:description" content="<?php echo isset($pageDescription) ? esc($pageDescription) : 'Transform your fitness journey with professional training and state-of-the-art equipment.'; ?>">
    <meta property="og:image" content="/gym-project/public/assets/images/og-image.jpg">
    <meta property="og:url" content="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:type" content="website">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo isset($pageTitle) ? esc($pageTitle) . ' - FitnessGym Pro' : 'FitnessGym Pro'; ?>">
    <meta name="twitter:description" content="<?php echo isset($pageDescription) ? esc($pageDescription) : 'Transform your fitness journey with professional training and state-of-the-art equipment.'; ?>">
    <meta name="twitter:image" content="/gym-project/public/assets/images/og-image.jpg">
    
    <!-- Preload critical resources -->
    <link rel="preload" href="/gym-project/public/assets/css/styles.css" as="style">
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700;800&display=swap" as="style">
    
    <?php if (isset($additionalCSS) && is_array($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo esc($css); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Page-specific head content -->
    <?php if (isset($additionalHeadContent)): ?>
        <?php echo $additionalHeadContent; ?>
    <?php endif; ?>
    
    <!-- Theme color for mobile browsers -->
    <meta name="theme-color" content="#2c5aa0">
    
    <!-- Prevent zoom on iOS -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
</head>