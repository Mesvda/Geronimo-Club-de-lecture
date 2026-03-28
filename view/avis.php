<?php
$pageTitle = "Avis et Critiques";
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'header.php';
require_once '../db.php';
require_once '../modele/livres/get.php';
require_once '../modele/avis/get.php';

// Récupérer tous les livres avec leurs notes moyennes
$livres = getAllLivresWithStats();

// Récupérer le livre sélectionné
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

<main class="container">
    <div class="mt-4 mb-5">
        <h2><i class="fas fa-star"></i> Avis et Critiques</h2>
    </div>

    <div style="display: grid; grid-template-columns: 300px 1fr; gap: 2rem;">
        <!-- Sidebar : Liste des livres -->
        <div>
            <div class="card">
                <div class="card-header">
                    <h5 style="margin: 0;"><i class="fas fa-book"></i> Nos Livres</h5>
                </div>
                <div class="card-body" style="padding: 0;">
                    <div style="max-height: 600px; overflow-y: auto;">
                        <?php foreach ($livres as $livre): ?>
                            <a href="?livre=<?php echo $livre['id_livre']; ?>" 
                               style="display: block; padding: 1rem; border-bottom: 1px solid #eee; text-decoration: none; color: inherit; transition: all 0.3s ease;"
                               onmouseover="this.style.backgroundColor='#f8f9fa'; this.style.paddingLeft='1.5rem';"
                               onmouseout="this.style.backgroundColor='transparent'; this.style.paddingLeft='1rem';">
                                <div style="font-weight: 600; color: var(--primary-color); margin-bottom: 0.25rem;">
                                    <?php echo htmlspecialchars($livre['titre']); ?>
                                </div>
                                <div style="font-size: 0.9rem; color: #666; margin-bottom: 0.5rem;">
                                    <?php echo htmlspecialchars($livre['auteur']); ?>
                                </div>
                                <div style="display: flex; justify-content: space-between; align-items: center;">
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
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section principale : Détails du livre et avis -->
        <div>
            <?php if ($livre_id && $livre_details): ?>
                <!-- Détails du livre -->
                <div class="card mb-4">
                    <div class="card-header" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);">
                        <div style="display: flex; justify-content: space-between; align-items: start;">
                            <div>
                                <h3 class="card-title"><?php echo htmlspecialchars($livre_details['titre']); ?></h3>
                                <p style="margin: 0.5rem 0 0 0; color: var(--secondary-color);">
                                    <i class="fas fa-pen"></i> <?php echo htmlspecialchars($livre_details['auteur']); ?>
                                </p>
                            </div>
                            <div style="text-align: right; color: white;">
                                <?php 
                                if ($livre_stats && $livre_stats['note_moyenne']): 
                                ?>
                                    <div style="font-size: 2rem; font-weight: bold;">
                                        <?php echo $livre_stats['note_moyenne']; ?>/5
                                    </div>
                                    <div style="font-size: 0.9rem;">
                                        ⭐ Sur <?php echo $livre_stats['nombre_avis']; ?> avis
                                    </div>
                                <?php else: ?>
                                    <div style="font-size: 1.2rem;">Pas d'avis</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 1.5rem;">
                            <div>
                                <h6 style="color: var(--primary-color); font-weight: 600; margin-bottom: 0.5rem;">Nombre de pages</h6>
                                <p style="margin: 0;"><?php echo $livre_details['nb_pages']; ?> pages</p>
                            </div>
                        </div>
                        <a href="lecteur.php?livre=<?php echo $livre_id; ?>" class="btn btn-success">
                            <i class="fas fa-book-open"></i> Lire ce livre
                        </a>
                    </div>
                </div>

                <!-- Formulaire pour ajouter un avis -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 style="margin: 0;"><i class="fas fa-comment"></i> Donner votre avis</h5>
                    </div>
                    <div class="card-body">
                        <form action="../traitement/ajouter_avis.php" method="POST">
                            <input type="hidden" name="id_livre" value="<?php echo $livre_id; ?>">
                            
                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="note" class="form-label" style="font-weight: 600; margin-bottom: 1rem;">
                                    Votre note
                                </label>
                                <div style="display: flex; gap: 1rem; align-items: center;">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <label style="cursor: pointer; font-size: 2rem; margin: 0;">
                                            <input type="radio" name="note" value="<?php echo $i; ?>" required style="display: none;">
                                            <span class="star" data-value="<?php echo $i; ?>" style="color: #ddd; transition: all 0.2s ease; cursor: pointer;">★</span>
                                        </label>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <div class="form-group" style="margin-bottom: 1.5rem;">
                                <label for="commentaire" class="form-label" style="font-weight: 600;">Commentaire</label>
                                <textarea id="commentaire" name="commentaire" class="form-control" rows="5" placeholder="Partage ton avis sur ce livre..." style="padding: 1rem; font-size: 1rem;"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-send"></i> Publier mon avis
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Liste des avis -->
                <div class="card">
                    <div class="card-header">
                        <h5 style="margin: 0;"><i class="fas fa-comments"></i> Avis des lecteurs (<?php echo count($avis_list); ?>)</h5>
                    </div>
                    <div class="card-body" style="padding: 0;">
                        <?php if (count($avis_list) > 0): ?>
                            <?php foreach ($avis_list as $avis): ?>
                                <div style="padding: 1.5rem; border-bottom: 1px solid #eee; display: flex; gap: 1rem;">
                                    <div style="flex: 1;">
                                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
                                            <div>
                                                <h6 style="margin: 0; font-weight: 600; color: var(--primary-color);">
                                                    <?php echo htmlspecialchars($avis['username']); ?>
                                                </h6>
                                                <p style="margin: 0; font-size: 0.9rem; color: #999;">
                                                    <i class="fas fa-calendar"></i> 
                                                    <?php echo date('d/m/Y', strtotime($avis['id'])); // À adapter selon votre structure ?>
                                                </p>
                                            </div>
                                            <div style="text-align: right;">
                                                <div style="color: var(--accent-color); font-size: 1.3rem; font-weight: bold;">
                                                    <?php echo str_repeat('★', $avis['note']) . str_repeat('☆', 5 - $avis['note']); ?>
                                                </div>
                                                <p style="margin: 0; font-size: 0.9rem; color: #666;">
                                                    <?php echo $avis['note']; ?>/5
                                                </p>
                                            </div>
                                        </div>
                                        <p style="margin: 0.5rem 0 0 0; line-height: 1.6; color: #333;">
                                            <?php echo htmlspecialchars($avis['commentaire']); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div style="padding: 3rem; text-align: center; color: #999;">
                                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                                <p>Aucun avis pour ce livre. Sois le premier à donner ton avis !</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div style="padding: 3rem; text-align: center; color: #999;">
                    <i class="fas fa-book-open" style="font-size: 4rem; margin-bottom: 1rem; display: block;"></i>
                    <h4>Sélectionne un livre</h4>
                    <p>Choisis un livre dans la liste pour voir les avis et en ajouter un.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<script>
// Gestion du système de notation par étoiles
document.querySelectorAll('.star').forEach(star => {
    star.addEventListener('click', function() {
        const value = this.dataset.value;
        document.querySelector(`input[name="note"][value="${value}"]`).checked = true;
        
        document.querySelectorAll('.star').forEach(s => {
            if (s.dataset.value <= value) {
                s.style.color = 'var(--accent-color)';
            } else {
                s.style.color = '#ddd';
            }
        });
    });
    
    star.addEventListener('mouseover', function() {
        const value = this.dataset.value;
        document.querySelectorAll('.star').forEach(s => {
            if (s.dataset.value <= value) {
                s.style.color = 'var(--accent-color)';
            } else {
                s.style.color = '#ddd';
            }
        });
    });
});

document.addEventListener('mouseout', function() {
    const checked = document.querySelector('input[name="note"]:checked');
    document.querySelectorAll('.star').forEach(s => {
        if (checked && s.dataset.value <= checked.value) {
            s.style.color = 'var(--accent-color)';
        } else {
            s.style.color = '#ddd';
        }
    });
});
</script>

</body>
</html>
