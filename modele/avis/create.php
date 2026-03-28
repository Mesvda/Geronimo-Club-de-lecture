<?php
/**
 * modele/avis/create.php
 * 
 * Requêtes de CRÉATION et MODIFICATION pour la table avis
 */

require_once dirname(__FILE__) . '/../../db.php';
require_once dirname(__FILE__) . '/../livres/get.php';
require_once dirname(__FILE__) . '/../utilisateurs/get.php';

/**
 * Ajoute un nouvel avis
 * @param int $id_livre
 * @param int $id_user
 * @param int $note (1-5)
 * @param string $commentaire
 * @return array ['success' => bool, 'id' => int|null, 'message' => string]
 */
function addAvis($id_livre, $id_user, $note, $commentaire) {
    global $mysqli;
    
    // Validation de la note
    if (!is_numeric($note) || $note < 1 || $note > 5) {
        return [
            'success' => false,
            'message' => 'La note doit être entre 1 et 5'
        ];
    }
    
    // Vérifier que le livre existe
    if (!getLivreById($id_livre)) {
        return [
            'success' => false,
            'message' => 'Ce livre n\'existe pas'
        ];
    }
    
    // Vérifier que l'utilisateur existe
    if (!getUtilisateurById($id_user)) {
        return [
            'success' => false,
            'message' => 'Utilisateur non trouvé'
        ];
    }
    
    // Insérer l'avis (statut "publie" par défaut)
    $status = 'publie';
    $insert = $mysqli->prepare("INSERT INTO avis (id_livre, id_user, note, commentaire, status) VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param("iiiis", $id_livre, $id_user, $note, $commentaire, $status);
    
    if ($insert->execute()) {
        return [
            'success' => true,
            'id' => $mysqli->insert_id,
            'message' => 'Avis ajouté avec succès'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Erreur lors de l\'ajout de l\'avis : ' . $mysqli->error
        ];
    }
}

/**
 * Met à jour un avis existant
 * @param int $id
 * @param int $id_user (pour vérification de propriété)
 * @param int $note
 * @param string $commentaire
 * @return array ['success' => bool, 'message' => string]
 */
function updateAvis($id, $id_user, $note, $commentaire) {
    global $mysqli;
    
    // Validation
    if (!is_numeric($note) || $note < 1 || $note > 5) {
        return [
            'success' => false,
            'message' => 'La note doit être entre 1 et 5'
        ];
    }
    
    // Vérifier que l'avis existe et appartient à l'utilisateur
    $check = $mysqli->prepare("SELECT id_user FROM avis WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows === 0) {
        return [
            'success' => false,
            'message' => 'Cet avis n\'existe pas'
        ];
    }
    
    $avis = $result->fetch_assoc();
    
    if ($avis['id_user'] !== $id_user) {
        return [
            'success' => false,
            'message' => 'Vous ne pouvez modifier que vos propres avis'
        ];
    }
    
    // Mettre à jour
    $update = $mysqli->prepare("UPDATE avis SET note = ?, commentaire = ? WHERE id = ?");
    $update->bind_param("isi", $note, $commentaire, $id);
    
    if ($update->execute()) {
        return [
            'success' => true,
            'message' => 'Avis modifié avec succès'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Erreur lors de la modification : ' . $mysqli->error
        ];
    }
}

/**
 * Supprime un avis
 * @param int $id
 * @param int $id_user (pour vérification de propriété)
 * @return array ['success' => bool, 'message' => string]
 */
function deleteAvis($id, $id_user) {
    global $mysqli;
    
    // Vérifier que l'avis existe et appartient à l'utilisateur
    $check = $mysqli->prepare("SELECT id_user FROM avis WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result();
    
    if ($result->num_rows === 0) {
        return [
            'success' => false,
            'message' => 'Cet avis n\'existe pas'
        ];
    }
    
    $avis = $result->fetch_assoc();
    
    if ($avis['id_user'] !== $id_user) {
        return [
            'success' => false,
            'message' => 'Vous ne pouvez supprimer que vos propres avis'
        ];
    }
    
    // Supprimer
    $delete = $mysqli->prepare("DELETE FROM avis WHERE id = ?");
    $delete->bind_param("i", $id);
    
    if ($delete->execute()) {
        return [
            'success' => true,
            'message' => 'Avis supprimé avec succès'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Erreur lors de la suppression : ' . $mysqli->error
        ];
    }
}
?>
