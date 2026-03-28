<?php
$pageTitle = "Connexion";
include 'header.php';
?>

<main class="container">
    <div class="row mt-5">
        <div class="col-2" style="margin: 50px auto; max-width: 400px;">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Connexion</h3>
                </div>
                <div class="card-body">
                    <form action="../modele/script_login.php" method="POST">
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="password" class="form-label">Mot de passe</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <p class="text-muted">Pas de compte ? <a href="sign_in.php" class="text-primary">S'inscrire</a></p>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
