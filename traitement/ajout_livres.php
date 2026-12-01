<?php
require_once dirname(__FILE__) . '/../db.php';
require_once dirname(__FILE__) . '/../modele/importLivres.php';
require_once dirname(__FILE__) . '/../modele/livres/create.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Récupération des textes
    $titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
    $auteur = isset($_POST['auteur']) ? trim($_POST['auteur']) : '';
    $nb_pages = isset($_POST['nb_pages']) ? (int)$_POST['nb_pages'] : 0;

    // 2. Vérification des fichiers dans $_FILES (et non $_POST)
    // On vérifie si l'utilisateur a bien sélectionné des fichiers
    if (empty($_FILES['cover']['name']) || empty($_FILES['chemin_pdf']['name'])) {
        header('Location: ../view/new_book.php?added=0&error=missing_fields');
        exit();
    }

    if ($titre === '' || $auteur === '') {
        header('Location: ../view/new_book.php?added=0&error=missing_fields');
        exit();
    }

    // 3. Gestion de l'upload physique des fichiers
    $uploadDirCover = __DIR__ . '/../Livres/covers/';
    $uploadDirPdf = __DIR__ . '/../Livres/';
    if (!is_dir($uploadDirCover)) {
        mkdir($uploadDirCover, 0755, true);
    }

    // Génération de noms uniques
    $newCoverName = time() . '_' . basename($_FILES['cover']['name']);
    $newPdfName = time() . '_' . basename($_FILES['chemin_pdf']['name']);

    // Déplacement des fichiers
    if (move_uploaded_file($_FILES['cover']['tmp_name'], $uploadDirCover . $newCoverName) &&
        move_uploaded_file($_FILES['chemin_pdf']['tmp_name'], $uploadDirPdf . $newPdfName)) {
        
        // 4. Appel du modèle avec les chemins publics des fichiers
        $result = addLivre(
            $titre,
            $auteur,
            $nb_pages,
            'Livres/' . $newPdfName,
            'Livres/covers/' . $newCoverName
        );
        if ($result['success']) {
            header('Location: ../view/new_book.php?added=1');
        } else {
            header('Location: ../view/new_book.php?added=0&error=' . urlencode($result['message']));
        }
    } else {
        header('Location: ../view/new_book.php?added=0&error=upload_failed');
    }
    exit();

} else {
    header("Location: ../index.php");
    exit();
}