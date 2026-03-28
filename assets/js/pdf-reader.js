/**
 * assets/js/pdf-reader.js
 * 
 * Lecteur PDF avec PDF.js
 * Gère le chargement, navigation, zoom et sauvegarde de progression
 */

class PDFReader {
    constructor(options = {}) {
        // Configuration
        this.pdfPath = options.pdfPath || null;
        this.idLivre = options.idLivre || null;
        this.totalPages = options.totalPages || 0;
        this.initialPage = options.initialPage || 1;
        
        // État
        this.pdfDoc = null;
        this.currentPage = this.initialPage;
        this.zoomLevel = 1;
        
        // Éléments DOM
        this.canvas = document.getElementById('pdf-canvas');
        this.pageNumInput = document.getElementById('page-num');
        this.pageCountSpan = document.getElementById('page-count');
        this.prevBtn = document.getElementById('prev-page');
        this.nextBtn = document.getElementById('next-page');
        this.zoomInBtn = document.getElementById('zoom-in');
        this.zoomOutBtn = document.getElementById('zoom-out');
        
        // Initialiser
        if (this.pdfPath) {
            this.init();
        }
    }
    
    /**
     * Initialiser le lecteur PDF
     */
    init() {
        // Configurer PDF.js
        pdfjsLib.GlobalWorkerOptions.workerSrc = 
            'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
        
        // Charger le PDF
        this.loadPDF();
        
        // Attacher les événements
        this.attachEventListeners();
    }
    
    /**
     * Charger le PDF
     */
    loadPDF() {
        pdfjsLib.getDocument(this.pdfPath).promise
            .then(doc => {
                this.pdfDoc = doc;
                this.totalPages = doc.numPages;
                this.pageCountSpan.textContent = this.totalPages;
                this.renderPage(this.currentPage);
            })
            .catch(error => {
                console.error('Erreur lors du chargement du PDF:', error);
                this.showError('Impossible de charger le PDF');
            });
    }
    
    /**
     * Afficher une page du PDF
     * @param {number} pageNum Numéro de la page
     */
    renderPage(pageNum) {
        if (!this.pdfDoc) return;
        
        this.pdfDoc.getPage(pageNum).then(page => {
            const ctx = this.canvas.getContext('2d');
            
            const scale = this.zoomLevel;
            const viewport = page.getViewport({ scale: scale });
            
            this.canvas.width = viewport.width;
            this.canvas.height = viewport.height;
            
            const renderContext = {
                canvasContext: ctx,
                viewport: viewport
            };
            
            page.render(renderContext).promise.then(() => {
                this.currentPage = pageNum;
                this.pageNumInput.value = this.currentPage;
                
                // La progression sera sauvegardée uniquement via le bouton "Marquer cette page"
                // ou au départ de la page
            });
        });
    }
    
    /**
     * Attacher les événements aux boutons
     */
    attachEventListeners() {
        this.prevBtn.addEventListener('click', () => this.previousPage());
        this.nextBtn.addEventListener('click', () => this.nextPage());
        this.pageNumInput.addEventListener('change', (e) => this.goToPage(e.target.value));
        this.zoomInBtn.addEventListener('click', () => this.zoomIn());
        this.zoomOutBtn.addEventListener('click', () => this.zoomOut());
        
        // Navigation au clavier
        document.addEventListener('keydown', (e) => this.handleKeyboard(e));
        
        // Sauvegarder en quittant
        window.addEventListener('beforeunload', () => this.saveOnExit());
    }
    
    /**
     * Page précédente
     */
    previousPage() {
        if (this.currentPage > 1) {
            this.currentPage--;
            this.renderPage(this.currentPage);
        }
    }
    
    /**
     * Page suivante
     */
    nextPage() {
        if (this.currentPage < this.pdfDoc.numPages) {
            this.currentPage++;
            this.renderPage(this.currentPage);
        }
    }
    
    /**
     * Aller à une page spécifique
     * @param {number} pageNum Numéro de la page
     */
    goToPage(pageNum) {
        const pageNum_int = parseInt(pageNum) || this.currentPage;
        if (pageNum_int >= 1 && pageNum_int <= this.pdfDoc.numPages) {
            this.renderPage(pageNum_int);
        }
    }
    
    /**
     * Zoom avant
     */
    zoomIn() {
        this.zoomLevel += 0.2;
        this.renderPage(this.currentPage);
    }
    
    /**
     * Zoom arrière
     */
    zoomOut() {
        if (this.zoomLevel > 0.5) {
            this.zoomLevel -= 0.2;
            this.renderPage(this.currentPage);
        }
    }
    
    /**
     * Gérer les touches clavier
     * @param {KeyboardEvent} e Événement clavier
     */
    handleKeyboard(e) {
        if (e.key === 'ArrowLeft' && this.currentPage > 1) {
            this.currentPage--;
            this.renderPage(this.currentPage);
        }
        if (e.key === 'ArrowRight' && this.currentPage < this.pdfDoc.numPages) {
            this.currentPage++;
            this.renderPage(this.currentPage);
        }
    }
    
    /**
     * Sauvegarder la progression de lecture
     * @param {number} pageNum Numéro de la page actuelle
     */
    saveProgression(pageNum) {
        const formData = new FormData();
        formData.append('id_livre', this.idLivre);
        formData.append('pages_lues', pageNum);
        
        fetch('../traitement/progression_lecture/update.php', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.updateProgressionDisplay(pageNum);
                console.log('✓ Page ' + pageNum + ' sauvegardée');
            }
        })
        .catch(error => {
            console.error('Erreur lors de la sauvegarde:', error);
            // Réessayer une fois en cas d'erreur
            setTimeout(() => this.saveProgression(pageNum), 1000);
        });
    }
    
    /**
     * Actualiser l'affichage de la progression
     * @param {number} pageNum Numéro de la page
     */
    updateProgressionDisplay(pageNum) {
        const percentage = Math.round((pageNum / this.totalPages) * 100);
        
        // Mettre à jour le texte des pages
        const pageText = document.querySelector('[data-pages-text]');
        if (pageText) {
            pageText.textContent = pageNum + ' / ' + this.totalPages + ' pages';
        }
        
        // Mettre à jour le pourcentage
        const percentageText = document.querySelector('[data-percentage-text]');
        if (percentageText) {
            percentageText.textContent = percentage + '%';
        }
        
        // Mettre à jour la barre de progression
        const progressBar = document.querySelector('[data-progress-bar]');
        if (progressBar) {
            progressBar.style.width = percentage + '%';
        }
    }
    
    /**
     * Sauvegarder quand on quitte la page
     */
    saveOnExit() {
        if (this.currentPage !== this.initialPage && this.pdfDoc) {
            navigator.sendBeacon('../traitement/progression_lecture/update.php', 
                new URLSearchParams({
                    id_livre: this.idLivre,
                    pages_lues: this.currentPage
                })
            );
        }
    }
    
    /**
     * Afficher un message d'erreur
     * @param {string} message Message à afficher
     */
    showError(message) {
        const viewer = document.querySelector('.pdf-viewer') || 
                      document.getElementById('pdf-viewer');
        if (viewer) {
            viewer.innerHTML = '<div style="color: #aaa; padding: 2rem; text-align: center;">' +
                '<i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-bottom: 1rem;"></i>' +
                '<p>' + message + '</p></div>';
        }
    }
}

// Initialiser le lecteur quand le DOM est chargé
document.addEventListener('DOMContentLoaded', function() {
    const pdfData = window.pdfReaderConfig;
    if (pdfData) {
        window.pdfReader = new PDFReader(pdfData);
    }
});
