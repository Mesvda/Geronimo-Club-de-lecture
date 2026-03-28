<?php
// Logique pour ajouter un nouveau livre
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    if ($_SESSION['user_role'] !== 'administrateur' && $_SESSION['user_role'] !== 'moderateur') {
    header("Location: ../index.php");
    exit();
    }

}

include 'header.php';
include '../modele/importLivres.php';
?>
<main class="container mt-5 mb-5">
    <h1><i class="fas fa-plus"></i> Ajouter un Nouveau Livre</h1>
    <p class="text-muted">Remplissez les informations ci-dessous pour ajouter un nouveau livre à la collection.</p>

    <form action="../traitement/ajout_livres.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre du Livre</label>
            <input type="text" class="form-control" id="titre" name="titre" required>
        </div>

        <div class="mb-3">
            <label for="auteur" class="form-label">Auteur</label>
            <input type="text" class="form-control" id="auteur" name="auteur" required>
        </div>

        <div class="mb-3">
            <label for="nb_pages" class="form-label">Nombre de Pages</label>
            <input type="number" class="form-control" id="nb_pages" name="nb_pages">
        </div>

        <div class="mb-3">
            <label for="cover" class="form-label">Image de Couverture</label>
            <input type="file" class="form-control" id="cover" name="cover" required>
        </div>

        <div class="mb-3">
            <label for="chemin_pdf" class="form-label">Fichier PDF</label>
            <input type="file" class="form-control" id="chemin_pdf" name="chemin_pdf">
        </div>

        <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Ajouter le Livre</button>
    </form>
    <button class="btn btn-secondary mt-3" onclick="window.history.back();"><i class="fas fa-arrow-left"></i> Retour</button>
</main>