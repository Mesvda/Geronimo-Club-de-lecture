<?php
$pageTitle = "Inscription";
include 'header.php';
?>

<main class="container-fluid">
    <div style="display: flex; justify-content: center; align-items: flex-start; min-height: calc(100vh - 80px); padding: 3rem 0;">
        <div style="width: 70%; max-width: 800px;">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-plus"></i> Créer un compte</h3>
                </div>
                <div class="card-body" style="padding: 2.5rem;">
                    <p class="text-muted text-center mb-5" style="font-size: 1.1rem;">Rejoins notre communauté de lecteurs presque passionnés </p>
                    
                    <form action="../traitement/ajout_utilisateur.php" method="POST">
                        <div class="form-group" style="margin-bottom: 2rem;">
                            <label for="username" class="form-label" style="font-size: 1rem; margin-bottom: 0.75rem;">
                                <i class="fas fa-user"></i> Nom d'utilisateur
                            </label>
                            <input type="text" id="username" name="username" class="form-control" placeholder="Choisis un nom d'utilisateur" required style="padding: 0.875rem; font-size: 1rem;">
                            <small class="text-muted" style="display: block; margin-top: 0.5rem; font-size: 0.9rem;">Entre 3 et 20 caractères</small>
                        </div>

                        <div class="form-group" style="margin-bottom: 2rem;">
                            <label for="email" class="form-label" style="font-size: 1rem; margin-bottom: 0.75rem;">
                                <i class="fas fa-envelope"></i> Email
                            </label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="ton.email@exemple.com" required style="padding: 0.875rem; font-size: 1rem;">
                            <small class="text-muted" style="display: block; margin-top: 0.5rem; font-size: 0.9rem;">Nous ne partagerons jamais ton email</small>
                        </div>

                        <div class="form-group" style="margin-bottom: 2rem;">
                            <label for="password" class="form-label" style="font-size: 1rem; margin-bottom: 0.75rem;">
                                <i class="fas fa-lock"></i> Mot de passe
                            </label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Minimum 6 caractères" required style="padding: 0.875rem; font-size: 1rem;">
                            <small class="text-muted" style="display: block; margin-top: 0.5rem; font-size: 0.9rem;">Utilise majuscules, minuscules et chiffres</small>
                        </div>

                        <div class="form-group" style="margin-bottom: 2rem;">
                            <label for="confirm_password" class="form-label" style="font-size: 1rem; margin-bottom: 0.75rem;">
                                <i class="fas fa-lock"></i> Confirmer le mot de passe
                            </label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="Confirme ton mot de passe" required style="padding: 0.875rem; font-size: 1rem;">
                        </div>

                        <div class="form-group" style="margin-bottom: 2rem;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms" style="padding-left: 0.5rem; font-size: 1rem;">
                                    J'accepte les <a href="#" class="text-primary">conditions d'utilisation</a>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" style="padding: 0.875rem; font-size: 1.05rem; margin-top: 1rem;">
                            <i class="fas fa-check-circle"></i> Créer mon compte
                        </button>
                    </form>
                </div>

                <div class="card-footer text-center" style="padding: 2rem;">
                    <p class="text-muted" style="margin: 0; font-size: 1rem;">Déjà inscrit ? <a href="login.php" class="text-primary" style="font-weight: 600;">Se connecter</a></p>
                </div>
            </div>

            <!-- Section avantages -->
            <div style="margin-top: 3rem;">
                <div class="card" style="background: linear-gradient(135deg, #fff8dc 0%, #fffaf0 100%); border: none;">
                    <div class="card-body" style="padding: 2.5rem;">
                        <h5 class="text-center mb-4" style="font-size: 1.2rem; font-weight: 600;"><i class="fas fa-heart text-danger"></i> Pourquoi rejoindre ?</h5>
                        <ul style="list-style: none; padding: 0;">
                            <li style="margin-bottom: 1.5rem; font-size: 1.05rem;">
                                <i class="fas fa-check text-success"></i>
                                <span style="margin-left: 0.75rem;">Partage tes avis sur les livres</span>
                            </li>
                            <li style="margin-bottom: 1.5rem; font-size: 1.05rem;">
                                <i class="fas fa-check text-success"></i>
                                <span style="margin-left: 0.75rem;">Découvre de nouveaux lecteurs</span>
                            </li>
                            <li style="margin-bottom: 1.5rem; font-size: 1.05rem;">
                                <i class="fas fa-check text-success"></i>
                                <span style="margin-left: 0.75rem;">Crée ta liste de lectures</span>
                            </li>
                            <li style="margin-bottom: 1.5rem; font-size: 1.05rem;">
                                <i class="fas fa-check text-success"></i>
                                <span style="margin-left: 0.75rem;">Participe aux discussions</span>
                            </li>
                            <li style="font-size: 1.05rem;">
                                <i class="fas fa-check text-success"></i>
                                <span style="margin-left: 0.75rem;">Accès exclusif aux événements</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>

<style>
.form-check-input {
    cursor: pointer;
    width: 1.2rem;
    height: 1.2rem;
}

.form-check-label {
    cursor: pointer;
}

.form-check-label a {
    text-decoration: none;
}

.form-check-label a:hover {
    text-decoration: underline;
}
</style>

</body>
</html>