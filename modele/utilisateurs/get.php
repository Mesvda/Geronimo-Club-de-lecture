<?php
/**
 * modele/utilisateurs/get.php
 * 
 * Requêtes de LECTURE pour la table utilisateurs
 */

require_once dirname(__FILE__) . '/../../db.php';

/**
 * Récupère tous les utilisateurs
 * @return array Liste des utilisateurs
 */
function getAllUtilisateurs() {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, role FROM utilisateurs ORDER BY username ASC";
    $result = $mysqli->query($query);
    
    if (!$result) {
        error_log("Erreur DB: " . $mysqli->error);
        return [];
    }
    
    $utilisateurs = [];
    while ($row = $result->fetch_assoc()) {
        $utilisateurs[] = $row;
    }
    
    return $utilisateurs;
}

/**
 * Récupère un utilisateur par son ID
 * @param int $id_user
 * @return array|null
 */
function getUtilisateurById($id_user) {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, role FROM utilisateurs WHERE id_user = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

/**
 * Récupère un utilisateur par son email
 * @param string $email
 * @return array|null
 */
function getUtilisateurByEmail($email) {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, mot_de_passe, role FROM utilisateurs WHERE email = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

/**
 * Récupère un utilisateur par son nom d'utilisateur
 * @param string $username
 * @return array|null
 */
function getUtilisateurByUsername($username) {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, role FROM utilisateurs WHERE username = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    return $user;
}

/**
 * Récupère les statistiques des utilisateurs
 * @return array Stats par rôle
 */
function getStatistiquesUtilisateurs() {
    global $mysqli;
    
    $query = "SELECT 
              COUNT(*) as total,
              SUM(CASE WHEN role = 'administrateur' THEN 1 ELSE 0 END) as administrateur,
              SUM(CASE WHEN role = 'moderateur' THEN 1 ELSE 0 END) as moderateur,
              SUM(CASE WHEN role = 'membre' THEN 1 ELSE 0 END) as membre
              FROM utilisateurs";
    
    $result = $mysqli->query($query);
    $stats = $result->fetch_assoc();
    
    return $stats;
}

/**
 * Recherche des utilisateurs par username ou email
 * @param string $search_term
 * @return array Utilisateurs trouvés
 */
function searchUtilisateurs($search_term) {
    global $mysqli;
    
    $search = "%$search_term%";
    $query = "SELECT id_user, username, email, role 
              FROM utilisateurs 
              WHERE username LIKE ? OR email LIKE ?
              ORDER BY username ASC";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $utilisateurs = [];
    while ($row = $result->fetch_assoc()) {
        $utilisateurs[] = $row;
    }
    $stmt->close();
    
    return $utilisateurs;
}

/**
 * Filtre les utilisateurs par rôle
 * @param string $role
 * @return array Utilisateurs avec ce rôle
 */
function getUtilisateursByRole($role) {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, role 
              FROM utilisateurs 
              WHERE role = ?
              ORDER BY username ASC";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("s", $role);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $utilisateurs = [];
    while ($row = $result->fetch_assoc()) {
        $utilisateurs[] = $row;
    }
    $stmt->close();
    
    return $utilisateurs;
}
?>
