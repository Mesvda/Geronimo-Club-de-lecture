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

// Valider le chemin (prévenir les traversées de répertoires)
$file = basename(dirname($file)) . '/' . basename($file);

// Construire le chemin sécurisé
$basePath = dirname(__FILE__);
$filePath = realpath($basePath . '/../Livres/' . basename($file));
$allowedDir = realpath($basePath . '/../Livres');

// Vérifier que le fichier est dans le dossier autorisé
if (!$filePath || strpos($filePath, $allowedDir) !== 0) {
    http_response_code(403);
    die('Accès refusé');
}

// Vérifier que le fichier existe
if (!file_exists($filePath) || !is_file($filePath)) {
    http_response_code(404);
    die('Fichier non trouvé');
}

// Servir le fichier
header('Content-Type: application/pdf');
header('Content-Length: ' . filesize($filePath));
header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
header('Cache-Control: public, max-age=86400');

readfile($filePath);
exit;
