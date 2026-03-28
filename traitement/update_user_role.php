<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'administrateur') {
    header('Location: ../view/login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../view/gestion_utilisateurs.php');
    exit();
}

require '../db.php';

 $user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
 $role = isset($_POST['role']) ? trim($_POST['role']) : '';

if (isset($_SESSION['user_id']) && $user_id === (int)$_SESSION['user_id']) {
    header('Location: ../view/gestion_utilisateurs.php?updated=0&error=cannot_change_self');
    exit();
}

$allowed_roles = ['membre', 'moderateur', 'administrateur'];
if ($user_id <= 0 || !in_array($role, $allowed_roles, true)) {
    header('Location: ../view/gestion_utilisateurs.php?updated=0&error=invalid_input');
    exit();
}

$stmt = $mysqli->prepare('UPDATE utilisateurs SET role = ? WHERE id = ?');
if (!$stmt) {
    header('Location: ../view/gestion_utilisateurs.php?updated=0&error=prepare_failed');
    exit();
}

$stmt->bind_param('si', $role, $user_id);
if ($stmt->execute()) {
    header('Location: ../view/gestion_utilisateurs.php?updated=1');
    exit();
} else {
    header('Location: ../view/gestion_utilisateurs.php?updated=0&error=' . urlencode($stmt->error));
    exit();
}
