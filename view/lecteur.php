<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once '../db.php';
require_once '../modele/livres/get.php';
require_once '../modele/progression_lecture/get.php';

// Récupérer l'ID du livre depuis l'URL
$id_livre = isset($_GET['livre']) ? intval($_GET['livre']) : null;

if (!$id_livre) {
    header("Location: livres.php");
    exit();
}

// Récupérer les détails du livre
$livre = getLivreById($id_livre);

if (!$livre) {
    header("Location: livres.php");
    exit();
}

// Récupérer la progression actuelle
$id_user = $_SESSION['user_id'];
$progression = getProgressionByUserAndBook($id_user, $id_livre);
$pages_actuelles = $progression ? $progression['pages_lues'] : 0;
$pourcentage = $livre['nb_pages'] > 0 ? round(($pages_actuelles / $livre['nb_pages']) * 100, 1) : 0;

$pageTitle = "Lecture - " . $livre['titre'];

// Récupérer le chemin du PDF depuis la BD
$pdfPath = null;
$pdfFile = null;

if ($livre['chemin_pdf']) {
    $pdfPath = $livre['chemin_pdf'];
    $pdfFile = basename($pdfPath);
}

include 'header.php';
?>

<main class="container-fluid mt-4 mb-5" style="padding: 0;">
    <div style="display: flex; height: calc(100vh - 150px);">
        
        <!-- Sidebar : Infos du livre -->
        <div style="width: 300px; background: #f8f9fa; border-right: 1px solid #dee2e6; overflow-y: auto; padding: 1.5rem;">
            <div style="margin-bottom: 2rem;">
                <div style="width: 100%; background: #e9ecef; aspect-ratio: 2/3; border-radius: 8px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem;">
                    <i class="fas fa-book" style="font-size: 3rem; color: var(--primary-color); opacity: 0.3;"></i>
                </div>
                
                <h3 style="margin-bottom: 0.5rem; color: var(--dark-color);">
                    <?php echo htmlspecialchars($livre['titre']); ?>
                </h3>
                
                <p style="margin: 0.5rem 0; color: #666; font-weight: 500;">
                    <i class="fas fa-user"></i> <?php echo htmlspecialchars($livre['auteur']); ?>
                </p>
                
                <?php if ($livre['nb_pages'] > 0): ?>
                    <p style="margin: 0.5rem 0; color: #666;">
                        <i class="fas fa-book-open"></i> <?php echo $livre['nb_pages']; ?> pages
                    </p>
                <?php endif; ?>
                
                <?php
                $stats = getLivreStats($id_livre);
                if ($stats['note_moyenne']):
                ?>
                    <p style="margin: 0.5rem 0; color: #666;">
                        <i class="fas fa-star" style="color: var(--accent-color);"></i> 
                        <?php echo $stats['note_moyenne']; ?>/5 
                        (<?php echo $stats['nombre_avis']; ?> avis)
                    </p>
                <?php endif; ?>
            </div>
            
            <hr style="margin: 1.5rem 0;">
            
            <!-- Actions -->
            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                <a href="avis.php?livre=<?php echo $id_livre; ?>" class="btn btn-primary" style="text-align: center;">
                    <i class="fas fa-comments"></i> Voir les avis
                </a>
                <a href="livres.php" class="btn btn-secondary" style="text-align: center;">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
            </div>
            
            <!-- Marque-page -->
            <hr style="margin: 1.5rem 0;">
            <div>
                <h5 style="color: var(--dark-color);">Votre progression</h5>
                
                <div style="margin-top: 1rem;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem;">
                        <span style="font-weight: 600; color: #333;" data-pages-text>
                            <?php echo $pages_actuelles; ?> / <?php echo $livre['nb_pages']; ?> pages
                        </span>
                        <span style="background: var(--primary-color); color: white; padding: 0.2rem 0.6rem; border-radius: 4px; font-size: 0.85rem; font-weight: 600;" data-percentage-text>
                            <?php echo $pourcentage; ?>%
                        </span>
                    </div>
                    
                    <div class="progress" style="height: 24px; background: #e9ecef;">
                        <div class="progress-bar" role="progressbar" 
                             data-progress-bar
                             style="width: <?php echo $pourcentage; ?>%; background: linear-gradient(90deg, var(--primary-color), var(--secondary-color)); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.75rem; font-weight: 600;"
                             aria-valuenow="<?php echo $pourcentage; ?>" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                    
                    <?php if ($progression): ?>
                    <p style="font-size: 0.85rem; color: #999; margin-top: 0.5rem;">
                        <i class="fas fa-clock"></i> Dernière lecture : 
                        <?php echo date('d/m/Y à H:i', strtotime($progression['date_derniere_lecture'])); ?>
                    </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Zone de lecture du PDF -->
        <div style="flex: 1; background: #525252; position: relative;">
            <?php if ($pdfPath): ?>
                <!-- Lecteur PDF avec PDF.js -->
                <div id="pdf-controls" style="background: #333; color: white; padding: 1rem; display: flex; align-items: center; gap: 1rem; border-bottom: 1px solid #555;">
                    <button id="prev-page" class="btn btn-sm btn-secondary">
                        <i class="fas fa-chevron-left"></i> Précédent
                    </button>
                    
                    <div style="display: flex; align-items: center; gap: 0.5rem;">
                        <span>Page</span>
                        <input id="page-num" type="number" min="1" value="1" style="width: 60px; padding: 0.4rem; border: none; border-radius: 4px;">
                        <span>/ <span id="page-count">-</span></span>
                    </div>
                    
                    <button id="next-page" class="btn btn-sm btn-secondary">
                        <i class="fas fa-chevron-right"></i> Suivant
                    </button>
                    
                    <div style="flex: 1;"></div>
                    
                    <button id="zoom-in" class="btn btn-sm btn-secondary">
                        <i class="fas fa-search-plus"></i>
                    </button>
                    <button id="zoom-out" class="btn btn-sm btn-secondary">
                        <i class="fas fa-search-minus"></i>
                    </button>
                    
                    <a href="<?php echo $pdfPath ? '../serve-pdf.php?file=' . urlencode($pdfPath) : '#'; ?>" download class="btn btn-sm btn-info">
                        <i class="fas fa-download"></i> Télécharger
                    </a>
                </div>
                
                <!-- Canvas pour afficher le PDF -->
                <div id="pdf-viewer" style="width: 100%; height: 100%; overflow: auto; display: flex; justify-content: center; align-items: flex-start; padding: 2rem 1rem;">
                    <canvas id="pdf-canvas" style="max-width: 100%; box-shadow: 0 2px 10px rgba(0,0,0,0.3);"></canvas>
                </div>
                
                <!-- Scripts -->
                <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
                <script src="../assets/js/utils.js"></script>
                <script src="../assets/js/pdf-reader.js"></script>
                
                <!-- Configuration du lecteur PDF -->
                <script>
                    window.pdfReaderConfig = {
                        pdfPath: '<?php echo $pdfPath ? '../modele/serve-pdf.php?file=' . urlencode($pdfPath) : ''; ?>',
                        idLivre: <?php echo $id_livre; ?>,
                        totalPages: <?php echo $livre['nb_pages']; ?>,
                        initialPage: <?php echo $pages_actuelles; ?>
                    };
                </script>
                
            <?php else: ?>
                <!-- Pas de PDF trouvé -->
                <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: white; text-align: center; padding: 2rem;">
                    <div>
                        <i class="fas fa-file-pdf" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                        <h2>PDF non disponible</h2>
                        <p>Le fichier PDF pour ce livre n'a pas pu être trouvé.</p>
                        <p style="font-size: 0.9rem; opacity: 0.8;">
                            Assurez-vous que le livre a été importé correctement.
                        </p>
                        <a href="livres.php" class="btn btn-primary mt-3">
                            <i class="fas fa-arrow-left"></i> Retour à la bibliothèque
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<footer style="margin-top: 2rem;">
    <p>&copy; Club de Lecture au Quartier - Geronimo</p>
</footer>
</body>
</html>
