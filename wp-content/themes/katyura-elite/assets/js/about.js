// ================================================
// KATYURA ELITE - About Page JavaScript
// Swiper.js Carousel Implementation
// ================================================

// Initialize Swiper carousel for atelier photos
document.addEventListener('DOMContentLoaded', () => {
    initAtelierSwiper();
    initTimelineAnimations();
});

// ============ ATELIER SWIPER CAROUSEL ============
function initAtelierSwiper() {
    const atelierSwiper = new Swiper('.atelierSwiper', {
        // Swiper configuration
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        grabCursor: true,

        // Autoplay
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },

        // Pagination
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
        },

        // Navigation
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },

        // Effects
        effect: 'slide',
        speed: 800,

        // Breakpoints for responsive design
        breakpoints: {
            // When window width is >= 640px
            640: {
                slidesPerView: 1,
                spaceBetween: 20,
            },
            // When window width is >= 768px
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            // When window width is >= 1024px
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
        },

        // Accessibility
        a11y: {
            prevSlideMessage: 'Previous slide',
            nextSlideMessage: 'Next slide',
        },

        // Keyboard control
        keyboard: {
            enabled: true,
            onlyInViewport: true,
        },

        // Mouse wheel control
        mousewheel: {
            forceToAxis: true,
        },

        // Events
        on: {
            init: function () {
                console.log('Atelier Swiper initialized');
            },
            slideChange: function () {
                // Optional: Add custom behavior on slide change
                // console.log('Slide changed to:', this.activeIndex);
            },
        },
    });

    // Optional: Pause autoplay on hover
    const swiperContainer = document.querySelector('.atelierSwiper');
    if (swiperContainer) {
        swiperContainer.addEventListener('mouseenter', () => {
            atelierSwiper.autoplay.stop();
        });

        swiperContainer.addEventListener('mouseleave', () => {
            atelierSwiper.autoplay.start();
        });
    }
}

// ============ TIMELINE ANIMATIONS ============
function initTimelineAnimations() {
    // Add intersection observer for timeline items
    if ('IntersectionObserver' in window) {
        const timelineItems = document.querySelectorAll('.timeline-item');

        const timelineObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    // Add animation delay based on index
                    entry.target.style.animation = `fadeInTimeline 0.8s ease-out ${index * 0.1}s both`;
                    timelineObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.2,
            rootMargin: '0px 0px -100px 0px'
        });

        timelineItems.forEach(item => {
            timelineObserver.observe(item);
        });
    }
}

// Add timeline animation keyframes
const style = document.createElement('style');
style.textContent = `
    @keyframes fadeInTimeline {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
`;
document.head.appendChild(style);

// ============ STATS COUNTER ANIMATION ============
function initStatsCounter() {
    const statNumbers = document.querySelectorAll('.stat-number');

    if ('IntersectionObserver' in window) {
        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    statsObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.5
        });

        statNumbers.forEach(stat => {
            statsObserver.observe(stat);
        });
    }
}

function animateCounter(element) {
    const text = element.textContent;
    const hasPlus = text.includes('+');
    const hasPercent = text.includes('%');
    const number = parseInt(text.replace(/\D/g, ''));

    if (isNaN(number)) return;

    const duration = 2000; // 2 seconds
    const steps = 60;
    const increment = number / steps;
    let current = 0;

    const timer = setInterval(() => {
        current += increment;
        if (current >= number) {
            current = number;
            clearInterval(timer);
        }

        let displayText = Math.floor(current).toString();
        if (hasPlus) displayText += '+';
        if (hasPercent) displayText += '%';

        element.textContent = displayText;
    }, duration / steps);
}

// Initialize stats counter on page load
document.addEventListener('DOMContentLoaded', initStatsCounter);

// ============ PHILOSOPHY CARDS HOVER EFFECT ============
function initPhilosophyCards() {
    const cards = document.querySelectorAll('.philosophy-card');

    cards.forEach(card => {
        card.addEventListener('mouseenter', function () {
            // Add glow effect
            this.style.boxShadow = '0 20px 60px rgba(212, 175, 55, 0.3)';
        });

        card.addEventListener('mouseleave', function () {
            // Reset shadow
            this.style.boxShadow = '';
        });
    });
}

document.addEventListener('DOMContentLoaded', initPhilosophyCards);

// ============ SMOOTH SCROLL FOR CTA BUTTONS ============
function initCTAButtons() {
    const ctaButtons = document.querySelectorAll('.cta-section .btn');

    ctaButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            // Add ripple effect
            const ripple = document.createElement('span');
            ripple.style.cssText = `
                position: absolute;
                width: 100px;
                height: 100px;
                background: rgba(255, 255, 255, 0.3);
                border-radius: 50%;
                transform: translate(-50%, -50%) scale(0);
                animation: ripple 0.6s ease-out;
                pointer-events: none;
            `;

            const rect = this.getBoundingClientRect();
            ripple.style.left = (e.clientX - rect.left) + 'px';
            ripple.style.top = (e.clientY - rect.top) + 'px';

            this.appendChild(ripple);

            setTimeout(() => ripple.remove(), 600);
        });
    });
}

// Add ripple animation
const rippleStyle = document.createElement('style');
rippleStyle.textContent = `
    @keyframes ripple {
        to {
            transform: translate(-50%, -50%) scale(4);
            opacity: 0;
        }
    }
    
    .btn {
        position: relative;
        overflow: hidden;
    }
`;
document.head.appendChild(rippleStyle);

document.addEventListener('DOMContentLoaded', initCTAButtons);

// ============ DESIGNER IMAGE PARALLAX ============
function initDesignerParallax() {
    const designerImage = document.querySelector('.designer-img');

    if (!designerImage) return;

    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const imagePosition = designerImage.getBoundingClientRect().top + window.pageYOffset;
        const windowHeight = window.innerHeight;

        if (scrolled > imagePosition - windowHeight && scrolled < imagePosition + windowHeight) {
            const parallaxSpeed = 0.3;
            const yPos = -(scrolled - imagePosition) * parallaxSpeed;
            designerImage.style.transform = `translateY(${yPos}px)`;
        }
    });
}

document.addEventListener('DOMContentLoaded', initDesignerParallax);

// ============ LAZY LOAD BACKGROUND IMAGES ============
function initLazyBackgrounds() {
    if ('IntersectionObserver' in window) {
        const lazyBackgrounds = document.querySelectorAll('[data-bg]');

        const bgObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const bgUrl = element.getAttribute('data-bg');
                    if (bgUrl) {
                        element.style.backgroundImage = `url('${bgUrl}')`;
                        element.removeAttribute('data-bg');
                    }
                    bgObserver.unobserve(element);
                }
            });
        });

        lazyBackgrounds.forEach(bg => {
            bgObserver.observe(bg);
        });
    }
}

document.addEventListener('DOMContentLoaded', initLazyBackgrounds);

// ============ PAGE TRANSITION EFFECT ============
function initPageTransition() {
    // Add fade-in effect when page loads
    document.body.style.opacity = '0';

    window.addEventListener('load', () => {
        document.body.style.transition = 'opacity 0.5s ease';
        document.body.style.opacity = '1';
    });
}

initPageTransition();

// ============ CONSOLE BRANDING ============
console.log('%c About KATYURA ELITE ', 'background: linear-gradient(135deg, #d4af37, #c9a96e); color: #1a1614; font-size: 16px; font-weight: bold; padding: 8px 16px; border-radius: 4px;');
console.log('%c Meet Yogesh Katyura - Designer & Visionary ', 'color: #c9a96e; font-size: 12px; font-style: italic;');

// ============ EXPORT FUNCTIONS ============
window.atelierSwiper = initAtelierSwiper;
window.initStatsCounter = initStatsCounter;
