<?php
/**
 * Pagina Principala - FitnessGym Pro
 * 
 * Pagina principala care prezinta serviciile salii, antrenorii si optiunile de abonament
 */

require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/functions.php';
require_once __DIR__ . '/../php/auth.php';

// Configurarea paginii
$pageTitle = 'Home';
$pageDescription = 'Transform your fitness journey with FitnessGym Pro. Professional training, state-of-the-art equipment, and a supportive community to help you achieve your goals.';

// Preluarea continutului recomandat
try {
    // Preluarea antrenorilor recomandat
    $trainersQuery = "SELECT * FROM trainers WHERE is_active = 1 ORDER BY experience_years DESC LIMIT 3";
    $featuredTrainers = executeQuery($trainersQuery)->fetchAll();
    
    // Preluarea planurilor de abonament
    $membershipsQuery = "SELECT * FROM memberships WHERE is_active = 1 ORDER BY is_popular DESC, price ASC";
    $membershipPlans = executeQuery($membershipsQuery)->fetchAll();
    
    // Preluarea marturiilor recomandate
    $testimonialsQuery = "SELECT * FROM testimonials WHERE is_featured = 1 AND is_approved = 1 ORDER BY created_at DESC LIMIT 6";
    $featuredTestimonials = executeQuery($testimonialsQuery)->fetchAll();
    
    // Preluarea imaginilor din galerie recomandate
    $galleryQuery = "SELECT * FROM gallery WHERE is_featured = 1 ORDER BY uploaded_at DESC LIMIT 8";
    $featuredGallery = executeQuery($galleryQuery)->fetchAll();
    
} catch (Exception $e) {
    error_log("Homepage data fetch error: " . $e->getMessage());
    $featuredTrainers = $membershipPlans = $featuredTestimonials = $featuredGallery = [];
}

include 'includes/header.php';
?>

<!-- Sectiunea Hero -->
<section class="hero-section" id="hero">
    <div class="hero-background">
        <img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Modern gym interior" class="hero-bg-image">
        <div class="hero-overlay"></div>
    </div>
    
    <div class="hero-content">
        <div class="container">
            <div class="hero-text" data-aos="fade-up">
                <h1 class="hero-title">
                    Transforma-ti <span class="text-gradient">Calatoria Fitness</span>
                </h1>
                <p class="hero-subtitle">
                    Alatura-te la FitnessGym Pro si experimenteaza antrenament profesional, echipamente de ultima generatie, 
                    si o comunitate care te sustine pentru a-ti atinge obiectivele de fitness.
                </p>
                <div class="hero-stats">
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="100">
                        <span class="stat-number">1000+</span>
                        <span class="stat-label">Membri Activi</span>
                    </div>
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="200">
                        <span class="stat-number">15+</span>
                        <span class="stat-label">Antrenori Experti</span>
                    </div>
                    <div class="stat-item" data-aos="fade-up" data-aos-delay="300">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Tipuri Echipamente</span>
                    </div>
                </div>
                <div class="hero-cta" data-aos="fade-up" data-aos-delay="400">
                    <a href="/gym-project/public/register.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-rocket"></i> Incepe Calatoria Ta
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sectiunea Despre Noi -->
<section class="about-section" id="about">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <h2 class="section-title">De Ce Sa Alegi FitnessGym Pro?</h2>
            <p class="section-subtitle">
                Nu suntem doar o sala de sport - suntem partenerii tai in atingerea unei versiuni mai sanatoase si mai puternice a ta.
            </p>
        </div>
        
        <div class="about-content">
            <div class="about-grid">
                <div class="about-feature" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-dumbbell"></i>
                    </div>
                    <h3>Echipamente de Ultima Generatie</h3>
                    <p>Antreneaza-te cu cea mai noua tehnologie fitness si echipamente de la branduri de top, intretinute regulat pentru performanta optima.</p>
                </div>
                
                <div class="about-feature" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Antrenori Personali Experti</h3>
                    <p>Lucreaza cu profesionisti certificati care creeaza planuri de antrenament personalizate pentru obiectivele si nivelul tau de fitness.</p>
                </div>
                
                <div class="about-feature" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Program Flexibil</h3>
                    <p>Deschis 7 zile din saptamana cu program prelungit pentru stilul tau de viata ocupat. Membrii VIP au acces 24/7.</p>
                </div>
                
                <div class="about-feature" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Comunitate de Sustinere</h3>
                    <p>Alatura-te unei comunitati primitoare de pasionati de fitness care se motiveaza si se sustin reciproc in calatorie.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sectiunea Previzualizare Servicii -->
<section class="services-preview-section" id="services">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <h2 class="section-title">Serviciile Noastre</h2>
            <p class="section-subtitle">
                Solutii complete de fitness concepute pentru a te ajuta sa-ti atingi obiectivele
            </p>
        </div>
        
        <div class="services-grid">
            <div class="service-card" data-aos="fade-up" data-aos-delay="100">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Personal Training">
                    <div class="service-overlay">
                        <i class="fas fa-user"></i>
                    </div>
                </div>
                <div class="service-content">
                    <h3>Antrenament Personal</h3>
                    <p>Sesiuni individuale cu antrenori certificati pentru a-ti maximiza rezultatele si a asigura forma corecta.</p>
                    <a href="/gym-project/public/contact.php?service=personal-training" class="service-link">
                        Afla Mai Mult <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="200">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Group Classes">
                    <div class="service-overlay">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="service-content">
                    <h3>Clase de Grup</h3>
                    <p>Antrenamente de grup pline de energie incluzand HIIT, yoga, spinning si multe altele cu instructori experti.</p>
                    <a href="/gym-project/public/contact.php?service=group-classes" class="service-link">
                        Afla Mai Mult <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            
            <div class="service-card" data-aos="fade-up" data-aos-delay="300">
                <div class="service-image">
                    <img src="https://images.unsplash.com/photo-1490818387583-1baba5e638af?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Nutrition Coaching">
                    <div class="service-overlay">
                        <i class="fas fa-apple-alt"></i>
                    </div>
                </div>
                <div class="service-content">
                    <h3>Coaching Nutritional</h3>
                    <p>Planuri de mese personalizate si indrumare nutritionala pentru a-ti alimenta calatoria de fitness in mod eficient.</p>
                    <a href="/gym-project/public/contact.php?service=nutrition" class="service-link">
                        Afla Mai Mult <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Membership Plans Section -->
<section class="membership-section" id="membership">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <h2 class="section-title">Choose Your Plan</h2>
            <p class="section-subtitle">
                Flexible membership options designed to fit your lifestyle and budget
            </p>
        </div>
        
        <div class="membership-grid">
            <?php foreach ($membershipPlans as $index => $plan): ?>
            <div class="membership-card <?php echo $plan['is_popular'] ? 'popular' : ''; ?>" 
                 data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                <?php if ($plan['is_popular']): ?>
                <div class="popular-badge">
                    <i class="fas fa-crown"></i> Most Popular
                </div>
                <?php endif; ?>
                
                <div class="membership-header">
                    <h3 class="membership-name"><?php echo esc($plan['name']); ?></h3>
                    <div class="membership-price">
                        <span class="amount"><?php echo number_format($plan['price'], 0); ?></span>
                        <span class="currency">MDL</span><span class="period">/<?php echo $plan['duration_days'] <= 31 ? 'luna' : 'an'; ?></span>
                    </div>
                    <p class="membership-description"><?php echo esc($plan['description']); ?></p>
                </div>
                
                <div class="membership-features">
                    <?php 
                    $features = json_decode($plan['features'], true) ?: [];
                    foreach ($features as $feature): 
                    ?>
                    <div class="feature">
                        <i class="fas fa-check"></i>
                        <span><?php echo esc($feature); ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="membership-cta">
                    <a href="/gym-project/public/register.php?plan=<?php echo $plan['id']; ?>" 
                       class="btn btn-primary btn-block">
                        Choose Plan <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="membership-footer text-center" data-aos="fade-up" data-aos-delay="400">
            <p>All memberships include access to locker rooms, WiFi, and member support.</p>
            <a href="/gym-project/public/contact.php" class="btn btn-outline-primary">
                <i class="fas fa-phone"></i> Contact Us for Custom Plans
            </a>
        </div>
    </div>
</section>

<!-- Sectiunea Antrenori -->
<?php if (!empty($featuredTrainers)): ?>
<section class="trainers-section">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <h2 class="section-title">Cunoaste Antrenorii Nostri Experti</h2>
            <p class="section-subtitle">
                Profesionisti certificati dedicati sa te ajute sa-ti atingi obiectivele de fitness
            </p>
        </div>
        
        <div class="trainers-grid">
            <?php foreach ($featuredTrainers as $index => $trainer): ?>
            <div class="trainer-card" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 100; ?>">
                <div class="trainer-image">
                    <img src="<?php echo $trainer['image'] ? '/gym-project/public/assets/images/gallery/' . esc($trainer['image']) : 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80'; ?>" 
                         alt="<?php echo esc($trainer['name']); ?>">
                    <div class="trainer-overlay">
                        <div class="trainer-social">
                            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="trainer-info">
                    <h3 class="trainer-name"><?php echo esc($trainer['name']); ?></h3>
                    <p class="trainer-specialization"><?php echo esc($trainer['specialization']); ?></p>
                    <p class="trainer-experience"><?php echo $trainer['experience_years']; ?> ani experienta</p>
                    <p class="trainer-description"><?php echo esc($trainer['description']); ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Sectiunea Marturii -->
<?php if (!empty($featuredTestimonials)): ?>
<section class="testimonials-section" id="reviews">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <h2 class="section-title">Ce Spun Membrii Nostri</h2>
            <p class="section-subtitle">
                Povesti reale de la oameni reali care si-au transformat viata alaturi de noi
            </p>
        </div>
        
        <div class="testimonials-carousel" id="testimonialsCarousel">
            <div class="testimonials-container">
                <?php foreach ($featuredTestimonials as $testimonial): ?>
                <div class="testimonial-card">
                    <div class="testimonial-content">
                        <div class="stars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star <?php echo $i <= $testimonial['rating'] ? 'active' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <blockquote>
                            "<?php echo esc($testimonial['message']); ?>"
                        </blockquote>
                        <div class="testimonial-author">
                            <div class="author-avatar">
                                <img src="<?php echo $testimonial['user_image'] ? '/gym-project/public/assets/images/uploads/testimonials/' . esc($testimonial['user_image']) : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial['user_name']) . '&background=2c5aa0&color=fff'; ?>" 
                                     alt="<?php echo esc($testimonial['user_name']); ?>">
                            </div>
                            <div class="author-info">
                                <h4><?php echo esc($testimonial['user_name']); ?></h4>
                                <span><?php echo esc($testimonial['user_role']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Sectiunea Previzualizare Galerie -->
<?php if (!empty($featuredGallery)): ?>
<section class="gallery-preview-section" id="gallery">
    <div class="container">
        <div class="section-header text-center" data-aos="fade-up">
            <h2 class="section-title">Facilitatile Noastre</h2>
            <p class="section-subtitle">
                Fa un tur virtual prin facilitatea noastra de fitness de ultima generatie
            </p>
        </div>
        
        <div class="gallery-grid">
            <?php foreach (array_slice($featuredGallery, 0, 8) as $index => $image): ?>
            <div class="gallery-item" data-aos="fade-up" data-aos-delay="<?php echo ($index + 1) * 50; ?>">
                <img src="<?php echo '/gym-project/public/assets/images/gallery/' . esc($image['filename']); ?>" 
                     alt="<?php echo esc($image['caption']); ?>"
                     onclick="openLightbox(<?php echo $index; ?>)">
                <div class="gallery-overlay">
                    <i class="fas fa-expand"></i>
                    <span><?php echo esc($image['caption']); ?></span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="gallery-cta text-center" data-aos="fade-up" data-aos-delay="400">
            <a href="/gym-project/public/gallery.php" class="btn btn-primary">
                <i class="fas fa-images"></i> Vezi Galeria Completa
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Sectiunea CTA -->
<section class="cta-section">
    <div class="cta-background">
        <img src="https://images.unsplash.com/photo-1534258936925-c58bed479fcb?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Fitness motivation">
        <div class="cta-overlay"></div>
    </div>
    
    <div class="container">
        <div class="cta-content text-center" data-aos="fade-up">
            <h2 class="cta-title">Pregatit Sa-ti Transformi Viata?</h2>
            <p class="cta-subtitle">
                Alatura-te la miile de membri care si-au inceput deja calatoria de fitness alaturi de noi. 
                Fa primul pas catre o versiune mai sanatoasa si mai puternica a ta.
            </p>
            <div class="cta-buttons">
                <a href="/gym-project/public/register.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-rocket"></i> Inregistreaza-te Acum
                </a>
                <a href="/gym-project/public/contact.php" class="btn btn-outline-white btn-lg">
                    <i class="fas fa-calendar-check"></i> Rezerva Incercare Gratuita
                </a>
            </div>
        </div>
    </div>
</section>

<!-- JavaScript specific pentru pagina -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initializare AOS (Animate On Scroll) - versiunea simplificata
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
    
    // Observa elementele cu atributul data-aos
    document.querySelectorAll('[data-aos]').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(50px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
    
    // Testimonials carousel functionality
    const testimonialsCarousel = document.getElementById('testimonialsCarousel');
    if (testimonialsCarousel) {
        initTestimonialsCarousel();
    }
    
    // Smooth scrolling for hero scroll button
    const scrollBtn = document.querySelector('.scroll-btn');
    if (scrollBtn) {
        scrollBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const targetSection = document.querySelector('#about');
            if (targetSection) {
                targetSection.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }
});

function initTestimonialsCarousel() {
    const container = document.querySelector('.testimonials-container');
    const cards = document.querySelectorAll('.testimonial-card');
    const prevBtn = document.getElementById('prevTestimonial');
    const nextBtn = document.getElementById('nextTestimonial');
    const dotsContainer = document.getElementById('testimonialDots');
    
    if (!container || cards.length === 0) return;
    
    let currentIndex = 0;
    const totalCards = cards.length;
    const cardsToShow = window.innerWidth > 768 ? 2 : 1;
    const maxIndex = Math.max(0, totalCards - cardsToShow);
    
    // Creeaza punctele
    for (let i = 0; i <= maxIndex; i++) {
        const dot = document.createElement('button');
        dot.className = 'carousel-dot';
        dot.addEventListener('click', () => goToSlide(i));
        dotsContainer.appendChild(dot);
    }
    
    function updateCarousel() {
        const translateX = -(currentIndex * (100 / cardsToShow));
        container.style.transform = `translateX(${translateX}%)`;
        
        // Actualizeaza punctele
        document.querySelectorAll('.carousel-dot').forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }
    
    function goToSlide(index) {
        currentIndex = Math.max(0, Math.min(index, maxIndex));
        updateCarousel();
    }
    
    function nextSlide() {
        currentIndex = currentIndex >= maxIndex ? 0 : currentIndex + 1;
        updateCarousel();
    }
    
    function prevSlide() {
        currentIndex = currentIndex <= 0 ? maxIndex : currentIndex - 1;
        updateCarousel();
    }
    
    // Event listeners
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    
    // Auto-play
    setInterval(nextSlide, 5000);
    
    // Configurare initiala
    updateCarousel();
    
    // Handle window resize
    window.addEventListener('resize', () => {
        // Recalculate on resize
        setTimeout(() => {
            updateCarousel();
        }, 100);
    });
}

// Lightbox functionality for gallery preview
let currentLightboxIndex = 0;
const galleryImages = <?php echo json_encode(array_map(function($img) {
    return [
        'src' => '/gym-project/public/assets/images/gallery/' . $img['filename'],
        'caption' => $img['caption']
    ];
}, $featuredGallery)); ?>;

function openLightbox(index) {
    currentLightboxIndex = index;
    
    // Creeaza lightbox-ul daca nu exista
    let lightbox = document.getElementById('galleryLightbox');
    if (!lightbox) {
        lightbox = createLightbox();
    }
    
    showLightboxImage();
    lightbox.classList.add('active');
    document.body.classList.add('lightbox-open');
}

function createLightbox() {
    const lightbox = document.createElement('div');
    lightbox.id = 'galleryLightbox';
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
        <div class="lightbox-overlay" onclick="closeLightbox()"></div>
        <div class="lightbox-content">
            <button class="lightbox-close" onclick="closeLightbox()">
                <i class="fas fa-times"></i>
            </button>
            <button class="lightbox-nav prev" onclick="previousImage()">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="lightbox-nav next" onclick="nextImage()">
                <i class="fas fa-chevron-right"></i>
            </button>
            <img class="lightbox-image" src="" alt="">
            <div class="lightbox-caption"></div>
        </div>
    `;
    document.body.appendChild(lightbox);
    return lightbox;
}

function showLightboxImage() {
    const image = document.querySelector('.lightbox-image');
    const caption = document.querySelector('.lightbox-caption');
    
    if (galleryImages[currentLightboxIndex]) {
        image.src = galleryImages[currentLightboxIndex].src;
        image.alt = galleryImages[currentLightboxIndex].caption;
        caption.textContent = galleryImages[currentLightboxIndex].caption;
    }
}

function closeLightbox() {
    const lightbox = document.getElementById('galleryLightbox');
    if (lightbox) {
        lightbox.classList.remove('active');
        document.body.classList.remove('lightbox-open');
    }
}

function nextImage() {
    currentLightboxIndex = (currentLightboxIndex + 1) % galleryImages.length;
    showLightboxImage();
}

function previousImage() {
    currentLightboxIndex = (currentLightboxIndex - 1 + galleryImages.length) % galleryImages.length;
    showLightboxImage();
}

// Keyboard navigation for lightbox
document.addEventListener('keydown', function(e) {
    const lightbox = document.getElementById('galleryLightbox');
    if (lightbox && lightbox.classList.contains('active')) {
        switch(e.key) {
            case 'Escape':
                closeLightbox();
                break;
            case 'ArrowLeft':
                previousImage();
                break;
            case 'ArrowRight':
                nextImage();
                break;
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>