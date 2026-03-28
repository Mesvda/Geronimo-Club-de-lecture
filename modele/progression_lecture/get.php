<?php
/**
 * modele/progression_lecture/get.php
 * 
 * Requêtes de LECTURE pour la table progression_lecture
 */

require_once dirname(__FILE__) . '/../../db.php';

/**
 * Récupère la progression de lecture pour un utilisateur et un livre
 * @param int $id_user
 * @param int $id_livre
 * @return array|null Progression ou null
 */
function getProgressionByUserAndBook($id_user, $id_livre) {
    global $mysqli;
    
    $query = "SELECT id_progression, id_user, id_livre, page_actuelle, updated_at 
              FROM progression_lecture 
              WHERE id_user = ? AND id_livre = ?";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ii", $id_user, $id_livre);
    $stmt->execute();
    $result = $stmt->get_result();
    $progression = $result->fetch_assoc();
    $stmt->close();
    
    return $progression;
}

/**
 * Récupère toutes les progressions d'un utilisateur avec détails du livre
 * @param int $id_user
 * @return array Liste des progressions avec infos du livre
 */
function getProgressionsByUser($id_user) {
    global $mysqli;
    
    $query = "SELECT 
              p.id_progression,
              p.id_user,
              p.id_livre,
              p.page_actuelle,
              p.updated_at,
              l.titre,
              l.auteur,
              l.nb_pages,
              ROUND((p.page_actuelle / l.nb_pages) * 100, 1) as pourcentage_lu,
              l.chemin_pdf
              FROM progression_lecture p
              JOIN livre l ON p.id_livre = l.id_livre
              WHERE p.id_user = ?
              ORDER BY p.updated_at DESC";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $progressions = [];
    while ($row = $result->fetch_assoc()) {
        $progressions[] = $row;
    }
    $stmt->close();
    
    return $progressions;
}

/**
 * Récupère les livres en cours de lecture (progressions > 0% et < 100%)
 * @param int $id_user
 * @return array Liste des livres en cours
 */
function getLivresEnCours($id_user) {
    global $mysqli;
    
    $query = "SELECT 
              p.id_progression,
              p.id_user,
              p.id_livre,
              p.page_actuelle,
              p.updated_at,
              l.titre,
              l.auteur,
              l.nb_pages,
              ROUND((p.page_actuelle / l.nb_pages) * 100, 1) as pourcentage_lu
              FROM progression_lecture p
              JOIN livre l ON p.id_livre = l.id_livre
              WHERE p.id_user = ?
              AND p.page_actuelle > 0 
              AND p.page_actuelle < l.nb_pages
              ORDER BY p.updated_at DESC
              LIMIT 10";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    $stmt->close();
    
    return $livres;
}

/**
 * Récupère les livres terminés par un utilisateur
 * @param int $id_user
 * @return array Liste des livres terminés
 */
function getLivresTermines($id_user) {
    global $mysqli;
    
    $query = "SELECT 
              p.id_progression,
              p.id_user,
              p.id_livre,
              p.page_actuelle,
              p.updated_at,
              l.titre,
              l.auteur,
              l.nb_pages
              FROM progression_lecture p
              JOIN livre l ON p.id_livre = l.id_livre
              WHERE p.id_user = ? 
              AND p.page_actuelle >= l.nb_pages
              ORDER BY p.updated_at DESC";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    $stmt->close();
    
    return $livres;
}

/**
 * Récupère les statistiques de lecture pour un utilisateur
 * @param int $id_user
 * @return array Statistiques (pages_lues_total, livres_termines, livres_en_cours, etc)
 */
function getStatistiquesLecture($id_user) {
    global $mysqli;
    
    $query = "SELECT 
              COUNT(DISTINCT id_livre) as nombre_livres_demarres,
              SUM(CASE WHEN page_actuelle >= nb_pages THEN 1 ELSE 0 END) as livres_termines,
              SUM(CASE WHEN page_actuelle > 0 AND page_actuelle < nb_pages THEN 1 ELSE 0 END) as livres_en_cours,
              SUM(page_actuelle) as total_pages_lues,
              MAX(updated_at) as derniere_lecture
              FROM (
                SELECT p.*, l.nb_pages
                FROM progression_lecture p
                JOIN livre l ON p.id_livre = l.id_livre
                WHERE p.id_user = ?
              ) as stats";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $stats = $result->fetch_assoc();
    $stmt->close();
    
    // Fournir des valeurs par défaut
    return [
        'nombre_livres_demarres' => $stats['nombre_livres_demarres'] ?? 0,
        'livres_termines' => $stats['livres_termines'] ?? 0,
        'livres_en_cours' => $stats['livres_en_cours'] ?? 0,
        'total_pages_lues' => $stats['total_pages_lues'] ?? 0,
        'derniere_lecture' => $stats['derniere_lecture'] ?? null
    ];
}

?>
