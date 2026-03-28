<?php
// Fichier pour toutes les requêtes liées aux utilisateurs
require_once dirname(__FILE__) . '/../db.php';

/**
 * Récupère tous les utilisateurs
 */
function getAllUtilisateurs() {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, role FROM utilisateurs ORDER BY username";
    $result = $mysqli->query($query);
    
    if (!$result) {
        die("Erreur requête : " . $mysqli->error);
    }
    
    $utilisateurs = [];
    while ($row = $result->fetch_assoc()) {
        $utilisateurs[] = $row;
    }
    
    return $utilisateurs;
}

/**
 * Récupère un utilisateur par son ID
 */
function getUtilisateurById($id_user) {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, role FROM utilisateurs WHERE id_user = ?";
    $stmt = $mysqli->prepare($query);
    
    if (!$stmt) {
        die("Erreur préparation : " . $mysqli->error);
    }
    
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    $utilisateur = $result->fetch_assoc();
    $stmt->close();
    
    return $utilisateur;
}

/**
 * Récupère un utilisateur par son email
 */
function getUtilisateurByEmail($email) {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, role FROM utilisateurs WHERE email = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $utilisateur = $result->fetch_assoc();
    $stmt->close();
    
    return $utilisateur;
}

/**
 * Récupère un utilisateur par son nom d'utilisateur
 */
function getUtilisateurByUsername($username) {
    global $mysqli;
    
    $query = "SELECT id_user, username, email, role FROM utilisateurs WHERE username = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $utilisateur = $result->fetch_assoc();
    $stmt->close();
    
    return $utilisateur;
}

/**
 * Récupère les statistiques des utilisateurs
 */
function getStatistiquesUtilisateurs() {
    global $mysqli;
    
    $query = "SELECT 
              COUNT(*) as total,
              SUM(CASE WHEN role = 'administrateur' THEN 1 ELSE 0 END) as admins,
              SUM(CASE WHEN role = 'moderateur' THEN 1 ELSE 0 END) as moderateurs,
              SUM(CASE WHEN role = 'membre' THEN 1 ELSE 0 END) as membres
              FROM utilisateurs";
    
    $result = $mysqli->query($query);
    
    if (!$result) {
        die("Erreur requête : " . $mysqli->error);
    }
    
    return $result->fetch_assoc();
}

/**
 * Change le rôle d'un utilisateur
 */
function changeRoleUtilisateur($id_user, $id_admin, $nouveau_role) {
    global $mysqli;
    
    // Valider le nouveau rôle
    $roles_valides = ['administrateur', 'moderateur', 'membre'];
    if (!in_array($nouveau_role, $roles_valides)) {
        return [
            'success' => false,
            'message' => 'Rôle invalide'
        ];
    }
    
    // Vérifier que l'utilisateur existe
    $user = getUtilisateurById($id_user);
    if (!$user) {
        return [
            'success' => false,
            'message' => 'Utilisateur introuvable'
        ];
    }
    
    // Ne pas modifier son propre compte
    if ($id_user == $id_admin && $nouveau_role !== 'administrateur') {
        return [
            'success' => false,
            'message' => 'Vous ne pouvez pas changer votre propre rôle'
        ];
    }
    
    // Mettre à jour le rôle
    $query = "UPDATE utilisateurs SET role = ? WHERE id_user = ?";
    $stmt = $mysqli->prepare($query);
    
    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'Erreur préparation : ' . $mysqli->error
        ];
    }
    
    $stmt->bind_param("si", $nouveau_role, $id_user);
    
    if ($stmt->execute()) {
        $stmt->close();
        return [
            'success' => true,
            'message' => 'Rôle modifié avec succès'
        ];
    } else {
        $stmt->close();
        return [
            'success' => false,
            'message' => 'Erreur lors de la modification : ' . $mysqli->error
        ];
    }
}

/**
 * Supprime un utilisateur
 */
function deleteUtilisateur($id_user, $id_admin) {
    global $mysqli;
    
    // Vérifier que l'utilisateur existe
    $user = getUtilisateurById($id_user);
    if (!$user) {
        return [
            'success' => false,
            'message' => 'Utilisateur introuvable'
        ];
    }
    
    // Ne pas supprimer son propre compte
    if ($id_user == $id_admin) {
        return [
            'success' => false,
            'message' => 'Vous ne pouvez pas supprimer votre propre compte'
        ];
    }
    
    // Ne pas supprimer les autres admins
    if ($user['role'] === 'administrateur' && $id_user != $id_admin) {
        return [
            'success' => false,
            'message' => 'Vous ne pouvez pas supprimer un administrateur'
        ];
    }
    
    // Commencer une transaction
    $mysqli->begin_transaction();
    
    try {
        // Supprimer les avis de l'utilisateur
        $query1 = "DELETE FROM avis WHERE id_user = ?";
        $stmt = $mysqli->prepare($query1);
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $stmt->close();
        
        // Supprimer l'utilisateur
        $query2 = "DELETE FROM utilisateurs WHERE id_user = ?";
        $stmt = $mysqli->prepare($query2);
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $stmt->close();
        
        $mysqli->commit();
        
        return [
            'success' => true,
            'message' => 'Utilisateur supprimé avec succès'
        ];
    } catch (Exception $e) {
        $mysqli->rollback();
        return [
            'success' => false,
            'message' => 'Erreur lors de la suppression : ' . $e->getMessage()
        ];
    }
}

/**
 * Recherche des utilisateurs
 */
function searchUtilisateurs($search_term) {
    global $mysqli;
    
    $search = "%$search_term%";
    $query = "SELECT id_user, username, email, role 
              FROM utilisateurs 
              WHERE username LIKE ? OR email LIKE ?
              ORDER BY username";
    
    $stmt = $mysqli->prepare($query);
    
    if (!$stmt) {
        die("Erreur préparation : " . $mysqli->error);
    }
    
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
 */
function getUtilisateursByRole($role) {
    global $mysqli;
    
    $roles_valides = ['administrateur', 'moderateur', 'membre'];
    if (!in_array($role, $roles_valides)) {
        return [];
    }
    
    $query = "SELECT id_user, username, email, role 
              FROM utilisateurs 
              WHERE role = ?
              ORDER BY username";
    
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
