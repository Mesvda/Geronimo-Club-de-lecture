<?php
session_start();
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'header.php';
require_once '../db.php';
require_once '../modele/livres/get.php';
require_once '../modele/avis/get.php';

$pageTitle = "Tous les Livres";

// Récupérer tous les livres
$livres = getAllLivreswithStats();

$livre_id = isset($_GET['livre']) ? intval($_GET['livre']) : null;
$livre_details = null;
$avis_list = [];
$livre_stats = null;

if ($livre_id) {
    // Récupérer les détails du livre
    $livre_details = getLivreById($livre_id);
    
    // Récupérer les avis du livre
    if ($livre_details) {
        $avis_list = getAvisByLivre($livre_id);
        $livre_stats = getLivreStats($livre_id);
    }
}
?>

<main class="container mt-5 mb-5">
    <div class="mb-4">
        <h1><i class="fas fa-book"></i> Tous les Livres</h1>
        <p class="text-muted">Découvrez notre collection de <?php echo count($livres); ?> livre(s)</p>
    </div>

    <?php if (!empty($livres)): ?>
        <div class="livres">
            <?php foreach ($livres as $livre): ?>
                <div class="livre">
                    <div class="livre-cover">
                        <?php if (!empty($livre['cover'])): ?>
                            <img src="<?php echo htmlspecialchars($livre['cover']); ?>" alt="Cover de <?php echo htmlspecialchars($livre['titre']); ?>" style="width: 100px; height: auto;">
                        <?php else: ?>
                            <i class="fas fa-book" style="font-size: 3rem; color: var(--primary-color); opacity: 0.3;"></i>
                        <?php endif; ?>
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
                        <span style="color: var(--accent-color); font-weight: 600;">
                            <?php if ($livre['note_moyenne']): ?>
                            ⭐ <?php echo $livre['note_moyenne']; ?>/5
                                <?php else: ?>
                                <span style="color: #999;">Pas d'avis</span>
                                <?php endif; ?>
                                </span>
                                <span style="font-size: 0.85rem; color: #999;">
                            (<?php echo $livre['nombre_avis']; ?>)
                        </span>
                    </div>
                    <div class="d-flex gap-2 mt-3">
                        <a href="lecteur.php?livre=<?php echo $livre['id_livre']; ?>" class="btn btn-success btn-sm flex-fill">
                            <i class="fas fa-book-open"></i> Lire
                        </a>
                        <a href="avis.php?livre=<?php echo $livre['id_livre']; ?>" class="btn btn-primary btn-sm flex-fill">
                            <i class="fas fa-comments"></i> Avis
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php 
            $isLoggedIn = isset($_SESSION['user_id']);
            $username = $isLoggedIn ? htmlspecialchars($_SESSION['username'] ?? $_SESSION['user_email'] ?? 'Utilisateur') : '';
            $userRole = $isLoggedIn ? htmlspecialchars($_SESSION['user_role'] ?? 'membre') : '';
            if ($userRole === 'administrateur' || $userRole === 'moderateur'): ?>
                <li>
                    <a href="<?php echo $isInViewFolder ? 'new_book.php' : 'view/new_book.php'; ?>" class="<?php echo $currentPage === 'new_book.php' ? 'active' : ''; ?>">
                        <i class="fas fa-plus"></i> Ajouter un Livre
                    </a>
                </li>
            <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-info" role="alert">
            <i class="fas fa-info-circle"></i> Aucun livre disponible pour le moment.
        </div>
    <?php endif; ?>
</main>

<footer>
    <p>&copy; Club de Lecture au Quartier - Geronimo </p>
</footer>
</body>
</html>
