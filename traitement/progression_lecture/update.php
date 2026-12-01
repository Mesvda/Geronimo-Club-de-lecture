<?php
/**
 * traitement/progression_lecture/update.php
 * 
 * Traitement pour mettre à jour la progression de lecture
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die(json_encode(['success' => false, 'message' => 'Non authentifié']));
}

require_once dirname(__FILE__) . '/../../db.php';
require_once dirname(__FILE__) . '/../../modele/progression_lecture/create.php';

// Récupérer les paramètres
$id_livre = isset($_POST['id_livre']) ? intval($_POST['id_livre']) : null;
$pages_lues = isset($_POST['pages_lues']) ? intval($_POST['pages_lues']) : null;

if (!$id_livre || $pages_lues === null) {
    http_response_code(400);
    die(json_encode(['success' => false, 'message' => 'Paramètres manquants']));
}

$id_user = $_SESSION['user_id'];

// Mettre à jour la progression
$result = updateProgression($id_user, $id_livre, $pages_lues);

// Si c'est une requête AJAX, retourner JSON
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    die(json_encode($result));
}

// Sinon, rediriger
if ($result['success']) {
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : '../../view/livres.php';
    header('Location: ' . $redirect);
} else {
    header('Location: ../../view/livres.php');
}
exit();
?>
