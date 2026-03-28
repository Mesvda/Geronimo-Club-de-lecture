<?php
if (session_status() === PHP_SESSION_NONE) session_start();

// Si la requête n'est pas en POST, seuls les administrateurs peuvent accéder au script.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'administrateur') {
        header("Location: ..index.php");
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require '../db.php';
    require '../modele/functionAjtUser.php';
    
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $role = 'membre';

    if ($email === '' || $password === '' || $username === '') {
        header('Location: ../view/login.php?created=0&error=missing_fields');
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    ajout_utilisateur($username, $email, $password, $role);
} else {
    header("Location: ../index.php");
    exit();
}

?>