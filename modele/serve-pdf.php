<?php
// modele/serve-pdf.php
// Déplacement de serve-pdf.php dans le dossier modele

session_start();

// Vérifier l'authentification
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    die('Non authentifié');
}

// Récupérer le paramètre du fichier
$file = isset($_GET['file']) ? $_GET['file'] : null;

if (!$file) {
    http_response_code(400);
    die('Paramètre file manquant');
}

// Construire le chemin sécurisé
$basePath = realpath(dirname(__FILE__) . '/..');
$candidate = realpath($basePath . '/' . ltrim(str_replace('\\', '/', $file), '/'));
$allowedDir = realpath($basePath . '/Livres');

// Vérifier que le fichier est dans le dossier autorisé
if (!$candidate || strpos($candidate, $allowedDir . DIRECTORY_SEPARATOR) !== 0) {
    http_response_code(403);
    die('Accès refusé');
}

// Vérifier que le fichier existe
if (!is_file($candidate)) {
    http_response_code(404);
    die('Fichier non trouvé');
}

// Servir le fichier
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($candidate));
header('Content-Disposition: inline; filename="' . basename($candidate) . '"');
header('Cache-Control: public, max-age=86400');

readfile($candidate);
exit;
