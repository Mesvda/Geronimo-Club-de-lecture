<?php
/**
 * modele/avis/get.php
 * 
 * Requêtes de LECTURE pour la table avis
 */

require_once dirname(__FILE__) . '/../../db.php';

/**
 * Récupère tous les avis d'un livre
 * @param int $id_livre
 * @return array Liste des avis publiés
 */
function getAvisByLivre($id_livre) {
    global $mysqli;
    
    $query = "SELECT a.id, a.commentaire, a.note, a.id_user, u.username, a.id_livre
              FROM avis a
              JOIN utilisateurs u ON a.id_user = u.id_user
              WHERE a.id_livre = ? AND a.status = 'publie'
              ORDER BY a.id DESC";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id_livre);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $avis = [];
    while ($row = $result->fetch_assoc()) {
        $avis[] = $row;
    }
    $stmt->close();
    
    return $avis;
}

/**
 * Récupère un avis spécifique
 * @param int $id
 * @return array|null
 */
function getAvisById($id) {
    global $mysqli;
    
    $query = "SELECT id, commentaire, note, id_user, id_livre, status 
              FROM avis 
              WHERE id = ?";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $avis = $result->fetch_assoc();
    $stmt->close();
    
    return $avis;
}

/**
 * Vérifie si un utilisateur a déjà donné un avis sur un livre
 * @param int $id_user
 * @param int $id_livre
 * @return array|null Avis existant ou null
 */
function getAvisUtilisateurLivre($id_user, $id_livre) {
    global $mysqli;
    
    $query = "SELECT id, commentaire, note, status 
              FROM avis 
              WHERE id_user = ? AND id_livre = ?";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ii", $id_user, $id_livre);
    $stmt->execute();
    $result = $stmt->get_result();
    $avis = $result->fetch_assoc();
    $stmt->close();
    
    return $avis;
}

/**
 * Récupère les avis en attente de modération
 * @return array Avis non publiés
 */
function getAvisEnAttente() {
    global $mysqli;
    
    $query = "SELECT a.id, a.commentaire, a.note, a.id_user, u.username, a.id_livre, l.titre
              FROM avis a
              JOIN utilisateurs u ON a.id_user = u.id_user
              JOIN livre l ON a.id_livre = l.id_livre
              WHERE a.status != 'publie'
              ORDER BY a.id DESC";
    
    $result = $mysqli->query($query);
    
    $avis = [];
    while ($row = $result->fetch_assoc()) {
        $avis[] = $row;
    }
    
    return $avis;
}
?>
