// DOM Elements

const navMenu = document.querySelector('.nav-menu');
const header = document.querySelector('.header');
const heroParticles = document.querySelector('.hero-particles');



// Header scroll effect
let lastScrollY = window.scrollY;

window.addEventListener('scroll', () => {
    const currentScrollY = window.scrollY;
    
    // Header background change
    if (currentScrollY > 100) {
        header?.classList.add('scrolled');
    } else {
        header?.classList.remove('scrolled');
    }
    
    // Parallax effect for hero particles
    if (heroParticles) {
        const scrolled = currentScrollY * 0.5;
        heroParticles.style.transform = `translateY(${scrolled}px)`;
    }
    
    lastScrollY = currentScrollY;
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const headerHeight = header?.offsetHeight || 0;
            const targetPosition = target.offsetTop - headerHeight;
            
            window.scrollTo({
                top: targetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// Testimonials Slider

 document.addEventListener('DOMContentLoaded', function () {
    const track = document.getElementById('sliderTrack');
    const slides = document.querySelectorAll('.testimonial-slide');
    const indicators = document.querySelectorAll('.indicator');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    let currentSlide = 0;
    let autoSlideInterval;

    function updateSlider(index) {
      const percentage = -(index * 100);
      track.style.transform = `translateX(${percentage}%)`;
      slides.forEach(slide => slide.classList.remove('active'));
      slides[index].classList.add('active');
      indicators.forEach(ind => ind.classList.remove('active'));
      indicators[index].classList.add('active');
      currentSlide = index;
    }

    function nextSlide() {
      const nextIndex = (currentSlide + 1) % slides.length;
      updateSlider(nextIndex);
      resetAutoSlide();
    }

    function prevSlide() {
      const prevIndex = (currentSlide - 1 + slides.length) % slides.length;
      updateSlider(prevIndex);
      resetAutoSlide();
    }

    function startAutoSlide() {
      autoSlideInterval = setInterval(() => {
        nextSlide();
      }, 5000);
    }

    function resetAutoSlide() {
      clearInterval(autoSlideInterval);
      startAutoSlide();
    }

    // Initialize slider
    updateSlider(0);
    startAutoSlide();

    nextBtn.addEventListener('click', nextSlide);
    prevBtn.addEventListener('click', prevSlide);

    indicators.forEach((indicator, index) => {
      indicator.addEventListener('click', () => {
        updateSlider(index);
        resetAutoSlide();
      });
    });
  });
// Gallery Filter
class GalleryFilter {
    constructor() {
        this.filterBtns = document.querySelectorAll('.filter-btn');
        this.galleryItems = document.querySelectorAll('.gallery-item');
        
        this.init();
    }
    
    init() {
        this.filterBtns.forEach(btn => {
            btn.addEventListener('click', (e) => {
                this.setActiveFilter(e.target);
                this.filterItems(e.target.dataset.filter);
            });
        });
        
        // Add click event for gallery lightbox
        this.galleryItems.forEach(item => {
            item.addEventListener('click', () => this.openLightbox(item));
        });
    }
    
    setActiveFilter(activeBtn) {
        this.filterBtns.forEach(btn => btn.classList.remove('active'));
        activeBtn.classList.add('active');
    }
    
    filterItems(filter) {
        this.galleryItems.forEach(item => {
            const category = item.dataset.category;
            const shouldShow = filter === 'all' || category === filter;
            
            item.style.display = shouldShow ? 'block' : 'none';
            
            if (shouldShow) {
                item.style.animation = 'fadeInUp 0.6s ease forwards';
            }
        });
    }
    
    
    openLightbox(item) {
        const img = item.querySelector('img');
        const lightbox = document.createElement('div');
        lightbox.className = 'lightbox';
        lightbox.innerHTML = `
            <div class="lightbox-content">
                <img src="${img.src}" alt="${img.alt}">
                <button class="lightbox-close">&times;</button>
            </div>
        `;
        
        document.body.appendChild(lightbox);
        document.body.style.overflow = 'hidden';
        
        // Close lightbox events
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox || e.target.classList.contains('lightbox-close')) {
                this.closeLightbox(lightbox);
            }
        });
        
        // ESC key to close
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeLightbox(lightbox);
            }
        });
    }
    
    closeLightbox(lightbox) {
        lightbox.style.opacity = '0';
        setTimeout(() => {
            document.body.removeChild(lightbox);
            document.body.style.overflow = 'auto';
        }, 300);
    }
}

// Music Player for DJ Sets
class MusicPlayer {
    constructor() {
        this.currentTrack = null;
        this.isPlaying = false;
        this.playBtns = document.querySelectorAll('.track-play-btn');
        this.progressBars = document.querySelectorAll('.progress-fill');
        
        this.init();
    }
    
    init() {
        this.playBtns.forEach((btn, index) => {
            btn.addEventListener('click', () => this.togglePlay(btn, index));
        });
    }
    
    togglePlay(btn, trackIndex) {
        const icon = btn.querySelector('i');
        const progressBar = btn.closest('.track-item').querySelector('.progress-fill');
        
        // Stop all other tracks
        this.stopAllTracks();
        
        if (this.currentTrack === trackIndex && this.isPlaying) {
            // Pause current track
            this.pauseTrack(btn, progressBar);
        } else {
            // Play selected track
            this.playTrack(btn, progressBar, trackIndex);
        }
    }
    
    playTrack(btn, progressBar, trackIndex) {
        const icon = btn.querySelector('i');
        icon.classList.remove('fa-play');
        icon.classList.add('fa-pause');
        
        this.currentTrack = trackIndex;
        this.isPlaying = true;
        
        // Animate progress bar
        this.animateProgress(progressBar);
        
        // Add playing class to track item
        btn.closest('.track-item').classList.add('playing');
    }
    
    pauseTrack(btn, progressBar) {
        const icon = btn.querySelector('i');
        icon.classList.remove('fa-pause');
        icon.classList.add('fa-play');
        
        this.isPlaying = false;
        
        // Stop progress animation
        progressBar.style.animation = 'none';
        
        // Remove playing class
        btn.closest('.track-item').classList.remove('playing');
    }
    
    stopAllTracks() {
        this.playBtns.forEach(btn => {
            const icon = btn.querySelector('i');
            const progressBar = btn.closest('.track-item').querySelector('.progress-fill');
            
            icon.classList.remove('fa-pause');
            icon.classList.add('fa-play');
            progressBar.style.animation = 'none';
            btn.closest('.track-item').classList.remove('playing');
        });
        
        this.isPlaying = false;
    }
    
    animateProgress(progressBar) {
        progressBar.style.animation = 'progressAnimation 30s linear infinite';
    }
}

// Video Player
class VideoPlayer {
    constructor() {
        this.playBtn = document.querySelector('.video-play-btn');
        this.videoContainer = document.querySelector('.video-container');
        
        this.init();
    }
    
    init() {
        this.playBtn?.addEventListener('click', () => {
            this.openVideoModal();
        });
    }
    
    openVideoModal() {
        const modal = document.createElement('div');
        modal.className = 'video-modal';
        modal.innerHTML = `
            <div class="video-modal-content">
                <video controls autoplay>
                    <source src="#" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <button class="video-modal-close">&times;</button>
            </div>
        `;
        
        document.body.appendChild(modal);
        document.body.style.overflow = 'hidden';
        
        // Close modal events
        modal.addEventListener('click', (e) => {
            if (e.target === modal || e.target.classList.contains('video-modal-close')) {
                this.closeVideoModal(modal);
            }
        });
    }
    
    closeVideoModal(modal) {
        const video = modal.querySelector('video');
        video.pause();
        
        modal.style.opacity = '0';
        setTimeout(() => {
            document.body.removeChild(modal);
            document.body.style.overflow = 'auto';
        }, 300);
    }
}

// Scroll Animation Observer
class ScrollAnimations {
    constructor() {
        this.observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        this.observer = new IntersectionObserver(
            this.handleIntersection.bind(this),
            this.observerOptions
        );
        
        this.init();
    }
    
    init() {
        // Elements to animate on scroll
        const animatedElements = document.querySelectorAll(
            '.feature-item, .gallery-item, .track-item, .testimonial-item, .section-header'
        );
        
        animatedElements.forEach(el => {
            el.classList.add('fade-in');
            this.observer.observe(el);
        });
    }
    
    handleIntersection(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                this.observer.unobserve(entry.target);
            }
        });
    }
}



// Initialize all components when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    
    new GalleryFilter();
    new MusicPlayer();
    new VideoPlayer();
    new ScrollAnimations();
  
    
 
    
 
});

