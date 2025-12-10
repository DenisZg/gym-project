<?php
/**
 * Header Component
 * Main site header including top bar and navigation
 */

// Include head if not already included
if (!defined('HEAD_INCLUDED')) {
    $pageTitle = $pageTitle ?? 'FitnessGym Pro';
    $pageDescription = $pageDescription ?? 'Transform your fitness journey with professional training and state-of-the-art equipment.';
    include __DIR__ . '/head.php';
    define('HEAD_INCLUDED', true);
}
?>

<body>
    <!-- Skip to main content link for accessibility -->
    <a href="#main-content" class="skip-link">Skip to main content</a>
    
    <!-- Page loader (optional) -->
    <div class="page-loader" id="pageLoader">
        <div class="loader-animation">
            <i class="fas fa-dumbbell fa-spin"></i>
            <span>Loading...</span>
        </div>
    </div>
    
    <?php include __DIR__ . '/nav.php'; ?>
    
    <!-- Main content wrapper -->
    <main id="main-content" class="main-content">

<script>
// Hide page loader when page is loaded
window.addEventListener('load', function() {
    const loader = document.getElementById('pageLoader');
    if (loader) {
        loader.style.opacity = '0';
        setTimeout(() => {
            loader.style.display = 'none';
        }, 300);
    }
});

// Theme initialization - theme toggle handled by main.js
document.addEventListener('DOMContentLoaded', function() {
    // Initialize theme from localStorage or default to light
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    // Actualizeaza iconita temei
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        const icon = themeToggle.querySelector('i');
        if (icon) {
            icon.className = savedTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
    }
});
</script>