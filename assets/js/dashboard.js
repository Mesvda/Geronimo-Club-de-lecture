/**
 * assets/js/dashboard.js
 * 
 * Gestion du tableau de bord principal
 */

document.addEventListener('DOMContentLoaded', function() {
    initDashboard();
});

function initDashboard() {
    // Initialiser les animations des cartes statistiques
    initStatsAnimation();
    
    // Initialiser les interactions des cartes de progression
    initProgressionCards();
}

/**
 * Animer l'apparition des cartes statistiques
 */
function initStatsAnimation() {
    const statsCards = document.querySelectorAll('[data-stat-card]');
    
    statsCards.forEach((card, index) => {
        // Ajouter un délai pour l'animation
        card.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s both`;
    });
}

/**
 * Initialiser les interactions des cartes de progression
 */
function initProgressionCards() {
    const progressionCards = document.querySelectorAll('[data-progress-card]');
    
    progressionCards.forEach(card => {
        // Ajouter un effet de survol
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            this.style.boxShadow = '0 8px 20px rgba(0,0,0,0.15)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
        });
    });
}

/**
 * Actualiser les statistiques en temps réel
 */
function refreshStats() {
    fetchAPI('api/stats.php', {
        method: 'GET'
    })
    .then(data => {
        updateStatsDisplay(data);
    })
    .catch(error => {
        console.error('Erreur lors de l\'actualisation des stats:', error);
    });
}

/**
 * Mettre à jour l'affichage des statistiques
 */
function updateStatsDisplay(data) {
    const statsElements = {
        'livres-demarres': data.nombre_livres_demarres,
        'livres-en-cours': data.livres_en_cours,
        'livres-termines': data.livres_termines,
        'pages-lues': data.total_pages_lues
    };
    
    Object.entries(statsElements).forEach(([id, value]) => {
        const element = document.getElementById(id);
        if (element) {
            element.textContent = value;
        }
    });
}

// Ajouter les animations au CSS
if (!document.getElementById('dashboard-styles')) {
    const style = document.createElement('style');
    style.id = 'dashboard-styles';
    style.textContent = `
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        [data-progress-card] {
            transition: all 0.3s ease;
        }
    `;
    document.head.appendChild(style);
}
