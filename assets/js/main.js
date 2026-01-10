// ================================================
// KATYURA ELITE - Main JavaScript
// Premium Luxury Couture Website
// ================================================

// ============ INITIALIZATION ============
document.addEventListener('DOMContentLoaded', () => {
    initAOS();
    initHeader();
    initMobileNav();
    initNewsletterForm();
    initLightbox();
    initSmoothScroll();
    initHeroSlider(); // Initialize hero slider
});

// ============ AOS ANIMATION LIBRARY ============
function initAOS() {
    AOS.init({
        duration: 1000,
        easing: 'ease-out-cubic',
        once: true,
        offset: 100,
        delay: 50,
    });
}

// ============ HEADER SCROLL EFFECT ============
function initHeader() {
    const header = document.getElementById('header');
    let lastScroll = 0;

    window.addEventListener('scroll', () => {
        const currentScroll = window.pageYOffset;

        // Add scrolled class for background effect
        if (currentScroll > 100) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }

        lastScroll = currentScroll;
    });
}

// ============ MOBILE NAVIGATION ============
function initMobileNav() {
    const navToggle = document.getElementById('nav-toggle');
    const navMenu = document.getElementById('nav-menu');
    const navLinks = document.querySelectorAll('.nav-link');

    if (!navToggle || !navMenu) return;

    // Toggle mobile menu
    navToggle.addEventListener('click', () => {
        navMenu.classList.toggle('active');

        // Animate hamburger icon
        const icon = navToggle.querySelector('i');
        if (navMenu.classList.contains('active')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }

        // Prevent body scroll when menu is open
        document.body.style.overflow = navMenu.classList.contains('active') ? 'hidden' : '';
    });

    // Close menu when clicking on a link
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
            navToggle.querySelector('i').classList.remove('fa-times');
            navToggle.querySelector('i').classList.add('fa-bars');
            document.body.style.overflow = '';
        });
    });

    // Close menu when clicking outside
    document.addEventListener('click', (e) => {
        if (!navMenu.contains(e.target) && !navToggle.contains(e.target)) {
            navMenu.classList.remove('active');
            navToggle.querySelector('i').classList.remove('fa-times');
            navToggle.querySelector('i').classList.add('fa-bars');
            document.body.style.overflow = '';
        }
    });
}

// ============ NEWSLETTER FORM ============
function initNewsletterForm() {
    const form = document.getElementById('newsletter-form');

    if (!form) return;

    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const emailInput = form.querySelector('input[type="email"]');
        const email = emailInput.value.trim();

        if (!isValidEmail(email)) {
            showNotification('Please enter a valid email address', 'error');
            return;
        }

        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.textContent;
        submitBtn.classList.add('loading');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Subscribing...';

        // Simulate API call (replace with actual API endpoint)
        setTimeout(() => {
            showNotification('Thank you for subscribing to KATYURA ELITE!', 'success');
            emailInput.value = '';
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }, 1500);
    });
}

// ============ EMAIL VALIDATION ============
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// ============ NOTIFICATION SYSTEM ============
function showNotification(message, type = 'info') {
    // Remove existing notification if any
    const existingNotification = document.querySelector('.notification');
    if (existingNotification) {
        existingNotification.remove();
    }

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas ${getNotificationIcon(type)}"></i>
            <span>${message}</span>
        </div>
        <button class="notification-close" onclick="this.parentElement.remove()">
            <i class="fas fa-times"></i>
        </button>
    `;

    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${type === 'success' ? 'linear-gradient(135deg, #10b981, #059669)' : type === 'error' ? 'linear-gradient(135deg, #ef4444, #dc2626)' : 'linear-gradient(135deg, #3b82f6, #2563eb)'};
        color: white;
        padding: 1rem 1.5rem;
        border-radius: 8px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        z-index: 10000;
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
    `;

    document.body.appendChild(notification);

    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-out';
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

function getNotificationIcon(type) {
    switch (type) {
        case 'success': return 'fa-check-circle';
        case 'error': return 'fa-exclamation-circle';
        case 'warning': return 'fa-exclamation-triangle';
        default: return 'fa-info-circle';
    }
}

// ============ LIGHTBOX FUNCTIONALITY ============
let currentLightboxIndex = 0;
const lightboxImages = [
    { src: 'assets/images/collection_midnight_serenade_1767864314228.png', alt: 'Midnight Serenade - Evening Collection' },
    { src: 'assets/images/collection_ethereal_dream_1767864334605.png', alt: 'Ethereal Dream - Bridal Collection' },
    { src: 'assets/images/collection_golden_horizon_1767864357028.png', alt: 'Golden Horizon - Resort Collection' },
    { src: 'assets/images/collection_royal_mystique_1767864418709.png', alt: 'Royal Mystique - Evening Collection' }
];

function initLightbox() {
    // Add CSS animations for lightbox
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100px);
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes zoomIn {
            from {
                opacity: 0;
                transform: scale(0.8);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    `;
    document.head.appendChild(style);

    // Close lightbox with Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeLightbox();
        } else if (e.key === 'ArrowLeft') {
            prevImage();
        } else if (e.key === 'ArrowRight') {
            nextImage();
        }
    });
}

function openLightbox(index) {
    currentLightboxIndex = index;
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');

    if (!lightbox || !lightboxImage) return;

    // Set image source (using placeholder gradient for now)
    const imageData = lightboxImages[index];
    lightboxImage.src = imageData.src;
    lightboxImage.alt = imageData.alt;

    // For demo purposes, if image fails to load, use a gradient background
    lightboxImage.onerror = function () {
        this.style.width = '800px';
        this.style.height = '600px';
        this.style.background = getPlaceholderGradient(index);
        this.src = '';
    };

    lightbox.classList.add('active');
    document.body.style.overflow = 'hidden';

    // Animate lightbox content
    const lightboxContent = lightbox.querySelector('.lightbox-content');
    lightboxContent.style.animation = 'zoomIn 0.3s ease-out';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    if (!lightbox) return;

    lightbox.classList.remove('active');
    document.body.style.overflow = '';
}

function prevImage() {
    currentLightboxIndex = (currentLightboxIndex - 1 + lightboxImages.length) % lightboxImages.length;
    updateLightboxImage();
}

function nextImage() {
    currentLightboxIndex = (currentLightboxIndex + 1) % lightboxImages.length;
    updateLightboxImage();
}

function updateLightboxImage() {
    const lightboxImage = document.getElementById('lightbox-image');
    if (!lightboxImage) return;

    const imageData = lightboxImages[currentLightboxIndex];

    // Fade out
    lightboxImage.style.opacity = '0';

    setTimeout(() => {
        lightboxImage.src = imageData.src;
        lightboxImage.alt = imageData.alt;

        lightboxImage.onerror = function () {
            this.style.width = '800px';
            this.style.height = '600px';
            this.style.background = getPlaceholderGradient(currentLightboxIndex);
            this.src = '';
        };

        // Fade in
        lightboxImage.style.opacity = '1';
    }, 200);
}

function getPlaceholderGradient(index) {
    const gradients = [
        'linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%)',
        'linear-gradient(135deg, #ffe5e5 0%, #ffcccc 50%, #ffb3b3 100%)',
        'linear-gradient(135deg, #ffd700 0%, #ffed4e 50%, #ffd700 100%)',
        'linear-gradient(135deg, #4a0e4e 0%, #7b1fa2 50%, #4a0e4e 100%)'
    ];
    return gradients[index % gradients.length];
}

// ============ SMOOTH SCROLL ============
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');

            // Skip if href is just "#"
            if (href === '#') {
                e.preventDefault();
                return;
            }

            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();

                const headerHeight = document.getElementById('header')?.offsetHeight || 0;
                const targetPosition = target.offsetTop - headerHeight - 20;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
}

// ============ LAZY LOADING IMAGES ============
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    observer.unobserve(img);
                }
            }
        });
    });

    document.querySelectorAll('img.lazy').forEach(img => {
        imageObserver.observe(img);
    });
}

// ============ PARALLAX EFFECT (Hero Section) ============
window.addEventListener('scroll', () => {
    const scrolled = window.pageYOffset;
    const hero = document.querySelector('.hero');

    if (hero && scrolled < window.innerHeight) {
        hero.style.transform = `translateY(${scrolled * 0.5}px)`;
        hero.style.opacity = 1 - (scrolled / window.innerHeight);
    }
});

// ============ ACTIVE NAV LINK ON SCROLL ============
function updateActiveNavLink() {
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    let current = '';
    const scrollY = window.pageYOffset;

    sections.forEach(section => {
        const sectionTop = section.offsetTop - 150;
        const sectionHeight = section.offsetHeight;

        if (scrollY >= sectionTop && scrollY < sectionTop + sectionHeight) {
            current = section.getAttribute('id');
        }
    });

    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}` ||
            (link.getAttribute('href') === 'index.html' && current === 'hero')) {
            link.classList.add('active');
        }
    });
}

window.addEventListener('scroll', updateActiveNavLink);

// ============ PERFORMANCE OPTIMIZATION ============
// Debounce function for scroll events
function debounce(func, wait = 10, immediate = true) {
    let timeout;
    return function () {
        const context = this;
        const args = arguments;

        const later = function () {
            timeout = null;
            if (!immediate) func.apply(context, args);
        };

        const callNow = immediate && !timeout;
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);

        if (callNow) func.apply(context, args);
    };
}

// Optimized scroll handler
const optimizedScroll = debounce(() => {
    updateActiveNavLink();
});

window.addEventListener('scroll', optimizedScroll);

// ============ PRELOAD CRITICAL RESOURCES ============
function preloadCriticalResources() {
    // Preload hero image
    const heroImage = new Image();
    heroImage.src = 'assets/images/hero/astra-noir.jpg';

    // Preload fonts are already handled in HTML link tags
}

// ============ PAGE LOAD ANIMATION ============
window.addEventListener('load', () => {
    document.body.classList.add('loaded');
    preloadCriticalResources();
});

// ============ HERO SLIDER ============
function initHeroSlider() {
    // Check if slider element exists
    const sliderEl = document.querySelector('.heroSwiper');
    if (!sliderEl) return;

    const heroSwiper = new Swiper('.heroSwiper', {
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
        speed: 1000,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.hero-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.hero-nav-next',
            prevEl: '.hero-nav-prev',
        },
        loop: true,
        // Add parallax effect to content
        on: {
            slideChangeTransitionStart: function () {
                const activeSlide = this.slides[this.activeIndex];
                const content = activeSlide.querySelector('.hero-content');

                // Reset animation
                if (content) {
                    content.style.opacity = '0';
                    content.style.transform = 'translateY(20px)';
                }
            },
            slideChangeTransitionEnd: function () {
                const activeSlide = this.slides[this.activeIndex];
                const content = activeSlide.querySelector('.hero-content');

                // Trigger animation
                if (content) {
                    content.style.transition = 'all 0.8s ease-out';
                    content.style.opacity = '1';
                    content.style.transform = 'translateY(0)';
                }
            }
        }
    });
}

console.log('%c KATYURA ELITE ', 'background: linear-gradient(135deg, #d4af37, #c9a96e); color: #1a1614; font-size: 20px; font-weight: bold; padding: 10px 20px; border-radius: 5px;');
console.log('%c Luxury Crafted for the Exceptional Woman ', 'color: #c9a96e; font-size: 14px; font-style: italic;');
console.log('%c Designed by Yogesh Katyura ', 'color: #6b6561; font-size: 12px;');

// ============ EXPORT FUNCTIONS FOR GLOBAL USE ============
window.openLightbox = openLightbox;
window.closeLightbox = closeLightbox;
window.prevImage = prevImage;
window.nextImage = nextImage;
window.showNotification = showNotification;

// ============ PRODUCT CAROUSEL SCROLL ============
function scrollCarousel(direction) {
    const carousel = document.getElementById('productCarousel');
    if (!carousel) return;
    
    const scrollAmount = 340; // Card width + gap
    
    if (direction === 'left') {
        carousel.scrollBy({
            left: -scrollAmount,
            behavior: 'smooth'
        });
    } else {
        carousel.scrollBy({
            left: scrollAmount,
            behavior: 'smooth'
        });
    }
}

// Initialize carousel arrow visibility
function initCarouselArrows() {
    const carousel = document.getElementById('productCarousel');
    const prevBtn = document.querySelector('.carousel-nav-prev');
    const nextBtn = document.querySelector('.carousel-nav-next');
    
    if (!carousel || !prevBtn || !nextBtn) return;
    
    function updateArrowVisibility() {
        if (carousel.scrollLeft <= 0) {
            prevBtn.style.opacity = '0.3';
            prevBtn.style.pointerEvents = 'none';
        } else {
            prevBtn.style.opacity = '1';
            prevBtn.style.pointerEvents = 'all';
        }
        
        if (carousel.scrollLeft + carousel.clientWidth >= carousel.scrollWidth - 10) {
            nextBtn.style.opacity = '0.3';
            nextBtn.style.pointerEvents = 'none';
        } else {
            nextBtn.style.opacity = '1';
            nextBtn.style.pointerEvents = 'all';
        }
    }
    
    carousel.addEventListener('scroll', updateArrowVisibility);
    updateArrowVisibility();
}

setTimeout(initCarouselArrows, 500);
window.scrollCarousel = scrollCarousel;
