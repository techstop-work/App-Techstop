// Optimized scroll animations with reduced overhead
class ScrollAnimations {
    constructor() {
        this.scrollSpeed = 0;
        this.lastScrollY = 0;
        this.scrollTimer = null;
        this.observer = null;
        this.init();
    }

    detectScrollSpeed = () => {
        const currentScrollY = window.scrollY;
        this.scrollSpeed = Math.abs(currentScrollY - this.lastScrollY);
        this.lastScrollY = currentScrollY;
        
        clearTimeout(this.scrollTimer);
        this.scrollTimer = setTimeout(() => {
            this.scrollSpeed = 0;
        }, 100);
    }

    init() {
        if (!('IntersectionObserver' in window)) return;
        
        const observerOptions = {
            threshold: 0.15,
            rootMargin: '0px 0px -30px 0px'
        };
        
        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const baseDelay = parseInt(entry.target.dataset.delay) || 0;
                    const adaptiveDelay = this.scrollSpeed > 20 ? Math.max(baseDelay * 0.3, 50) : baseDelay;
                    
                    setTimeout(() => {
                        entry.target.classList.add('animate');
                    }, adaptiveDelay);
                    this.observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        this.observeElements();
    }

    observeElements() {
        document.querySelectorAll('.scroll-animate:not(.animate)').forEach(el => {
            this.observer.observe(el);
        });
    }

    reinit() {
        this.observeElements();
    }
}

// Initialize when DOM is ready
let scrollAnimations;

function initApp() {
    scrollAnimations = new ScrollAnimations();
    
    // Passive scroll listener for better performance
    window.addEventListener('scroll', scrollAnimations.detectScrollSpeed, { passive: true });
}

// Use more efficient event listeners
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initApp);
} else {
    initApp();
}

// Livewire navigation support
document.addEventListener('livewire:navigated', () => {
    if (scrollAnimations) {
        scrollAnimations.reinit();
    }
});

// Export for potential external use
window.TechStopApp = { scrollAnimations };