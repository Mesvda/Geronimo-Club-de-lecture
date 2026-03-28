/**
 * assets/js/utils.js
 * 
 * Fonctions utilitaires générales
 */

/**
 * Faire une requête fetch avec gestion d'erreur
 * @param {string} url URL cible
 * @param {object} options Options fetch
 * @returns {Promise}
 */
function fetchAPI(url, options = {}) {
    return fetch(url, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            ...options.headers
        },
        ...options
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    });
}

/**
 * Formater une date
 * @param {Date|string} date Date à formater
 * @param {string} format Format (ex: 'dd/mm/yyyy')
 * @returns {string}
 */
function formatDate(date, format = 'dd/mm/yyyy HH:mm') {
    if (typeof date === 'string') {
        date = new Date(date);
    }
    
    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const year = date.getFullYear();
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');
    
    return format
        .replace('dd', day)
        .replace('mm', month)
        .replace('yyyy', year)
        .replace('HH', hours)
        .replace('MM', minutes)
        .replace('ss', seconds);
}

/**
 * Afficher une notification
 * @param {string} message Message à afficher
 * @param {string} type Type (success, error, info, warning)
 * @param {number} duration Durée d'affichage en ms
 */
function showNotification(message, type = 'info', duration = 3000) {
    const notifId = 'notif-' + Date.now();
    const notifHTML = `
        <div id="${notifId}" class="notification notification-${type}" style="
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : type === 'warning' ? '#ffc107' : '#17a2b8'};
            color: ${type === 'warning' ? '#333' : 'white'};
            border-radius: 4px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 9999;
            animation: slideIn 0.3s ease-out;
        ">
            ${message}
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', notifHTML);
    
    if (duration > 0) {
        setTimeout(() => {
            const notif = document.getElementById(notifId);
            if (notif) {
                notif.style.animation = 'slideOut 0.3s ease-out';
                setTimeout(() => notif.remove(), 300);
            }
        }, duration);
    }
}

/**
 * Confirmer une action
 * @param {string} message Message de confirmation
 * @returns {Promise<boolean>}
 */
function confirmAction(message) {
    return new Promise(resolve => {
        if (confirm(message)) {
            resolve(true);
        } else {
            resolve(false);
        }
    });
}

/**
 * Sérialiser les données d'un formulaire
 * @param {HTMLFormElement} form Formulaire
 * @returns {object}
 */
function getFormData(form) {
    const formData = new FormData(form);
    const data = {};
    
    for (let [key, value] of formData.entries()) {
        if (key in data) {
            if (!Array.isArray(data[key])) {
                data[key] = [data[key]];
            }
            data[key].push(value);
        } else {
            data[key] = value;
        }
    }
    
    return data;
}

/**
 * Vérifier si un élément est visible
 * @param {HTMLElement} element Élément
 * @returns {boolean}
 */
function isElementVisible(element) {
    return !!(element.offsetWidth || element.offsetHeight || element.getClientRects().length);
}

/**
 * Ajouter une classe avec animation
 * @param {HTMLElement} element Élément
 * @param {string} className Classe à ajouter
 */
function addClassWithAnimation(element, className) {
    element.classList.add(className);
}

/**
 * Supprimer une classe avec animation
 * @param {HTMLElement} element Élément
 * @param {string} className Classe à supprimer
 */
function removeClassWithAnimation(element, className) {
    element.classList.remove(className);
}

// Ajouter les animations CSS au document
if (!document.getElementById('utils-styles')) {
    const style = document.createElement('style');
    style.id = 'utils-styles';
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
}
