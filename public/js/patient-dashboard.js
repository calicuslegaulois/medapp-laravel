// Animation des statistiques
function animateStats() {
    const stats = document.querySelectorAll('.stat-number');
    
    stats.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-target'));
        const duration = 2000; // 2 secondes
        const increment = target / (duration / 16); // 60 FPS
        let current = 0;
        
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            stat.textContent = Math.floor(current).toLocaleString();
        }, 16);
    });
}

// Intersection Observer pour les animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            if (entry.target.classList.contains('stats-grid')) {
                animateStats();
            }
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
}, observerOptions);

// Observer les éléments
document.addEventListener('DOMContentLoaded', () => {
    const animatedElements = document.querySelectorAll('.stat-card, .action-card, .appointment-card');
    
    animatedElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease';
        observer.observe(el);
    });
    
    // Observer la section stats
    const statsSection = document.querySelector('.stats-grid');
    if (statsSection) {
        observer.observe(statsSection);
    }
});

// Animation des particules
const particles = document.querySelectorAll('.particle');
particles.forEach((particle, index) => {
    particle.style.animationDelay = `${index * 3}s`;
});

// Animation des formes flottantes
const shapes = document.querySelectorAll('.shape');
shapes.forEach((shape, index) => {
    shape.style.animationDelay = `${index * 4}s`;
});

// Auto-refresh toutes les 20 secondes si pas d'interaction
let lastActivity = Date.now();
let refreshInterval;

function resetRefreshTimer() {
    lastActivity = Date.now();
}

function checkInactivity() {
    const now = Date.now();
    const timeSinceLastActivity = now - lastActivity;
    
    if (timeSinceLastActivity >= 20000) { // 20 secondes
        window.location.reload();
    }
}

// Événements pour détecter l'activité utilisateur
document.addEventListener('mousemove', resetRefreshTimer);
document.addEventListener('keypress', resetRefreshTimer);
document.addEventListener('click', resetRefreshTimer);
document.addEventListener('scroll', resetRefreshTimer);

// Vérifier l'inactivité toutes les secondes
setInterval(checkInactivity, 1000); 