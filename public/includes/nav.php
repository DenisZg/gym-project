<?php
/**
 * Componenta de Navigare
 * Meniu de navigare responsiv
 */

// Sesiunea ar trebui sa fie deja pornita in auth.php
// si auth.php ar trebui sa fie deja inclus in pagina principala

$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Verifica daca functia getCurrentUser exista (auth.php ar trebui inclus in pagina principala)
if (function_exists('getCurrentUser')) {
    $user = getCurrentUser();
} else {
    $user = null; // Navigarea va funcționa fără user data
}
?>

<!-- Navigarea Principala -->
<nav class="main-nav" id="mainNav">
    <div class="container">
        <div class="nav-content">
            <!-- Logo -->
            <a href="/gym-project/public/" class="logo">
                <i class="fas fa-dumbbell"></i>
                <div class="logo-text">
                    <span class="logo-main">FitnessGym</span>
                    <span class="logo-sub">Pro</span>
                </div>
            </a>
            
            <!-- Navigarea Desktop -->
            <ul class="nav-menu" id="navMenu">
                <li class="nav-item">
                    <a href="#hero" class="nav-link">
                        <i class="fas fa-home"></i> Acasa
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#about" class="nav-link">
                        <i class="fas fa-info-circle"></i> Despre Noi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#services" class="nav-link">
                        <i class="fas fa-dumbbell"></i> Servicii
                    </a>
                </li>
                <!-- Dropdown Servicii - Ascuns pentru design single page
                <li class="nav-item dropdown" style="display: none;">
                    <a href="#" class="nav-link dropdown-toggle <?php echo in_array($currentPage, ['services', 'trainers', 'classes']) ? 'active' : ''; ?>">
                        <i class="fas fa-dumbbell"></i> Services Menu
                        <i class="fas fa-chevron-down dropdown-icon"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li><a href="/gym-project/public/services.php" class="dropdown-link">
                            <i class="fas fa-list"></i> All Services
                        </a></li>
                        <li><a href="/gym-project/public/trainers.php" class="dropdown-link">
                            <i class="fas fa-users"></i> Personal Trainers
                        </a></li>
                        <li><a href="/gym-project/public/classes.php" class="dropdown-link">
                            <i class="fas fa-calendar"></i> Group Classes
                        </a></li>
                        <li class="dropdown-divider"></li>
                        <li><a href="/gym-project/public/memberships.php" class="dropdown-link">
                            <i class="fas fa-crown"></i> Memberships
                        </a></li>
                    </ul>
                </li>
                -->
                <li class="nav-item">
                    <a href="#gallery" class="nav-link">
                        <i class="fas fa-images"></i> Galerie
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#reviews" class="nav-link">
                        <i class="fas fa-star"></i> Pareri
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#contact" class="nav-link">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
                
                <!-- Butoane CTA Mobile -->
                <li class="nav-item mobile-only">
                    <?php if (!isLoggedIn()): ?>
                        <a href="/gym-project/public/login.php" class="btn btn-outline-primary btn-block">
                            <i class="fas fa-sign-in-alt"></i> Conecteaza-te
                        </a>
                        <a href="/gym-project/public/register.php" class="btn btn-primary btn-block">
                            <i class="fas fa-user-plus"></i> Inregistreaza-te
                        </a>
                    <?php else: ?>
                        <a href="/gym-project/public/dashboard.php" class="btn btn-primary btn-block">
                            <i class="fas fa-tachometer-alt"></i> Panou de Control
                        </a>
                    <?php endif; ?>
                </li>
            </ul>
            
            <!-- Actiuni Header -->
            <div class="nav-actions">
                <button id="theme-toggle" class="theme-toggle" aria-label="Toggle dark mode">
                    <i class="fas fa-moon"></i>
                </button>
                
                <?php if (isLoggedIn()): ?>
                    <div class="user-menu">
                        <button class="user-menu-trigger">
                            <i class="fas fa-user"></i>
                            <span><?php echo esc($user['name']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </button>
                        <div class="user-dropdown">
                            <a href="/gym-project/public/dashboard.php"><i class="fas fa-tachometer-alt"></i> Panou de Control</a>
                            <a href="/gym-project/public/profile.php"><i class="fas fa-user-edit"></i> Profil</a>
                            <?php if (isAdmin()): ?>
                                <a href="/gym-project/admin/index.php"><i class="fas fa-cog"></i> Panou Admin</a>
                            <?php endif; ?>
                            <div class="dropdown-divider"></div>
                            <a href="/gym-project/public/logout.php"><i class="fas fa-sign-out-alt"></i> Deconectare</a>
                        </div>
                    </div>
                <?php else: ?>
                    <!-- Butoane CTA (Desktop) -->
                    <div class="nav-cta desktop-only">
                        <a href="#contact" class="btn btn-outline-primary">
                            <i class="fas fa-calendar-check"></i> Incercare Gratuita
                        </a>
                        <a href="/gym-project/public/register.php" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Inregistreaza-te
                        </a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Comutator Meniu Mobile -->
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle navigation menu">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>
        </div>
    </div>
</nav>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>

<script>
// Navigation functionality
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.getElementById('navMenu');
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    const userMenuTrigger = document.querySelector('.user-menu-trigger');
    const userDropdown = document.querySelector('.user-dropdown');
    
    // Mobile menu toggle
    if (mobileMenuToggle && navMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            mobileMenuOverlay.classList.toggle('active');
            mobileMenuToggle.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });
        
        // Close mobile menu when overlay is clicked
        mobileMenuOverlay.addEventListener('click', function() {
            navMenu.classList.remove('active');
            mobileMenuOverlay.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
            document.body.classList.remove('menu-open');
        });
    }
    
    // User menu dropdown
    if (userMenuTrigger && userDropdown) {
        userMenuTrigger.addEventListener('click', function(e) {
            e.preventDefault();
            userDropdown.classList.toggle('active');
        });
        
        // Close user menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!userMenuTrigger.contains(e.target) && !userDropdown.contains(e.target)) {
                userDropdown.classList.remove('active');
            }
        });
    }
    
    // Desktop dropdown menus
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    dropdownToggles.forEach(toggle => {
        const dropdownMenu = toggle.nextElementSibling;
        
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            dropdownMenu.classList.toggle('active');
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!toggle.contains(e.target) && !dropdownMenu.contains(e.target)) {
                dropdownMenu.classList.remove('active');
            }
        });
    });
    
    // Add scroll effect to navigation
    let lastScrollTop = 0;
    const nav = document.getElementById('mainNav');
    
    window.addEventListener('scroll', function() {
        const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
        
        if (scrollTop > lastScrollTop && scrollTop > 100) {
            // Scrolling down
            nav.classList.add('nav-hidden');
        } else {
            // Scrolling up
            nav.classList.remove('nav-hidden');
        }
        
        // Add background when scrolled
        if (scrollTop > 50) {
            nav.classList.add('nav-scrolled');
        } else {
            nav.classList.remove('nav-scrolled');
        }
        
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
    });
});

// Close mobile menu when window is resized
window.addEventListener('resize', function() {
    if (window.innerWidth > 768) {
        const navMenu = document.getElementById('navMenu');
        const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        
        if (navMenu) navMenu.classList.remove('active');
        if (mobileMenuOverlay) mobileMenuOverlay.classList.remove('active');
        if (mobileMenuToggle) mobileMenuToggle.classList.remove('active');
        document.body.classList.remove('menu-open');
    }
});
</script>