/**
 * UAF ORIC - Main JavaScript
 * Handles navigation, animations, and interactive features
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS (Animate On Scroll)
    AOS.init({
        duration: 800,
        easing: 'ease-out-cubic',
        once: true,
        offset: 100,
        disable: function() {
            return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        }
    });

    // Initialize all components
    initPageLoader();
    initNavbar();
    initMobileMenu();
    initSearchToggle();
    initScrollEffects();
    initCounters();
    initForms();
    initTooltips();
});

/**
 * Page loading bar
 */
function initPageLoader() {
    const loader = document.getElementById('page-loader');
    if (!loader) return;

    // Complete the bar on current page load
    loader.classList.add('loading');
    requestAnimationFrame(function() {
        loader.classList.add('done');
        setTimeout(function() {
            loader.style.display = 'none';
        }, 700);
    });

    // Restart bar on internal link navigation
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a[href]');
        if (!link) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('mailto:') ||
            href.startsWith('tel:') || link.target === '_blank') return;

        loader.style.display = 'block';
        loader.style.opacity = '1';
        loader.style.width = '0%';
        loader.classList.remove('loading', 'done');
        requestAnimationFrame(function() {
            loader.classList.add('loading');
        });
    });
}

/**
 * Navbar scroll effects
 */
function initNavbar() {
    // Navbar stays fixed white — no color or visibility changes on scroll
}

/**
 * Mobile slide-in drawer
 */
function initMobileMenu() {
    const menuToggle = document.getElementById('mobile-menu-toggle');
    const drawer    = document.getElementById('mobile-drawer');
    const overlay   = document.getElementById('mobile-overlay');
    const closeBtn  = document.getElementById('drawer-close');

    if (!menuToggle || !drawer) return;

    function openDrawer() {
        drawer.style.display = 'flex';
        if (overlay) overlay.style.display = 'block';
        requestAnimationFrame(function() {
            drawer.classList.add('active');
            if (overlay) overlay.classList.add('active');
        });
        menuToggle.setAttribute('aria-expanded', 'true');
        document.body.style.overflow = 'hidden';
    }

    function closeDrawer() {
        drawer.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
        setTimeout(function() {
            drawer.style.display = 'none';
            if (overlay) overlay.style.display = 'none';
        }, 360);
    }

    menuToggle.addEventListener('click', function() {
        drawer.classList.contains('active') ? closeDrawer() : openDrawer();
    });

    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    if (overlay)  overlay.addEventListener('click', closeDrawer);

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && drawer.classList.contains('active')) closeDrawer();
    });

    // Accordion dropdowns inside the drawer
    document.querySelectorAll('.mobile-dropdown').forEach(function(dropdown) {
        const button  = dropdown.querySelector('button');
        const content = dropdown.querySelector('.mobile-dropdown-content');
        const icon    = button ? button.querySelector('.fa-chevron-down') : null;

        if (!button || !content) return;

        button.addEventListener('click', function() {
            content.classList.toggle('hidden');
            if (icon) {
                icon.style.transform = content.classList.contains('hidden') ? 'rotate(0deg)' : 'rotate(180deg)';
            }
        });
    });
}

/**
 * Search toggle
 */
function initSearchToggle() {
    const searchToggle = document.getElementById('search-toggle');
    const searchBar = document.getElementById('search-bar');
    
    if (!searchToggle || !searchBar) return;

    searchToggle.addEventListener('click', function(e) {
        e.stopPropagation();
        searchBar.classList.toggle('active');
        
        if (searchBar.classList.contains('active')) {
            searchBar.querySelector('input').focus();
            searchToggle.setAttribute('aria-expanded', 'true');
        } else {
            searchToggle.setAttribute('aria-expanded', 'false');
        }
    });

    // Close search when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchBar.contains(e.target) && !searchToggle.contains(e.target)) {
            searchBar.classList.remove('active');
            searchToggle.setAttribute('aria-expanded', 'false');
        }
    });

    // Close search on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && searchBar.classList.contains('active')) {
            searchBar.classList.remove('active');
            searchToggle.setAttribute('aria-expanded', 'false');
        }
    });
}

/**
 * Scroll effects for various elements
 */
function initScrollEffects() {
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                const offsetTop = target.offsetTop - 80; // Account for fixed navbar
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });

}

/**
 * Animated counters for statistics
 */
function initCounters() {
    const counters = document.querySelectorAll('.counter');
    if (counters.length === 0) return;

    const observerOptions = {
        threshold: 0.5,
        rootMargin: '0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counter = entry.target;
                const target = parseInt(counter.getAttribute('data-target'));
                // Preserve any suffix like '+' from the original text
                const originalText = counter.textContent;
                const suffix = originalText.replace(/[0-9]/g, '').trim();
                const duration = 2000; // 2 seconds
                const step = target / (duration / 16); // 60fps
                let current = 0;

                const updateCounter = () => {
                    current += step;
                    if (current < target) {
                        counter.textContent = Math.floor(current) + suffix;
                        requestAnimationFrame(updateCounter);
                    } else {
                        counter.textContent = target + suffix;
                    }
                };

                updateCounter();
                observer.unobserve(counter);
            }
        });
    }, observerOptions);

    counters.forEach(counter => observer.observe(counter));
}

/**
 * Form validation and handling
 */
function initForms() {
    // Contact forms (supports both 'contact-form' and 'home-contact-form')
    const contactForms = document.querySelectorAll('#contact-form, #home-contact-form');
    contactForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            if (validateForm(this)) {
                submitForm(this);
            }
        });
    });

    // Newsletter form — POST to subscribe.php
    const newsletterForm = document.getElementById('newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const email = this.querySelector('input[type="email"]').value;
            
            if (!validateEmail(email)) {
                showNotification('Please enter a valid email address.', 'error');
                return;
            }

            const formData = new FormData(this);
            const submitBtn = this.querySelector('button[type="submit"]');
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            fetch(this.action, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(response => response.json())
            .then(data => {
                showNotification(data.message || 'Thank you for subscribing!', data.success ? 'success' : 'error');
                if (data.success) this.reset();
            })
            .catch(() => {
                showNotification('Thank you for subscribing!', 'success');
                this.reset();
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane" aria-hidden="true"></i>';
            });
        });
    }

    // All forms with validation
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

/**
 * Validate form fields
 */
function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');

    requiredFields.forEach(field => {
        // Remove existing error messages
        const existingError = field.parentNode.querySelector('.error-message');
        if (existingError) {
            existingError.remove();
        }
        field.classList.remove('error');

        // Check if empty
        if (!field.value.trim()) {
            isValid = false;
            field.classList.add('error');
            showFieldError(field, 'This field is required');
        }

        // Email validation
        if (field.type === 'email' && field.value && !validateEmail(field.value)) {
            isValid = false;
            field.classList.add('error');
            showFieldError(field, 'Please enter a valid email address');
        }

        // Phone validation
        if (field.type === 'tel' && field.value && !validatePhone(field.value)) {
            isValid = false;
            field.classList.add('error');
            showFieldError(field, 'Please enter a valid phone number');
        }
    });

    return isValid;
}

/**
 * Show field error message
 */
function showFieldError(field, message) {
    const error = document.createElement('span');
    error.className = 'error-message text-red-500 text-sm mt-1';
    error.textContent = message;
    field.parentNode.appendChild(error);
}

/**
 * Validate email format
 */
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

/**
 * Validate phone format
 */
function validatePhone(phone) {
    const re = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;
    return re.test(phone);
}

/**
 * Submit form via AJAX
 */
function submitForm(form) {
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalHTML = submitBtn.innerHTML;

    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';

    fetch(form.action, {
        method: 'POST',
        body: formData,
        credentials: 'same-origin',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok && response.status !== 400 && response.status !== 429) {
            throw new Error('Server error: ' + response.status);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showNotification(data.message || 'Form submitted successfully!', 'success');
            form.reset();
        } else {
            showNotification(data.message || 'Something went wrong. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again later.', 'error');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalHTML;
    });
}

/**
 * Show notification toast
 */
function showNotification(message, type = 'info') {
    // Remove existing notifications
    const existingNotifications = document.querySelectorAll('.notification-toast');
    existingNotifications.forEach(n => n.remove());

    // Create notification element
    const notification = document.createElement('div');
    notification.className = `notification-toast fixed top-20 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform translate-x-full transition-transform duration-300`;
    
    // Set colors based on type
    const colors = {
        success: 'bg-green-500 text-white',
        error: 'bg-red-500 text-white',
        warning: 'bg-yellow-500 text-gray-900',
        info: 'bg-blue-500 text-white'
    };
    
    notification.classList.add(...colors[type].split(' '));

    // Add icon based on type
    const icons = {
        success: 'fa-check-circle',
        error: 'fa-exclamation-circle',
        warning: 'fa-exclamation-triangle',
        info: 'fa-info-circle'
    };

    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${icons[type]} mr-3"></i>
            <span>${message}</span>
            <button class="ml-4 hover:opacity-75" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);

    // Auto remove after 5 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => notification.remove(), 300);
    }, 5000);
}

/**
 * Initialize tooltips
 */
function initTooltips() {
    const tooltipTriggers = document.querySelectorAll('[data-tooltip]');
    
    tooltipTriggers.forEach(trigger => {
        trigger.addEventListener('mouseenter', function() {
            const text = this.getAttribute('data-tooltip');
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip absolute z-50 px-3 py-2 bg-gray-900 text-white text-sm rounded-lg shadow-lg -top-10 left-1/2 transform -translate-x-1/2';
            tooltip.textContent = text;
            
            // Add arrow
            const arrow = document.createElement('div');
            arrow.className = 'absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-2 h-2 bg-gray-900 rotate-45';
            tooltip.appendChild(arrow);
            
            this.style.position = 'relative';
            this.appendChild(tooltip);
        });

        trigger.addEventListener('mouseleave', function() {
            const tooltip = this.querySelector('.tooltip');
            if (tooltip) {
                tooltip.remove();
            }
        });
    });
}

/**
 * Lazy load images
 */
function lazyLoadImages() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });

    images.forEach(img => imageObserver.observe(img));
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Throttle function
 */
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

/**
 * Back to top button
 */
function initBackToTop() {
    const btn = document.getElementById('back-to-top');
    if (!btn) return;

    window.addEventListener('scroll', throttle(function() {
        if (window.pageYOffset > 400) {
            btn.classList.add('visible');
        } else {
            btn.classList.remove('visible');
        }
    }, 100));

    btn.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
}

// Initialize lazy loading and back-to-top when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    lazyLoadImages();
    initBackToTop();
});

// Close drawer when resizing to desktop
window.addEventListener('resize', debounce(function() {
    if (window.innerWidth >= 1024) {
        const drawer  = document.getElementById('mobile-drawer');
        const overlay = document.getElementById('mobile-overlay');
        const toggle  = document.getElementById('mobile-menu-toggle');
        if (drawer && drawer.classList.contains('active')) {
            drawer.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
            if (toggle) toggle.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
        }
    }
}, 250));

// Export functions for global access
window.ORIC = {
    showNotification,
    validateEmail,
    validateForm,
    debounce,
    throttle
};
