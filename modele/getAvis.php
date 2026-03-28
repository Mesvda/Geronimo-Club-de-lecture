<?php
// Fichier pour toutes les requêtes liées aux avis
require_once dirname(__FILE__) . '/../db.php';

/**
 * Récupère tous les avis d'un livre
 */
function getAvisByLivre($id_livre) {
    global $mysqli;
    
    $query = "SELECT a.*, u.username 
              FROM avis a 
              JOIN utilisateurs u ON a.id_user = u.id_user 
              WHERE a.id_livre = ? AND a.status = 'publie'
              ORDER BY a.id DESC";
    
    $stmt = $mysqli->prepare($query);
    
    if (!$stmt) {
        die("Erreur préparation : " . $mysqli->error);
    }
    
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
 * Ajoute un nouvel avis
 */
function addAvis($id_livre, $id_user, $note, $commentaire) {
    global $mysqli;
    
    // Valider les données
    if (!$id_livre || !$id_user || !$note || $note < 1 || $note > 5) {
        return [
            'success' => false,
            'message' => 'Données invalides'
        ];
    }
    
    // Vérifier que le livre existe
    $query_check = "SELECT id_livre FROM livre WHERE id_livre = ?";
    $stmt = $mysqli->prepare($query_check);
    $stmt->bind_param("i", $id_livre);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        return [
            'success' => false,
            'message' => 'Le livre n\'existe pas'
        ];
    }
    $stmt->close();
    
    // Vérifier que l'utilisateur existe
    $query_check = "SELECT id_user FROM utilisateurs WHERE id_user = ?";
    $stmt = $mysqli->prepare($query_check);
    $stmt->bind_param("i", $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        return [
            'success' => false,
            'message' => 'L\'utilisateur n\'existe pas'
        ];
    }
    $stmt->close();
    
    // Insérer l'avis
    $query = "INSERT INTO avis (commentaire, note, id_user, id_livre, status) 
              VALUES (?, ?, ?, ?, 'publie')";
    
    $stmt = $mysqli->prepare($query);
    
    if (!$stmt) {
        return [
            'success' => false,
            'message' => 'Erreur préparation : ' . $mysqli->error
        ];
    }
    
    $stmt->bind_param("siii", $commentaire, $note, $id_user, $id_livre);
    
    if ($stmt->execute()) {
        $stmt->close();
        return [
            'success' => true,
            'message' => 'Votre avis a été publié avec succès !'
        ];
    } else {
        $error = $mysqli->error;
        $stmt->close();
        return [
            'success' => false,
            'message' => 'Erreur lors de la publication : ' . $error
        ];
    }
}

/**
 * Récupère un avis spécifique
 */
function getAvisById($id) {
    global $mysqli;
    
    $query = "SELECT a.*, u.username 
              FROM avis a 
              JOIN utilisateurs u ON a.id_user = u.id_user 
              WHERE a.id = ?";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $avis = $result->fetch_assoc();
    $stmt->close();
    
    return $avis;
}

/**
 * Supprime un avis
 */
function deleteAvis($id, $id_user) {
    global $mysqli;
    
    // Vérifier que l'avis appartient à l'utilisateur
    $query = "SELECT id FROM avis WHERE id = ? AND id_user = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ii", $id, $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        return [
            'success' => false,
            'message' => 'Cet avis ne vous appartient pas'
        ];
    }
    $stmt->close();
    
    // Supprimer l'avis
    $query = "DELETE FROM avis WHERE id = ? AND id_user = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ii", $id, $id_user);
    
    if ($stmt->execute()) {
        $stmt->close();
        return [
            'success' => true,
            'message' => 'Avis supprimé avec succès'
        ];
    } else {
        $stmt->close();
        return [
            'success' => false,
            'message' => 'Erreur lors de la suppression'
        ];
    }
}

/**
 * Mets à jour un avis
 */
function updateAvis($id, $id_user, $note, $commentaire) {
    global $mysqli;
    
    // Valider les données
    if (!$note || $note < 1 || $note > 5) {
        return [
            'success' => false,
            'message' => 'Note invalide (doit être entre 1 et 5)'
        ];
    }
    
    // Vérifier que l'avis appartient à l'utilisateur
    $query = "SELECT id FROM avis WHERE id = ? AND id_user = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("ii", $id, $id_user);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        $stmt->close();
        return [
            'success' => false,
            'message' => 'Cet avis ne vous appartient pas'
        ];
    }
    $stmt->close();
    
    // Mettre à jour l'avis
    $query = "UPDATE avis SET note = ?, commentaire = ? WHERE id = ? AND id_user = ?";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("isii", $note, $commentaire, $id, $id_user);
    
    if ($stmt->execute()) {
        $stmt->close();
        return [
            'success' => true,
            'message' => 'Avis mis à jour avec succès'
        ];
    } else {
        $stmt->close();
        return [
            'success' => false,
            'message' => 'Erreur lors de la mise à jour'
        ];
    }
}
?>
