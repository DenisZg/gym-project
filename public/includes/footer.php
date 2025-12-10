<?php
/**
 * Componenta Footer
 * Footer site cu linkuri, informatii de contact si inregistrare newsletter
 */

require_once __DIR__ . '/../../php/functions.php';
?>

    </main> <!-- Sfarsitul continutului principal -->
    
    <!-- Sectiunea Abonare Newsletter -->
    <section class="newsletter-section" id="contact">
        <div class="container">
            <div class="newsletter-content">
                <div class="newsletter-info">
                    <h3>
                        <i class="fas fa-envelope"></i>
                        Ramai la Curent cu FitnessGym Pro
                    </h3>
                    <p>Primeste cele mai noi sfaturi de fitness, planuri de antrenament si beneficii exclusive pentru membri direct in email.</p>
                </div>
                <form class="newsletter-form" id="newsletterForm">
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Introdu adresa ta de email" required>
                        <input type="text" name="name" placeholder="Numele tau (optional)">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            Aboneaza-te
                        </button>
                    </div>
                    <p class="newsletter-disclaimer">
                        <small>Respectam intimitatea ta. Fara spam, doar continut valoros de fitness.</small>
                    </p>
                </form>
            </div>
        </div>
    </section>
    
    <!-- Footer Principal -->
    <footer class="main-footer">
        <div class="container">
            <div class="footer-content">
                <!-- Informatii Companie -->
                <div class="footer-section">
                    <h4 class="footer-title">
                        <i class="fas fa-dumbbell"></i>
                        FitnessGym Pro
                    </h4>
                    <p class="footer-description">
                        Transforma-ti calatoria de fitness cu antrenament profesional, echipamente de ultima generatie 
                        si o comunitate care te sustine pentru a-ti atinge obiectivele.
                    </p>
                    <div class="social-links">
                        <a href="#" aria-label="Follow us on Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" aria-label="Follow us on Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" aria-label="Follow us on Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" aria-label="Watch us on YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" aria-label="Connect on LinkedIn">
                            <i class="fab fa-linkedin"></i>
                        </a>
                    </div>
                </div>
                

                
                <!-- Informatii de Contact -->
                <div class="footer-section">
                    <h4 class="footer-title">Informatii de Contact</h4>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Locatie</strong>
                                <span>Strada Trandafirilor 33/2<br>Chisinau, 2001</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Telefon</strong>
                                <span>+373 68 724486<br>+373 68 724487</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email</strong>
                                <span>info@fitnessgym.md<br>suport@fitnessgym.md</span>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Program</strong>
                                <span>Luni - Duminica: 5:00 - 23:00<br>Acces 24/7 pentru Membrii VIP</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- Footer De Jos -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    <p>&copy; <?php echo date('Y'); ?> FitnessGym Pro. Toate drepturile rezervate.</p>
                </div>
                <div class="footer-links-bottom">
                    <a href="/gym-project/public/privacy.php">Politica de Confidentialitate</a>
                    <a href="/gym-project/public/terms.php">Termeni si Conditii</a>
                    <a href="/gym-project/public/accessibility.php">Accesibilitate</a>
                    <a href="/gym-project/public/sitemap.php">Harta Site</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Buton Plutitor Inapoi Sus -->
    <button class="scroll-to-top" id="backToTopFloat" aria-label="Scroll to top">
        <i class="fas fa-arrow-up"></i>
    </button>
    
    <!-- Toast Mesaj Succes/Eroare -->
    <div class="toast-container" id="toastContainer"></div>
    
    <!-- JavaScript Principal -->
    <script src="/gym-project/public/assets/js/main.js"></script>
    
    <!-- JavaScript Specific Pentru Pagina -->
    <?php if (isset($additionalJS) && is_array($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script src="<?php echo esc($js); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- JavaScript Inline -->
    <?php if (isset($inlineJS)): ?>
        <script><?php echo $inlineJS; ?></script>
    <?php endif; ?>

    <script>
    // Newsletter form submission and Back to Top
    document.addEventListener('DOMContentLoaded', function() {
        const newsletterForm = document.getElementById('newsletterForm');
        const backToTopFloat = document.getElementById('backToTopFloat');
        
        // Newsletter form
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const submitBtn = this.querySelector('button[type="submit"]');
                const originalText = submitBtn.innerHTML;
                
                // Show loading state
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subscribing...';
                submitBtn.disabled = true;
                
                fetch('/gym-project/public/newsletter-signup.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('success', 'Thank you for subscribing to our newsletter!');
                        newsletterForm.reset();
                    } else {
                        showToast('error', data.message || 'Subscription failed. Please try again.');
                    }
                })
                .catch(error => {
                    console.error('Newsletter subscription error:', error);
                    showToast('error', 'Something went wrong. Please try again.');
                })
                .finally(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
                });
        }
        
        // Back to Top functionality
        if (backToTopFloat) {
            // Show/hide button based on scroll
            window.addEventListener('scroll', function() {
                if (window.scrollY > 300) {
                    backToTopFloat.classList.add('visible');
                } else {
                    backToTopFloat.classList.remove('visible');
                }
            });
            
            // Scroll to top on click
            backToTopFloat.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    });    // Toast notification function
    function showToast(type, message, duration = 5000) {
        const container = document.getElementById('toastContainer');
        if (!container) return;
        
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
                <span>${message}</span>
            </div>
            <button class="toast-close" onclick="this.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        `;
        
        container.appendChild(toast);
        
        // Auto-remove toast after duration
        setTimeout(() => {
            toast.remove();
        }, duration);
    }
    </script>
</body>
</html>