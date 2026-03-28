<?php
/**
 * modele/utilisateurs/create.php
 * 
 * Requêtes de CRÉATION et MODIFICATION pour la table utilisateurs
 */

require_once dirname(__FILE__) . '/../../db.php';

/**
 * Crée un nouvel utilisateur
 * @param string $username
 * @param string $email
 * @param string $mot_de_passe (en clair, sera hashé)
 * @return array ['success' => bool, 'id' => int|null, 'message' => string]
 */
function createUtilisateur($username, $email, $mot_de_passe) {
    global $mysqli;
    
    // Validation
    if (empty($username) || empty($email) || empty($mot_de_passe)) {
        return [
            'success' => false,
            'message' => 'Tous les champs sont requis'
        ];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            'success' => false,
            'message' => 'Email invalide'
        ];
    }
    
    // Vérifier que l'utilisateur n'existe pas
    $check = $mysqli->prepare("SELECT id_user FROM utilisateurs WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        return [
            'success' => false,
            'message' => 'Cet utilisateur ou email existe déjà'
        ];
    }
    
    // Hasher le mot de passe
    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
    
    // Créer l'utilisateur avec le rôle par défaut "membre"
    $role = 'membre';
    $insert = $mysqli->prepare("INSERT INTO utilisateurs (username, email, mot_de_passe, role) VALUES (?, ?, ?, ?)");
    $insert->bind_param("ssss", $username, $email, $mot_de_passe_hash, $role);
    
    if ($insert->execute()) {
        return [
            'success' => true,
            'id' => $mysqli->insert_id,
            'message' => 'Utilisateur créé avec succès'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Erreur lors de la création : ' . $mysqli->error
        ];
    }
}

/**
 * Change le rôle d'un utilisateur
 * @param int $id_user
 * @param int $id_admin (ID de l'administrateur qui effectue l'action)
 * @param string $nouveau_role
 * @return array ['success' => bool, 'message' => string]
 */
function changeRoleUtilisateur($id_user, $id_admin, $nouveau_role) {
    global $mysqli;
    
    // Valider le rôle
    $roles_valides = ['administrateur', 'moderateur', 'membre'];
    if (!in_array($nouveau_role, $roles_valides)) {
        return [
            'success' => false,
            'message' => 'Rôle invalide'
        ];
    }
    
    // Un utilisateur ne peut pas modifier son propre rôle
    if ($id_user === $id_admin) {
        return [
            'success' => false,
            'message' => 'Vous ne pouvez pas modifier votre propre rôle'
        ];
    }
    
    // Vérifier que l'utilisateur existe
    $check = $mysqli->prepare("SELECT id_user, role FROM utilisateurs WHERE id_user = ?");
    $check->bind_param("i", $id_user);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows === 0) {
        return [
            'success' => false,
            'message' => 'Utilisateur non trouvé'
        ];
    }
    
    $user = $result->fetch_assoc();
    
    // Ne pas permettre de rétrograder un administrateur
    if ($user['role'] === 'administrateur' && $nouveau_role !== 'administrateur') {
        return [
            'success' => false,
            'message' => 'Impossible de rétrograder un administrateur'
        ];
    }
    
    // Mettre à jour le rôle
    $update = $mysqli->prepare("UPDATE utilisateurs SET role = ? WHERE id_user = ?");
    $update->bind_param("si", $nouveau_role, $id_user);
    
    if ($update->execute()) {
        return [
            'success' => true,
            'message' => 'Rôle modifié avec succès'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Erreur lors de la modification : ' . $mysqli->error
        ];
    }
}

/**
 * Supprime un utilisateur et ses données associées
 * @param int $id_user
 * @param int $id_admin (ID de l'administrateur qui effectue l'action)
 * @return array ['success' => bool, 'message' => string]
 */
function deleteUtilisateur($id_user, $id_admin) {
    global $mysqli;
    
    // L'admin ne peut pas se supprimer lui-même
    if ($id_user === $id_admin) {
        return [
            'success' => false,
            'message' => 'Vous ne pouvez pas supprimer votre propre compte'
        ];
    }
    
    // Vérifier que l'utilisateur existe
    $check = $mysqli->prepare("SELECT role FROM utilisateurs WHERE id_user = ?");
    $check->bind_param("i", $id_user);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows === 0) {
        return [
            'success' => false,
            'message' => 'Utilisateur non trouvé'
        ];
    }
    
    $user = $result->fetch_assoc();
    
    // Ne pas permettre de supprimer un administrateur
    if ($user['role'] === 'administrateur') {
        return [
            'success' => false,
            'message' => 'Impossible de supprimer un administrateur'
        ];
    }
    
    // Commencer une transaction
    $mysqli->begin_transaction();
    
    try {
        // Supprimer les avis de l'utilisateur
        $deleteAvis = $mysqli->prepare("DELETE FROM avis WHERE id_user = ?");
        $deleteAvis->bind_param("i", $id_user);
        $deleteAvis->execute();
        
        // Supprimer l'utilisateur
        $deleteUser = $mysqli->prepare("DELETE FROM utilisateurs WHERE id_user = ?");
        $deleteUser->bind_param("i", $id_user);
        $deleteUser->execute();
        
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
?>
