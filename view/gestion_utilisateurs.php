<?php
$pageTitle = "Gestion des Utilisateurs";
session_start();

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['user_role'] !== 'administrateur') {
    header("Location: ../index.php");
    exit();
}

require_once '../db.php';
include 'header.php';
include '../modele/getUtilisateurs.php';

// Récupérer les paramètres de recherche et filtrage
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$filter_role = isset($_GET['role']) ? trim($_GET['role']) : '';

// Récupérer les utilisateurs selon les filtres
if ($search) {
    $utilisateurs = searchUtilisateurs($search);
} elseif ($filter_role) {
    $utilisateurs = getUtilisateursByRole($filter_role);
} else {
    $utilisateurs = getAllUtilisateurs();
}

// Récupérer les statistiques
$stats = getStatistiquesUtilisateurs();

// Récupérer les messages de session
$succes = isset($_SESSION['succes']) ? $_SESSION['succes'] : null;
$erreur = isset($_SESSION['erreur']) ? $_SESSION['erreur'] : null;
unset($_SESSION['succes']);
unset($_SESSION['erreur']);
?>

<main class="container">
    <div class="mt-4 mb-4">
        <h2><i class="fas fa-users"></i> Gestion des Utilisateurs</h2>
    </div>

    <!-- Messages de succès/erreur -->
    <?php if ($succes): ?>
        <div class="alert alert-success" style="margin-bottom: 2rem;">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($succes); ?>
        </div>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <div class="alert alert-danger" style="margin-bottom: 2rem;">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($erreur); ?>
        </div>
    <?php endif; ?>

    <!-- Statistiques -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div class="card">
            <div class="card-body text-center">
                <div style="font-size: 2.5rem; font-weight: bold; color: var(--primary-color); margin-bottom: 0.5rem;">
                    <?php echo $stats['total']; ?>
                </div>
                <p style="margin: 0; color: #666; font-size: 1rem;">
                    <i class="fas fa-users"></i> Utilisateurs totaux
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body text-center">
                <div style="font-size: 2.5rem; font-weight: bold; color: #dc3545; margin-bottom: 0.5rem;">
                    <?php echo $stats['admins']; ?>
                </div>
                <p style="margin: 0; color: #666; font-size: 1rem;">
                    <i class="fas fa-crown"></i> Administrateurs
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body text-center">
                <div style="font-size: 2.5rem; font-weight: bold; color: #ffc107; margin-bottom: 0.5rem;">
                    <?php echo $stats['moderateurs']; ?>
                </div>
                <p style="margin: 0; color: #666; font-size: 1rem;">
                    <i class="fas fa-shield-alt"></i> Modérateurs
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-body text-center">
                <div style="font-size: 2.5rem; font-weight: bold; color: #28a745; margin-bottom: 0.5rem;">
                    <?php echo $stats['membres']; ?>
                </div>
                <p style="margin: 0; color: #666; font-size: 1rem;">
                    <i class="fas fa-user"></i> Membres
                </p>
            </div>
        </div>
    </div>

    <!-- Filtres et recherche -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" style="display: grid; grid-template-columns: 1fr 150px 150px; gap: 1rem; align-items: end;">
                <div>
                    <label for="search" class="form-label" style="font-weight: 600; margin-bottom: 0.5rem;">
                        <i class="fas fa-search"></i> Rechercher
                    </label>
                    <input type="text" id="search" name="search" class="form-control" 
                           placeholder="Nom d'utilisateur ou email..." 
                           value="<?php echo htmlspecialchars($search); ?>"
                           style="padding: 0.75rem;">
                </div>

                <div>
                    <label for="role" class="form-label" style="font-weight: 600; margin-bottom: 0.5rem;">
                        <i class="fas fa-filter"></i> Rôle
                    </label>
                    <select id="role" name="role" class="form-select" style="padding: 0.75rem;">
                        <option value="">Tous</option>
                        <option value="administrateur" <?php echo $filter_role === 'administrateur' ? 'selected' : ''; ?>>Admin</option>
                        <option value="moderateur" <?php echo $filter_role === 'moderateur' ? 'selected' : ''; ?>>Modérateur</option>
                        <option value="membre" <?php echo $filter_role === 'membre' ? 'selected' : ''; ?>>Membre</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-check"></i> Filtrer
                </button>
            </form>

            <?php if ($search || $filter_role): ?>
                <div style="margin-top: 1rem;">
                    <a href="gestion_utilisateurs.php" class="btn btn-secondary btn-sm">
                        <i class="fas fa-times"></i> Réinitialiser les filtres
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tableau des utilisateurs -->
    <div class="card">
        <div class="card-header">
            <h5 style="margin: 0;"><i class="fas fa-table"></i> Utilisateurs (<?php echo count($utilisateurs); ?>)</h5>
        </div>

        <?php if (count($utilisateurs) > 0): ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom d'utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $user): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                <?php if ($user['id_user'] == $_SESSION['user_id']): ?>
                                    <span style="margin-left: 0.5rem; background: var(--accent-color); color: var(--dark-color); padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.8rem; font-weight: 600;">
                                        Vous
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <i class="fas fa-envelope"></i> 
                                <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>" style="text-decoration: none; color: var(--primary-color);">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </a>
                            </td>
                            <td>
                                <span class="role-badge <?php echo strtolower($user['role']); ?>">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['id_user'] != $_SESSION['user_id']): ?>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <!-- Bouton modifier le rôle -->
                                        <button type="button" class="btn btn-sm" 
                                                style="background: none; border: none; color: var(--primary-color); cursor: pointer; padding: 0.5rem;"
                                                onclick="openChangeRoleModal(<?php echo $user['id_user']; ?>, '<?php echo htmlspecialchars($user['username']); ?>', '<?php echo $user['role']; ?>');"
                                                title="Changer le rôle">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <!-- Bouton supprimer -->
                                        <?php if ($user['role'] !== 'administrateur'): ?>
                                            <button type="button" class="btn btn-sm" 
                                                    style="background: none; border: none; color: #dc3545; cursor: pointer; padding: 0.5rem;"
                                                    onclick="openDeleteModal(<?php echo $user['id_user']; ?>, '<?php echo htmlspecialchars($user['username']); ?>');"
                                                    title="Supprimer l'utilisateur">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 0.9rem;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="padding: 3rem; text-align: center; color: #999;">
                <i class="fas fa-inbox" style="font-size: 3rem; margin-bottom: 1rem; display: block;"></i>
                <p>Aucun utilisateur trouvé.</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- Modal pour changer le rôle -->
<div id="changeRoleModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 400px; width: 90%;">
        <div class="card-header">
            <h5 style="margin: 0;"><i class="fas fa-edit"></i> Changer le rôle de l'utilisateur</h5>
        </div>
        <form method="POST" action="../traitement/change_role_user.php">
            <div class="card-body">
                <p id="usernameDisplay" style="margin-bottom: 1.5rem; font-weight: 600;"></p>
                
                <input type="hidden" id="userId" name="id_user">
                
                <div class="form-group">
                    <label for="roleSelect" class="form-label" style="font-weight: 600; margin-bottom: 0.75rem;">
                        Nouveau rôle
                    </label>
                    <select id="roleSelect" name="role" class="form-select" required style="padding: 0.75rem;">
                        <option value="administrateur">Administrateur</option>
                        <option value="moderateur">Modérateur</option>
                        <option value="membre">Membre</option>
                    </select>
                </div>
            </div>
            <div class="card-footer" style="padding: 1rem; border-top: 1px solid #eee; display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closeChangeRoleModal()">
                    <i class="fas fa-times"></i> Annuler
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check"></i> Valider
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal pour supprimer un utilisateur -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 400px; width: 90%;">
        <div class="card-header" style="background: #dc3545; color: white;">
            <h5 style="margin: 0;"><i class="fas fa-exclamation-triangle"></i> Supprimer l'utilisateur</h5>
        </div>
        <form method="POST" action="../traitement/delete_user.php">
            <div class="card-body">
                <p style="margin-bottom: 1.5rem; color: #333;">
                    Êtes-vous sûr de vouloir supprimer <strong id="deleteUsernameDisplay"></strong> ? Cette action est irréversible.
                </p>
                
                <input type="hidden" id="deleteUserId" name="id_user">
                
                <div style="padding: 1rem; background: #fff3cd; border-radius: 4px; margin-bottom: 1rem;">
                    <p style="margin: 0; font-size: 0.9rem; color: #856404;">
                        <i class="fas fa-info-circle"></i> Les avis de cet utilisateur seront supprimés.
                    </p>
                </div>
            </div>
            <div class="card-footer" style="padding: 1rem; border-top: 1px solid #eee; display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">
                    <i class="fas fa-times"></i> Annuler
                </button>
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Supprimer
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<script>
// Gestion des modales
function openChangeRoleModal(userId, username, currentRole) {
    document.getElementById('userId').value = userId;
    document.getElementById('usernameDisplay').textContent = 'Utilisateur: ' + username;
    document.getElementById('roleSelect').value = currentRole;
    document.getElementById('changeRoleModal').style.display = 'flex';
}

function closeChangeRoleModal() {
    document.getElementById('changeRoleModal').style.display = 'none';
}

function openDeleteModal(userId, username) {
    document.getElementById('deleteUserId').value = userId;
    document.getElementById('deleteUsernameDisplay').textContent = username;
    document.getElementById('deleteModal').style.display = 'flex';
}

function closeDeleteModal() {
    document.getElementById('deleteModal').style.display = 'none';
}

// Fermer les modales en cliquant en dehors
document.getElementById('changeRoleModal').addEventListener('click', function(e) {
    if (e.target === this) closeChangeRoleModal();
});

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});

// Fermer avec la touche Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeChangeRoleModal();
        closeDeleteModal();
    }
});
</script>

</body>
</html>
