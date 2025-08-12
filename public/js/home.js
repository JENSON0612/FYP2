document.addEventListener('DOMContentLoaded', function() {
    // Intersection Observer for scroll-triggered animations
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const element = entry.target;
                
                // Check if element has animation classes
                if (element.classList.contains('animate-slide-left') || 
                    element.classList.contains('animate-slide-right') ||
                    element.classList.contains('animate-slide-top') ||
                    element.classList.contains('animate-slide-bottom') ||
                    element.classList.contains('animate-fade-scale') ||
                    element.classList.contains('animate-rotate-in') ||
                    element.classList.contains('animate-bounce-in')) {
                    
                    // Add a class to mark as animated to prevent re-triggering
                    if (!element.classList.contains('animated')) {
                        element.classList.add('animated');
                        
                        // Reset animation state
                        const animationClass = Array.from(element.classList).find(cls => cls.startsWith('animate-'));
                        if (animationClass) {
                            // Temporarily remove animation class
                            element.classList.remove(animationClass);
                            
                            // Reset to initial state
                            element.style.opacity = '0';
                            element.style.transform = getInitialTransform(animationClass);
                            
                            // Trigger animation after a small delay
                            requestAnimationFrame(() => {
                                element.classList.add(animationClass);
                                element.style.opacity = '1';
                            });
                        }
                    }
                }
            }
        });
    }, {
        threshold: 0.2,
        rootMargin: '0px 0px -150px 0px'
    });

    // Helper function to get initial transform state
    function getInitialTransform(animationClass) {
        switch(animationClass) {
            case 'animate-slide-left':
                return 'translateX(-100%)';
            case 'animate-slide-right':
                return 'translateX(100%)';
            case 'animate-slide-top':
                return 'translateY(-100%)';
            case 'animate-slide-bottom':
                return 'translateY(100%)';
            case 'animate-fade-scale':
                return 'scale(0.5)';
            case 'animate-rotate-in':
                return 'rotate(-180deg) scale(0.5)';
            case 'animate-bounce-in':
                return 'scale(0.3)';
            default:
                return 'translate(0, 0) scale(1)';
        }
    }

    // Observe all elements with animation classes
    const animatedElements = document.querySelectorAll('[class*="animate-"]');
    animatedElements.forEach(element => {
        observer.observe(element);
    });

    // FAQ Accordion functionality
    const accordionButtons = document.querySelectorAll('.acc_ctrl');
    
    accordionButtons.forEach(button => {
        button.addEventListener('click', function() {
            const panel = this.nextElementSibling;
            const isActive = this.classList.contains('active');
            
            // Close all other panels
            accordionButtons.forEach(btn => {
                btn.classList.remove('active');
                btn.nextElementSibling.style.display = 'none';
            });
            
            // Toggle current panel
            if (!isActive) {
                this.classList.add('active');
                panel.style.display = 'block';
            }
        });
    });

    // Smooth scroll for navigation links
    const navLinks = document.querySelectorAll('a[href^="#"]');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Add hover effects for product cards with smoother transitions
    const productCards = document.querySelectorAll('.productCard');
    productCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transition = 'transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            this.style.transform = 'scale(1.05) rotateX(-25deg) rotateY(5deg)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transition = 'transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94)';
            this.style.transform = 'scale(1) rotateX(0deg) rotateY(0deg)';
        });
    });

    // Add loading animation
    window.addEventListener('load', function() {
        document.body.classList.add('loaded');
    });
});

// Smoother parallax effect for hero section
let ticking = false;
window.addEventListener('scroll', function() {
    if (!ticking) {
        requestAnimationFrame(() => {
            const scrolled = window.pageYOffset;
            const parallaxElements = document.querySelectorAll('.homeInternal, .homeInternal2');
            
            parallaxElements.forEach(element => {
                const speed = 0.3;
                element.style.transform = `translateY(${scrolled * speed}px)`;
            });
            
            ticking = false;
        });
        ticking = true;
    }
}); 


