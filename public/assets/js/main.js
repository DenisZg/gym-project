/*
 * FitnessGym Pro - JavaScript Principal
 * Gestioneaza functiile interactive si animatiile
 */

// DOM Gata
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Initializarea Aplicatiei
function initializeApp() {
    initNavigation();
    initThemeToggle();
    initMobileMenu();
    initSmoothScrolling();
    initScrollToTop();
}

// Efectul de Scroll al Navigarii
function initNavigation() {
    const nav = document.getElementById('mainNav');
    
    if (!nav) return;
    
    window.addEventListener('scroll', function() {
        if (window.scrollY > 100) {
            nav.classList.add('nav-scrolled');
        } else {
            nav.classList.remove('nav-scrolled');
        }
    });
    
    // Evidentierea linkului de navigare activ
    const navLinks = document.querySelectorAll('.nav-link[href^="#"]');
    const sections = document.querySelectorAll('section[id]');
    
    window.addEventListener('scroll', function() {
        let current = '';
        const scrollPos = window.scrollY;
        
        // Verifica daca suntem in partea de sus a paginii
        if (scrollPos < 200) {
            current = 'hero';
        } else {
            // Gaseste sectiunea curenta
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 150;
                const sectionHeight = section.offsetHeight;
                
                if (scrollPos >= sectionTop && scrollPos < sectionTop + sectionHeight) {
                    current = section.getAttribute('id');
                }
            });
        }
        
        navLinks.forEach(link => {
            link.classList.remove('active');
            const href = link.getAttribute('href');
            if (href === '#' + current) {
                link.classList.add('active');
            }
        });
    });
}

// Functionalitatea Comutator Tema - VERSIUNEA REPARATA
function initThemeToggle() {
    const themeToggle = document.querySelector('#theme-toggle');
    const html = document.documentElement;
    
    if (!themeToggle) {
        console.log('❌ Theme toggle button not found!');
        return;
    }
    
    console.log('✅ Theme toggle initialized successfully');
    
    // Obtine tema initiala (nu forta - foloseste ce este deja setat sau implicit)
    const savedTheme = localStorage.getItem('theme') || 'light';
    if (!html.getAttribute('data-theme')) {
        html.setAttribute('data-theme', savedTheme);
    }
    
    // Actualizeaza iconita butonului bazat pe tema curenta
    updateThemeIcon();
    
    themeToggle.addEventListener('click', function() {
        const currentTheme = html.getAttribute('data-theme') || 'light';
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        console.log('🎨 Theme Toggle: Switching from', currentTheme, 'to', newTheme);
        console.log('🎨 Before - html data-theme:', html.getAttribute('data-theme'));
        console.log('🎨 Before - body background:', getComputedStyle(document.body).backgroundColor);
        
        // Aplica tema noua
        html.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Actualizeaza iconita butonului
        updateThemeIcon();
        
        // Debug dupa schimbare
        setTimeout(() => {
            console.log('🎨 After - html data-theme:', html.getAttribute('data-theme'));
            console.log('🎨 After - body background:', getComputedStyle(document.body).backgroundColor);
            console.log('🎨 After - body color:', getComputedStyle(document.body).color);
        }, 100);
    });
    
    function updateThemeIcon() {
        const currentTheme = html.getAttribute('data-theme');
        const icon = themeToggle.querySelector('i');
        if (icon) {
            icon.className = currentTheme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
        }
    }
    
    // Update icon
    updateThemeIcon(theme);
    
    console.log('Theme applied successfully:', theme);
}

function updateThemeIcon(theme) {
    const themeToggle = document.querySelector('#theme-toggle');
    if (themeToggle) {
        const icon = themeToggle.querySelector('i');
        if (icon) {
            icon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
        }
    }
}

// Meniul Mobile
function initMobileMenu() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.getElementById('navMenu');
    const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
    
    if (!mobileMenuToggle || !navMenu) return;
    
    mobileMenuToggle.addEventListener('click', function() {
        navMenu.classList.toggle('active');
        if (mobileMenuOverlay) mobileMenuOverlay.classList.toggle('active');
        mobileMenuToggle.classList.toggle('active');
        document.body.classList.toggle('menu-open');
    });
    
    // Inchide meniul mobile cand se da click pe overlay
    if (mobileMenuOverlay) {
        mobileMenuOverlay.addEventListener('click', function() {
            navMenu.classList.remove('active');
            mobileMenuOverlay.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
            document.body.classList.remove('menu-open');
        });
    }
    
    // Inchide meniul cand se da click pe un link
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
            if (mobileMenuOverlay) mobileMenuOverlay.classList.remove('active');
            mobileMenuToggle.classList.remove('active');
            document.body.classList.remove('menu-open');
        });
    });
}

// Derulare Neteda
function initSmoothScrolling() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href !== '#') {
                e.preventDefault();
                
                let target;
                let offsetTop;
                
                if (href === '#hero') {
                    // Scroll to top for hero/home
                    offsetTop = 0;
                } else {
                    target = document.querySelector(href);
                    if (target) {
                        offsetTop = target.offsetTop - 100; // Account for fixed header
                    } else {
                        return; // Target not found
                    }
                }
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
                
                // Update active link
                document.querySelectorAll('.nav-link').forEach(navLink => {
                    navLink.classList.remove('active');
                });
                this.classList.add('active');
            }
        });
    });
}

// Scroll to Top Button
function initScrollToTop() {
    // Create the floating button
    createScrollToTopButton();
    
    window.addEventListener('scroll', function() {
        const scrollBtn = document.querySelector('.scroll-to-top');
        
        if (scrollBtn) {
            // Show button when user scrolls down more than 100px
            if (window.scrollY > 100) {
                scrollBtn.classList.add('visible');
            } else {
                scrollBtn.classList.remove('visible');
            }
        }
    });
}

function createScrollToTopButton() {
    // Remove existing button if any
    const existingBtn = document.querySelector('.scroll-to-top');
    if (existingBtn) {
        existingBtn.remove();
    }
    
    const scrollBtn = document.createElement('button');
    scrollBtn.className = 'scroll-to-top';
    scrollBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollBtn.title = 'Back to Top';
    scrollBtn.setAttribute('aria-label', 'Scroll to top');
    
    // Add to page immediately
    document.body.appendChild(scrollBtn);
    
    scrollBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Smooth scroll to top
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
    
    // For testing - show immediately
    setTimeout(() => {
        scrollBtn.classList.add('visible');
    }, 1000);
}

// Export functions for global use
window.GymApp = {
    initNavigation,
    initThemeToggle,
    initSmoothScrolling
};
