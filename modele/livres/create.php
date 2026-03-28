<?php
/**
 * modele/livres/create.php
 * 
 * Requêtes de CRÉATION et MODIFICATION pour la table livre
 */

require_once dirname(__FILE__) . '/../../db.php';

/**
 * Ajoute un livre à la base de données
 * @param string $titre
 * @param string $auteur
 * @param int $nb_pages
 * @param string $chemin_pdf (optionnel)
 * @return array ['success' => bool, 'id' => int, 'message' => string]
 */
function addLivre($titre, $auteur, $nb_pages = 0, $chemin_pdf = null, $cover = null) {
    global $mysqli;
    
    // Validation
    if (empty($titre) || empty($auteur)) {
        return [
            'success' => false,
            'message' => 'Le titre et l\'auteur sont requis'
        ];
    }
    
    // Vérifier si le livre existe déjà
    $check = $mysqli->prepare("SELECT id_livre FROM livre WHERE titre = ? AND auteur = ?");
    $check->bind_param("ss", $titre, $auteur);
    $check->execute();
    $checkResult = $check->get_result();
    
    if ($checkResult->num_rows > 0) {
        return [
            'success' => false,
            'message' => 'Ce livre existe déjà dans la base de données'
        ];
    }
    
    // Insérer le livre
    $insert = $mysqli->prepare("INSERT INTO livre (titre, auteur, nb_pages, chemin_pdf, cover) VALUES (?, ?, ?, ?, ?)");
    $insert->bind_param("ssisss", $titre, $auteur, $nb_pages, $chemin_pdf, $cover);
    
    if ($insert->execute()) {
        return [
            'success' => true,
            'id' => $mysqli->insert_id,
            'message' => 'Livre ajouté avec succès'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Erreur lors de l\'ajout du livre : ' . $mysqli->error
        ];
    }
}

/**
 * Met à jour les informations d'un livre
 * @param int $id_livre
 * @param string $titre
 * @param string $auteur
 * @param int $nb_pages
 * @param string $chemin_pdf (optionnel)
 * @return array ['success' => bool, 'message' => string]
 */
function updateLivre($id_livre, $titre, $auteur, $nb_pages, $chemin_pdf = null ,$cover = null) {
    global $mysqli;
    
    // Validation
    if (empty($titre) || empty($auteur)) {
        return [
            'success' => false,
            'message' => 'Le titre et l\'auteur sont requis'
        ];
    }
    
    // Vérifier que le livre existe
    $check = $mysqli->prepare("SELECT id_livre FROM livre WHERE id_livre = ?");
    $check->bind_param("i", $id_livre);
    $check->execute();
    
    if ($check->get_result()->num_rows === 0) {
        return [
            'success' => false,
            'message' => 'Ce livre n\'existe pas'
        ];
    }
    
    // Mettre à jour
    $update = $mysqli->prepare("UPDATE livre SET titre = ?, auteur = ?, nb_pages = ?, chemin_pdf = ?, cover = ? WHERE id_livre = ?");
    $update->bind_param("ssiis", $titre, $auteur, $nb_pages, $chemin_pdf, $cover, $id_livre);
    
    if ($update->execute()) {
        return [
            'success' => true,
            'message' => 'Livre modifié avec succès'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Erreur lors de la modification : ' . $mysqli->error
        ];
    }
}

/**
 * Supprime un livre et ses avis associés
 * @param int $id_livre
 * @return array ['success' => bool, 'message' => string]
 */
function deleteLivre($id_livre) {
    global $mysqli;
    
    // Vérifier que le livre existe
    $check = $mysqli->prepare("SELECT id_livre FROM livre WHERE id_livre = ?");
    $check->bind_param("i", $id_livre);
    $check->execute();
    
    if ($check->get_result()->num_rows === 0) {
        return [
            'success' => false,
            'message' => 'Ce livre n\'existe pas'
        ];
    }
    
    // Commencer une transaction
    $mysqli->begin_transaction();
    
    try {
        // Supprimer les avis associés
        $deleteAvis = $mysqli->prepare("DELETE FROM avis WHERE id_livre = ?");
        $deleteAvis->bind_param("i", $id_livre);
        $deleteAvis->execute();
        
        // Supprimer le livre
        $deleteLivre = $mysqli->prepare("DELETE FROM livre WHERE id_livre = ?");
        $deleteLivre->bind_param("i", $id_livre);
        $deleteLivre->execute();
        
        $mysqli->commit();
        
        return [
            'success' => true,
            'message' => 'Livre supprimé avec succès'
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
