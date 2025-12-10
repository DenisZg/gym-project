<?php
/**
 * Galeria completă cu toate imaginile facilităților
 */

require_once __DIR__ . '/../php/functions.php';
require_once __DIR__ . '/../php/db.php';
require_once __DIR__ . '/../php/auth.php';

$pageTitle = 'Galeria Facilităților';

// Preluarea tuturor imaginilor din galerie
try {
    $query = "SELECT * FROM gallery ORDER BY is_featured DESC, uploaded_at DESC";
    $galleryImages = executeQuery($query)->fetchAll();
} catch (Exception $e) {
    error_log("Gallery error: " . $e->getMessage());
    $galleryImages = [];
}

// Dacă nu avem imagini în baza de date, folosim imaginile din folder
if (empty($galleryImages)) {
    $galleryFolder = __DIR__ . '/assets/images/gallery/';
    if (is_dir($galleryFolder)) {
        $files = array_diff(scandir($galleryFolder), array('..', '.'));
        $galleryImages = [];
        foreach ($files as $file) {
            if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $galleryImages[] = [
                    'filename' => $file,
                    'caption' => ucfirst(str_replace(['-', '_'], ' ', pathinfo($file, PATHINFO_FILENAME))),
                    'category' => 'facility',
                    'is_featured' => 0
                ];
            }
        }
    }
}

include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="page-hero">
    <div class="hero-background">
        <img src="https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Galeria facilităților">
        <div class="hero-overlay"></div>
    </div>
    <div class="container">
        <div class="hero-content text-center">
            <h1>Galeria Facilităților</h1>
            <p>Explorează facilitatea noastră de fitness de ultimă generație</p>
            <nav class="breadcrumb">
                <a href="index.php">Acasă</a>
                <span>/</span>
                <span>Galerie</span>
            </nav>
        </div>
    </div>
</section>

<!-- Galeria principală -->
<section class="gallery-main-section">
    <div class="container">
        <?php if (!empty($galleryImages)): ?>
            <!-- Filtre categorii -->
            <div class="gallery-filters text-center" data-aos="fade-up">
                <button class="filter-btn active" data-filter="all">Toate</button>
                <button class="filter-btn" data-filter="facility">Facilități</button>
                <button class="filter-btn" data-filter="equipment">Echipamente</button>
                <button class="filter-btn" data-filter="classes">Clase</button>
                <button class="filter-btn" data-filter="training">Antrenament</button>
            </div>
            
            <!-- Grid-ul cu imagini -->
            <div class="gallery-grid-full">
                <?php foreach ($galleryImages as $index => $image): ?>
                    <div class="gallery-item-full" 
                         data-category="<?php echo esc($image['category'] ?? 'facility'); ?>"
                         data-aos="fade-up" 
                         data-aos-delay="<?php echo ($index % 12) * 50; ?>">
                        <div class="gallery-image-container">
                            <img src="/gym-project/public/assets/images/gallery/<?php echo esc($image['filename']); ?>" 
                                 alt="<?php echo esc($image['caption']); ?>"
                                 onclick="openGalleryLightbox(<?php echo $index; ?>)">
                            <div class="gallery-item-overlay">
                                <div class="overlay-content">
                                    <i class="fas fa-expand"></i>
                                    <h4><?php echo esc($image['caption']); ?></h4>
                                    <?php if (!empty($image['category'])): ?>
                                        <span class="category-badge"><?php echo esc(ucfirst($image['category'])); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="no-gallery text-center" data-aos="fade-up">
                <i class="fas fa-images"></i>
                <h3>Nu sunt imagini disponibile</h3>
                <p>Galeria va fi populată în curând cu imagini ale facilităților noastre.</p>
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Înapoi la Prima Pagină
                </a>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- CTA Section -->
<section class="gallery-cta-section">
    <div class="container">
        <div class="cta-content text-center" data-aos="fade-up">
            <h2>Gata să Experimentezi Aceste Facilități?</h2>
            <p>Rezervă o încercare gratuită și descoperă de ce suntem cea mai bună alegere pentru fitness-ul tău.</p>
            <div class="cta-buttons">
                <a href="contact.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-calendar-check"></i> Rezervă Încercare Gratuită
                </a>
                <a href="index.php#membership" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-eye"></i> Vezi Planurile
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox pentru galerie -->
<div id="galleryLightbox" class="lightbox">
    <div class="lightbox-overlay" onclick="closeGalleryLightbox()"></div>
    <div class="lightbox-container">
        <button class="lightbox-close" onclick="closeGalleryLightbox()" aria-label="Închide">
            <i class="fas fa-times"></i>
        </button>
        <button class="lightbox-prev" onclick="prevGalleryImage()" aria-label="Imaginea anterioară">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button class="lightbox-next" onclick="nextGalleryImage()" aria-label="Imaginea următoare">
            <i class="fas fa-chevron-right"></i>
        </button>
        <div class="lightbox-content">
            <img class="lightbox-image" src="" alt="">
            <div class="lightbox-info">
                <div class="lightbox-caption"></div>
                <div class="lightbox-category"></div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gallery data
    const galleryData = <?php echo json_encode($galleryImages); ?>;
    let currentImageIndex = 0;
    let filteredImages = galleryData;
    
    // Filter functionality
    const filterBtns = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item-full');
    
    filterBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Actualizeaza butonul activ
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            // Filter images
            galleryItems.forEach(item => {
                const category = item.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    item.style.display = 'block';
                    setTimeout(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
            
            // Actualizeaza array-ul imaginilor filtrate pentru lightbox
            if (filter === 'all') {
                filteredImages = galleryData;
            } else {
                filteredImages = galleryData.filter(img => (img.category || 'facility') === filter);
            }
        });
    });
    
    // Lightbox functionality
    window.openGalleryLightbox = function(index) {
        currentImageIndex = index;
        const lightbox = document.getElementById('galleryLightbox');
        updateLightboxImage();
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    };
    
    window.closeGalleryLightbox = function() {
        const lightbox = document.getElementById('galleryLightbox');
        lightbox.classList.remove('active');
        document.body.style.overflow = 'auto';
    };
    
    window.nextGalleryImage = function() {
        currentImageIndex = (currentImageIndex + 1) % galleryData.length;
        updateLightboxImage();
    };
    
    window.prevGalleryImage = function() {
        currentImageIndex = (currentImageIndex - 1 + galleryData.length) % galleryData.length;
        updateLightboxImage();
    };
    
    function updateLightboxImage() {
        const image = document.querySelector('.lightbox-image');
        const caption = document.querySelector('.lightbox-caption');
        const category = document.querySelector('.lightbox-category');
        
        if (galleryData[currentImageIndex]) {
            const imgData = galleryData[currentImageIndex];
            image.src = '/gym-project/public/assets/images/gallery/' + imgData.filename;
            image.alt = imgData.caption || imgData.filename;
            caption.textContent = imgData.caption || imgData.filename;
            category.textContent = imgData.category ? imgData.category.toUpperCase() : 'FACILITĂȚI';
        }
    }
    
    // Keyboard navigation
    document.addEventListener('keydown', function(e) {
        const lightbox = document.getElementById('galleryLightbox');
        if (lightbox.classList.contains('active')) {
            if (e.key === 'Escape') {
                closeGalleryLightbox();
            } else if (e.key === 'ArrowLeft') {
                prevGalleryImage();
            } else if (e.key === 'ArrowRight') {
                nextGalleryImage();
            }
        }
    });
    
    // AOS Animation
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-out-back',
            once: true
        });
    }
});
</script>

<style>
/* Gallery specific styles */
.page-hero {
    height: 60vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.hero-background img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
}

.hero-content {
    position: relative;
    z-index: 2;
}

.breadcrumb {
    margin-top: 1rem;
}

.breadcrumb a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
}

.breadcrumb a:hover {
    color: white;
}

.gallery-main-section {
    padding: 4rem 0;
}

.gallery-filters {
    margin-bottom: 3rem;
}

.filter-btn {
    background: transparent;
    border: 2px solid var(--border-color);
    padding: 0.75rem 1.5rem;
    margin: 0 0.5rem;
    border-radius: 25px;
    cursor: pointer;
    transition: all 0.3s ease;
    color: var(--text-color);
}

.filter-btn:hover,
.filter-btn.active {
    background: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.gallery-grid-full {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.gallery-item-full {
    position: relative;
    overflow: hidden;
    border-radius: var(--element-radius);
    box-shadow: var(--shadow-sm);
    transition: all 0.3s ease;
    cursor: pointer;
}

.gallery-item-full:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.gallery-image-container {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.gallery-image-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item-full:hover img {
    transform: scale(1.1);
}

.gallery-item-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.gallery-item-full:hover .gallery-item-overlay {
    opacity: 1;
}

.overlay-content {
    text-align: center;
    color: white;
}

.overlay-content i {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: var(--primary-color);
}

.overlay-content h4 {
    margin: 0 0 0.5rem 0;
    font-size: 1.1rem;
}

.category-badge {
    background: var(--primary-color);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.gallery-cta-section {
    background: var(--surface-color);
    padding: 4rem 0;
}

.cta-buttons {
    margin-top: 2rem;
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.no-gallery {
    padding: 4rem 0;
}

.no-gallery i {
    font-size: 4rem;
    color: var(--text-muted);
    margin-bottom: 2rem;
}

.lightbox-info {
    margin-top: 1rem;
    text-align: center;
}

.lightbox-category {
    color: var(--primary-color);
    font-weight: 600;
    font-size: 0.875rem;
    margin-top: 0.5rem;
}

@media (max-width: 768px) {
    .gallery-grid-full {
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }
    
    .filter-btn {
        margin: 0.25rem;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
}
</style>

<?php include 'includes/footer.php'; ?>