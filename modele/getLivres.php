<?php
// Fichier pour toutes les requêtes liées aux livres
require_once dirname(__FILE__) . '/../db.php';

/**
 * Récupère tous les livres avec leurs notes moyennes
 */
function getAllLivresWithNotes() {
    global $mysqli;
    
    $query = "SELECT l.id_livre, l.titre, l.auteur, l.nb_pages,
              COUNT(a.id) as nombre_avis,
              ROUND(AVG(a.note), 1) as note_moyenne
              FROM livre l 
              LEFT JOIN avis a ON l.id_livre = a.id_livre AND a.status = 'publie'
              GROUP BY l.id_livre
              ORDER BY note_moyenne DESC, nombre_avis DESC";
    
    $result = $mysqli->query($query);
    if (!$result) {
        die("Erreur requête : " . $mysqli->error);
    }
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    
    return $livres;
}

/**
 * Récupère les détails d'un livre spécifique
 */
function getLivreById($id_livre) {
    global $mysqli;
    
    $query = "SELECT * FROM livre WHERE id_livre = ?";
    $stmt = $mysqli->prepare($query);
    
    if (!$stmt) {
        die("Erreur préparation : " . $mysqli->error);
    }
    
    $stmt->bind_param("i", $id_livre);
    $stmt->execute();
    $result = $stmt->get_result();
    $livre = $result->fetch_assoc();
    $stmt->close();
    
    return $livre;
}

/**
 * Récupère la note moyenne d'un livre
 */
function getNoteMoyenneLivre($id_livre) {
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
    $note = $result->fetch_assoc();
    $stmt->close();
    
    return $note;
}

/**
 * Récupère tous les livres (simple)
 */
function getAllLivres() {
    global $mysqli;
    
    $query = "SELECT * FROM livre ORDER BY titre";
    $result = $mysqli->query($query);
    
    if (!$result) {
        die("Erreur requête : " . $mysqli->error);
    }
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    
    return $livres;
}
?>
