<?php
session_start();

// Vérifier que l'utilisateur est connecté et est admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrateur') {
    header("Location: ../view/login.php");
    exit();
}

// Vérifier que les données ont été envoyées en POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../view/gestion_utilisateurs.php");
    exit();
}

// Récupérer les données
$id_user = isset($_POST['id_user']) ? intval($_POST['id_user']) : null;
$id_admin = $_SESSION['user_id'];

// Inclure les fonctions
include '../modele/getUtilisateurs.php';

// Supprimer l'utilisateur
$result = deleteUtilisateur($id_user, $id_admin);

// Stocker le message dans la session et rediriger
if ($result['success']) {
    $_SESSION['succes'] = $result['message'];
} else {
    $_SESSION['erreur'] = $result['message'];
}

header("Location: ../view/gestion_utilisateurs.php");
exit();
?>
