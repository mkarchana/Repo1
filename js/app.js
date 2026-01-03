/**
 * Lawyer + IT Consultant Premium Website
 * Main JavaScript File
 */

// ============================================
// NAVBAR SCROLL EFFECT
// ============================================

document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.querySelector('.rlk-navbar-wrapper');

    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Mobile menu toggle
    const mobileToggle = document.querySelector('.rlk-navbar-mobile-toggle');
    const mobileMenu = document.querySelector('.rlk-navbar-menu');

    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', function () {
            mobileMenu.classList.toggle('active');
        });
    }
});

// ============================================
// SMOOTH SCROLL REVEAL ANIMATIONS
// ============================================

const scrollRevealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('revealed');
        }
    });
}, {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
});

document.addEventListener('DOMContentLoaded', function () {
    const revealElements = document.querySelectorAll('.rlk-scroll-reveal');
    revealElements.forEach(el => scrollRevealObserver.observe(el));
});

// ============================================
// ANIMATED COUNTERS
// ============================================

function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);

    const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
            element.textContent = target + '+';
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(start) + '+';
        }
    }, 16);
}

const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting && !entry.target.dataset.animated) {
            const target = parseInt(entry.target.dataset.target);
            animateCounter(entry.target, target);
            entry.target.dataset.animated = 'true';
        }
    });
}, {
    threshold: 0.5
});

document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('.rlk-stat-number[data-target]');
    counters.forEach(counter => counterObserver.observe(counter));
});

// ============================================
// NOTIFICATION TICKER DUPLICATION
// ============================================

function setupNotificationTicker() {
    const tickerContainer = document.querySelector('.rlk-ticker-container');
    if (!tickerContainer) return;

    // Clone the container content for seamless loop
    const content = tickerContainer.innerHTML;
    tickerContainer.innerHTML = content + content;
}

document.addEventListener('DOMContentLoaded', setupNotificationTicker);

// ============================================
// MULTI-STEP CONTACT FORM
// ============================================

class MultiStepForm {
    constructor(formElement) {
        this.form = formElement;
        this.steps = this.form.querySelectorAll('.rlk-form-step');
        this.currentStep = 0;
        this.progressSteps = this.form.querySelectorAll('.rlk-form-progress-step');
        this.nextButtons = this.form.querySelectorAll('[data-next]');
        this.prevButtons = this.form.querySelectorAll('[data-prev]');

        this.init();
    }

    init() {
        this.showStep(0);

        this.nextButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (this.validateStep(this.currentStep)) {
                    this.nextStep();
                }
            });
        });

        this.prevButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                this.prevStep();
            });
        });

        // Form submission
        this.form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.submitForm();
        });
    }

    showStep(stepIndex) {
        this.steps.forEach((step, index) => {
            step.classList.toggle('active', index === stepIndex);
        });

        this.progressSteps.forEach((progressStep, index) => {
            progressStep.classList.remove('active', 'completed');
            if (index < stepIndex) {
                progressStep.classList.add('completed');
            } else if (index === stepIndex) {
                progressStep.classList.add('active');
            }
        });

        this.currentStep = stepIndex;
    }

    nextStep() {
        if (this.currentStep < this.steps.length - 1) {
            this.showStep(this.currentStep + 1);
        }
    }

    prevStep() {
        if (this.currentStep > 0) {
            this.showStep(this.currentStep - 1);
        }
    }

    validateStep(stepIndex) {
        const step = this.steps[stepIndex];
        const inputs = step.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                this.showError(input, 'This field is required');
            } else {
                this.clearError(input);
            }

            if (input.type === 'email' && !this.isValidEmail(input.value)) {
                isValid = false;
                this.showError(input, 'Please enter a valid email address');
            }
        });

        return isValid;
    }

    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    showError(input, message) {
        this.clearError(input);
        input.classList.add('error');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'rlk-form-error';
        errorDiv.textContent = message;
        input.parentElement.appendChild(errorDiv);
    }

    clearError(input) {
        input.classList.remove('error');
        const errorDiv = input.parentElement.querySelector('.rlk-form-error');
        if (errorDiv) {
            errorDiv.remove();
        }
    }

    async submitForm() {
        const formData = new FormData(this.form);
        const submitButton = this.form.querySelector('button[type="submit"]');

        submitButton.disabled = true;
        submitButton.textContent = 'Submitting...';

        try {
            const response = await fetch('/inquiry', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            const data = await response.json();

            if (data.success) {
                this.showSuccess(data.message);
                this.form.reset();
                this.showStep(0);
            } else {
                this.showErrors(data.errors);
            }
        } catch (error) {
            this.showError(null, 'An error occurred. Please try again.');
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Submit';
        }
    }

    showSuccess(message) {
        const successDiv = document.createElement('div');
        successDiv.className = 'rlk-form-success';
        successDiv.style.cssText = 'background-color: #10b981; color: white; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;';
        successDiv.textContent = message;
        this.form.insertBefore(successDiv, this.form.firstChild);

        setTimeout(() => {
            successDiv.remove();
        }, 5000);
    }

    showErrors(errors) {
        Object.keys(errors).forEach(key => {
            const input = this.form.querySelector(`[name="${key}"]`);
            if (input) {
                this.showError(input, errors[key][0]);
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const contactForm = document.querySelector('.rlk-contact-form');
    if (contactForm) {
        new MultiStepForm(contactForm);
    }
});

// ============================================
// DARK MODE TOGGLE
// ============================================

function initDarkMode() {
    const darkModeToggle = document.querySelector('.rlk-dark-mode-toggle');
    const html = document.documentElement;

    // Check for saved preference
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        html.setAttribute('data-theme', savedTheme);
    }

    if (darkModeToggle) {
        darkModeToggle.addEventListener('click', function () {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    }
}

document.addEventListener('DOMContentLoaded', initDarkMode);

// ============================================
// LAZY LOADING IMAGES
// ============================================

const imageObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            if (img.dataset.src) {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                imageObserver.unobserve(img);
            }
        }
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const lazyImages = document.querySelectorAll('img[data-src]');
    lazyImages.forEach(img => imageObserver.observe(img));
});

// ============================================
// SMOOTH SCROLL FOR ANCHOR LINKS
// ============================================

document.addEventListener('DOMContentLoaded', function () {
    const anchorLinks = document.querySelectorAll('a[href^="#"]');

    anchorLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                const target = document.querySelector(href);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });
});

// ============================================
// SERVICE CARDS HOVER EFFECTS
// ============================================

document.addEventListener('DOMContentLoaded', function () {
    const serviceCards = document.querySelectorAll('.rlk-service-card');

    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function () {
            this.style.transform = 'translateY(-8px)';
        });

        card.addEventListener('mouseleave', function () {
            this.style.transform = 'translateY(0)';
        });
    });
});

// ============================================
// FORM INPUT ANIMATIONS
// ============================================

document.addEventListener('DOMContentLoaded', function () {
    const inputs = document.querySelectorAll('.rlk-form-input, .rlk-form-textarea, .rlk-form-select');

    inputs.forEach(input => {
        input.addEventListener('focus', function () {
            this.parentElement.classList.add('focused');
        });

        input.addEventListener('blur', function () {
            if (!this.value) {
                this.parentElement.classList.remove('focused');
            }
        });
    });
});

// ============================================
// TESTIMONIALS SLIDER (if needed)
// ============================================

class TestimonialsSlider {
    constructor(container) {
        this.container = container;
        this.slides = container.querySelectorAll('.rlk-testimonial-slide');
        this.currentIndex = 0;
        this.autoPlayInterval = null;

        this.init();
    }

    init() {
        if (this.slides.length === 0) return;

        this.showSlide(0);
        this.startAutoPlay();

        // Pause on hover
        this.container.addEventListener('mouseenter', () => this.stopAutoPlay());
        this.container.addEventListener('mouseleave', () => this.startAutoPlay());
    }

    showSlide(index) {
        this.slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });
        this.currentIndex = index;
    }

    nextSlide() {
        const nextIndex = (this.currentIndex + 1) % this.slides.length;
        this.showSlide(nextIndex);
    }

    startAutoPlay() {
        this.autoPlayInterval = setInterval(() => {
            this.nextSlide();
        }, 5000);
    }

    stopAutoPlay() {
        if (this.autoPlayInterval) {
            clearInterval(this.autoPlayInterval);
            this.autoPlayInterval = null;
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const sliderContainer = document.querySelector('.rlk-testimonials-slider');
    if (sliderContainer) {
        new TestimonialsSlider(sliderContainer);
    }
});

// ============================================
// CUSTOM ANIMATED CURSOR
// ============================================

function initCustomCursor() {
    // Only enable on desktop (not touch devices)
    if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        const cursor = document.createElement('div');
        cursor.className = 'rlk-cursor';
        document.body.appendChild(cursor);

        const cursorDot = document.createElement('div');
        cursorDot.className = 'rlk-cursor-dot';
        document.body.appendChild(cursorDot);

        // Create trail elements
        const trailCount = 5;
        const trails = [];
        for (let i = 0; i < trailCount; i++) {
            const trail = document.createElement('div');
            trail.className = 'rlk-cursor-trail';
            document.body.appendChild(trail);
            trails.push(trail);
        }

        let mouseX = 0;
        let mouseY = 0;
        let cursorX = 0;
        let cursorY = 0;
        let dotX = 0;
        let dotY = 0;

        // Smooth cursor movement
        function animateCursor() {
            // Main cursor with smooth easing
            cursorX += (mouseX - cursorX) * 0.15;
            cursorY += (mouseY - cursorY) * 0.15;
            cursor.style.left = cursorX + 'px';
            cursor.style.top = cursorY + 'px';

            // Dot cursor with faster movement
            dotX += (mouseX - dotX) * 0.5;
            dotY += (mouseY - dotY) * 0.5;
            cursorDot.style.left = dotX + 'px';
            cursorDot.style.top = dotY + 'px';

            // Trail effect
            trails.forEach((trail, index) => {
                const delay = index * 0.05;
                const trailX = mouseX - (mouseX - cursorX) * (1 - delay);
                const trailY = mouseY - (mouseY - cursorY) * (1 - delay);
                trail.style.left = trailX + 'px';
                trail.style.top = trailY + 'px';
                trail.style.opacity = 0.3 - (index * 0.05);
                trail.style.transform = `translate(-50%, -50%) scale(${1 - index * 0.1})`;
            });

            requestAnimationFrame(animateCursor);
        }

        // Track mouse movement
        document.addEventListener('mousemove', (e) => {
            mouseX = e.clientX;
            mouseY = e.clientY;
        });

        // Click animation
        document.addEventListener('mousedown', () => {
            cursor.classList.add('click');
            cursorDot.classList.add('click');
        });

        document.addEventListener('mouseup', () => {
            cursor.classList.remove('click');
            cursorDot.classList.remove('click');
        });

        // Hover detection for interactive elements
        const interactiveElements = document.querySelectorAll('a, button, input, textarea, select, .rlk-service-card, .rlk-hero-button-primary, .rlk-hero-button-secondary, .rlk-navbar-cta-button');

        interactiveElements.forEach(el => {
            el.addEventListener('mouseenter', () => {
                cursor.classList.add('hover');
                cursorDot.classList.add('hover');
            });

            el.addEventListener('mouseleave', () => {
                cursor.classList.remove('hover');
                cursorDot.classList.remove('hover');
            });
        });

        // Start animation
        animateCursor();
    }
}

document.addEventListener('DOMContentLoaded', initCustomCursor);

// ============================================
// HERO SLIDER
// ============================================
document.addEventListener('DOMContentLoaded', function () {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-slider-dots .dot');

    // Check if slider elements exist
    if (slides.length === 0 || dots.length === 0) {
        console.log('Hero slider elements not found');
        return;
    }

    let currentSlide = 0;
    let slideInterval;
    const slideCount = slides.length;

    function initHeroSlider() {
        showSlide(currentSlide);
        autoSlide();
    }

    function showSlide(index) {
        // Remove active classes
        slides.forEach(slide => slide.classList.remove('active'));
        dots.forEach(dot => dot.classList.remove('active'));

        // Add active classes
        if (slides[index]) {
            slides[index].classList.add('active');
        }
        if (dots[index]) {
            dots[index].classList.add('active');
        }
    }

    function nextSlide() {
        currentSlide = (currentSlide + 1) % slideCount;
        showSlide(currentSlide);
    }

    function prevSlide() {
        currentSlide = (currentSlide - 1 + slideCount) % slideCount;
        showSlide(currentSlide);
    }

    function autoSlide() {
        slideInterval = setInterval(nextSlide, 5000); // Change slide every 5 seconds
    }

    function resetInterval() {
        clearInterval(slideInterval);
        autoSlide();
    }

    // Event listeners for dots
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            currentSlide = index;
            showSlide(currentSlide);
            resetInterval();
        });
    });

    // Pause on hover
    const heroSlider = document.querySelector('.hero-slider');
    if (heroSlider) {
        heroSlider.addEventListener('mouseenter', () => clearInterval(slideInterval));
        heroSlider.addEventListener('mouseleave', autoSlide);
    }

    initHeroSlider();
});
