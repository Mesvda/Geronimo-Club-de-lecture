<?php
session_start();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: ../view/login.php");
    exit();
}

// Vérifier que les données ont été envoyées en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../view/avis.php");
    exit();
}

// Récupérer les données du formulaire
$id_livre = isset($_POST['id_livre']) ? intval($_POST['id_livre']) : null;
$note = isset($_POST['note']) ? intval($_POST['note']) : null;
$commentaire = isset($_POST['commentaire']) ? trim($_POST['commentaire']) : '';
$id_user = $_SESSION['user_id'];

// Inclure les fonctions
include '../modele/getAvis.php';

// Ajouter l'avis
$result = addAvis($id_livre, $id_user, $note, $commentaire);

// Stocker le message dans la session et rediriger
if ($result['success']) {
    $_SESSION['succes'] = $result['message'];
} else {
    $_SESSION['erreur'] = $result['message'];
}

header("Location: ../view/avis.php?livre=$id_livre");
exit();
?>
