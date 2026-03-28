<?php
/**
 * modele/livres/get.php
 * 
 * Requêtes de LECTURE pour la table livre
 * Aucune modification de données ici
 */

require_once dirname(__FILE__) . '/../../db.php';

/**
 * Récupère tous les livres avec leurs statistiques d'avis
 * @return array Liste des livres avec note moyenne et nombre d'avis
 */
function getAllLivresWithStats() {
    global $mysqli;
    
    $query = "SELECT l.id_livre, l.titre, l.auteur, l.nb_pages, l.chemin_pdf,
              COUNT(a.id) as nombre_avis,
              ROUND(AVG(a.note), 1) as note_moyenne
              FROM livre l 
              LEFT JOIN avis a ON l.id_livre = a.id_livre AND a.status = 'publie'
              GROUP BY l.id_livre
              ORDER BY note_moyenne DESC, nombre_avis DESC";
    
    $result = $mysqli->query($query);
    if (!$result) {
        error_log("Erreur DB: " . $mysqli->error);
        return [];
    }
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    
    return $livres;
}

/**
 * Récupère un livre spécifique par son ID
 * @param int $id_livre
 * @return array|null Détails du livre ou null
 */
function getLivreById($id_livre) {
    global $mysqli;
    
    $query = "SELECT id_livre, titre, auteur, nb_pages, chemin_pdf, cover FROM livre WHERE id_livre = ?";
    $stmt = $mysqli->prepare($query);
    
    if (!$stmt) {
        error_log("Erreur préparation: " . $mysqli->error);
        return null;
    }
    
    $stmt->bind_param("i", $id_livre);
    $stmt->execute();
    $result = $stmt->get_result();
    $livre = $result->fetch_assoc();
    $stmt->close();
    
    return $livre;
}

/**
 * Récupère la note moyenne et nombre d'avis pour un livre
 * @param int $id_livre
 * @return array Stats du livre
 */
function getLivreStats($id_livre) {
    global $mysqli;
    
    $query = "SELECT 
              COUNT(a.id) as nombre_avis,
              ROUND(AVG(a.note), 1) as note_moyenne
              FROM avis a 
              WHERE a.id_livre = ? AND a.status = 'publie'";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id_livre);
    $stmt->execute();
    $result = $stmt->get_result();
    $stats = $result->fetch_assoc();
    $stmt->close();
    
    return $stats ?: ['nombre_avis' => 0, 'note_moyenne' => null];
}

/**
 * Récupère tous les livres (simple)
 * @return array Liste des livres
 */
function getAllLivres() {
    global $mysqli;
    
    $query = "SELECT id_livre, titre, auteur, nb_pages, chemin_pdf, cover FROM livre ORDER BY titre ASC";
    $result = $mysqli->query($query);
    
    if (!$result) {
        error_log("Erreur DB: " . $mysqli->error);
        return [];
    }
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    
    return $livres;
}

/**
 * Récupère les X derniers livres ajoutés
 * @param int $limit Nombre de livres à retourner
 * @return array Liste des livres
 */
function getDernierLivres($limit = 6) {
    global $mysqli;
    
    $query = "SELECT id_livre, titre, auteur, nb_pages, chemin_pdf, cover
              FROM livre 
              ORDER BY id_livre DESC 
              LIMIT ?";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    $stmt->close();
    
    return array_reverse($livres);
}

/**
 * Compte le nombre total de livres
 * @return int Nombre de livres
 */
function countLivres() {
    global $mysqli;
    
    $query = "SELECT COUNT(*) as total FROM livre";
    $result = $mysqli->query($query);
    $row = $result->fetch_assoc();
    
    return (int)$row['total'];
}
?>
