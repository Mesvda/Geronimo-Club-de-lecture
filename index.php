<?php
$pageTitle = "Accueil";
session_start();
if(!isset($_SESSION['user_id'])) {
        header("Location: view/login.php");
        exit();
}

// Inclure la DB et les modèles
require_once 'db.php';
require_once 'modele/livres/get.php';
require_once 'modele/progression_lecture/get.php';

// Récupérer les derniers livres depuis la DB
$livres = getDernierLivres(6);

// Récupérer les statistiques de lecture de l'utilisateur
$id_user = $_SESSION['user_id'];
$stats_lecture = getStatistiquesLecture($id_user);
$livres_en_cours = getLivresEnCours($id_user);
$livres_termines = getLivresTermines($id_user);

include 'view/header.php';
?>

<main class="container">
    <!-- Statistiques de lecture -->
    <div class="mt-4 mb-4">
        <h2><i class="fas fa-chart-line"></i> Votre progression</h2>
        
        <div class="row mt-3">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card" style="border-left: 4px solid var(--primary-color);">
                    <div class="card-body text-center">
                        <h5 class="card-title">Livres démarrés</h5>
                        <p class="h3" style="color: var(--primary-color);">
                            <?php echo $stats_lecture['nombre_livres_demarres']; ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card" style="border-left: 4px solid var(--accent-color);">
                    <div class="card-body text-center">
                        <h5 class="card-title">En cours</h5>
                        <p class="h3" style="color: var(--accent-color);">
                            <?php echo $stats_lecture['livres_en_cours']; ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card" style="border-left: 4px solid #28a745;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Terminés</h5>
                        <p class="h3" style="color: #28a745;">
                            <?php echo $stats_lecture['livres_termines']; ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card" style="border-left: 4px solid #17a2b8;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Pages lues</h5>
                        <p class="h3" style="color: #17a2b8;">
                            <?php echo $stats_lecture['total_pages_lues']; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Livres en cours de lecture -->
    <?php if (!empty($livres_en_cours)): ?>
    <div class="mt-4 mb-4">
        <h3><i class="fas fa-book-reader"></i> Continuer la lecture</h3>
        
        <div class="row mt-3">
            <?php foreach ($livres_en_cours as $livre): ?>
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card" style="height: 100%;">
                    <div class="card-body">
                        <h5 class="card-title">
                            <?php echo htmlspecialchars($livre['titre']); ?>
                        </h5>
                        <p class="text-muted mb-2">
                            <small><?php echo htmlspecialchars($livre['auteur']); ?></small>
                        </p>
                        
                        <div class="mb-2">
                            <small>
                                <strong><?php echo $livre['page_actuelle']; ?> / <?php echo $livre['nb_pages']; ?> pages</strong>
                            </small>
                            <div class="progress mt-1" style="height: 20px;">
                                <div class="progress-bar" role="progressbar" 
                                     style="width: <?php echo $livre['pourcentage_lu']; ?>%; background: var(--primary-color);" 
                                     aria-valuenow="<?php echo $livre['pourcentage_lu']; ?>" aria-valuemin="0" aria-valuemax="100">
                                    <?php echo $livre['pourcentage_lu']; ?>%
                                </div>
                            </div>
                        </div>
                        
                        <p class="text-muted mb-3">
                            <small><i class="fas fa-clock"></i> 
                                Dernière lecture : 
                                <?php echo date('d/m/Y', strtotime($livre['date_derniere_lecture'])); ?>
                            </small>
                        </p>
                        
                        <a href="view/lecteur.php?livre=<?php echo $livre['id_livre']; ?>" class="btn btn-primary btn-sm w-100">
                            <i class="fas fa-book-open"></i> Continuer
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Derniers livres -->
    <div class="mt-4">
        <h2><i class="fas fa-star"></i> Nos derniers livres</h2>
    </div>

    <div class="livres">
        <?php if (!empty($livres)): ?>
            <?php foreach ($livres as $livre): ?>
                <div class="livre">
                    <div class="livre-cover">
                        <i class="fas fa-book" style="font-size: 3rem; color: var(--primary-color); opacity: 0.3;"></i>
                    </div>
                    <h3><?php echo htmlspecialchars($livre['titre']); ?></h3>
                    <p><strong>Auteur :</strong> <?php echo htmlspecialchars($livre['auteur']); ?></p>
                    <?php if ($livre['nb_pages'] > 0): ?>
                        <p><strong>Pages :</strong> <?php echo $livre['nb_pages']; ?></p>
                    <?php endif; ?>
                    <div class="mt-3">
                        <span style="color: var(--accent-color);">
                            <i class="fas fa-star"></i>
                        </span>
                        <span class="text-muted ml-2">(Pas encore d'avis)</span>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <a href="view/lecteur.php?livre=<?php echo $livre['id_livre']; ?>" class="btn btn-success btn-sm flex-fill">
                            <i class="fas fa-book-open"></i> Lire
                        </a>
                        <a href="view/avis.php?livre=<?php echo $livre['id_livre']; ?>" class="btn btn-primary btn-sm flex-fill">
                            <i class="fas fa-comments"></i> Avis
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Aucun livre disponible pour le moment.
            </div>
        <?php endif; ?>
    </div>
</main>

<footer>
    <p>&copy; Club de Lecture au Quartier - Geronimo </p>
</footer>
</body>
</html>