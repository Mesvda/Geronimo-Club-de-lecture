<?php
/**
 * modele/progression_lecture/create.php
 * 
 * Requêtes de CRÉATION et MODIFICATION pour la table progression_lecture
 */

require_once dirname(__FILE__) . '/../../db.php';

/**
 * Crée ou met à jour la progression de lecture
 * @param int $id_user
 * @param int $id_livre
 * @param int $pages_lues
 * @return array ['success' => bool, 'message' => string, 'id' => int]
 */
function updateProgression($id_user, $id_livre, $pages_lues) {
    global $mysqli;
    
    // Validation
    if ($pages_lues < 0) {
        return [
            'success' => false,
            'message' => 'Le nombre de pages ne peut pas être négatif'
        ];
    }
    
    // Vérifier si une progression existe déjà
    $check = $mysqli->prepare("SELECT id_progression FROM progression_lecture WHERE id_user = ? AND id_livre = ?");
    $check->bind_param("ii", $id_user, $id_livre);
    $check->execute();
    $checkResult = $check->get_result();
    
    if ($checkResult->num_rows > 0) {
        // Mise à jour
        $row = $checkResult->fetch_assoc();
        $id_progression = $row['id_progression'];
        
        $update = $mysqli->prepare(
            "UPDATE progression_lecture SET pages_lues = ?, date_derniere_lecture = NOW() 
             WHERE id_progression = ?"
        );
        $update->bind_param("ii", $pages_lues, $id_progression);
        
        if ($update->execute()) {
            return [
                'success' => true,
                'id' => $id_progression,
                'message' => 'Progression mise à jour'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Erreur lors de la mise à jour : ' . $mysqli->error
            ];
        }
    } else {
        // Création
        $insert = $mysqli->prepare(
            "INSERT INTO progression_lecture (id_user, id_livre, pages_lues, date_derniere_lecture) 
             VALUES (?, ?, ?, NOW())"
        );
        $insert->bind_param("iii", $id_user, $id_livre, $pages_lues);
        
        if ($insert->execute()) {
            return [
                'success' => true,
                'id' => $mysqli->insert_id,
                'message' => 'Progression créée'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Erreur lors de la création : ' . $mysqli->error
            ];
        }
    }
}

/**
 * Incrémente la progression de lecture (ex: +5 pages)
 * @param int $id_user
 * @param int $id_livre
 * @param int $pages_increment
 * @return array ['success' => bool, 'message' => string, 'pages_lues' => int]
 */
function incrementProgression($id_user, $id_livre, $pages_increment) {
    global $mysqli;
    
    if ($pages_increment <= 0) {
        return [
            'success' => false,
            'message' => 'L\'incrément doit être positif'
        ];
    }
    
    // Récupérer la progression actuelle
    $current = $mysqli->prepare(
        "SELECT pages_lues FROM progression_lecture WHERE id_user = ? AND id_livre = ?"
    );
    $current->bind_param("ii", $id_user, $id_livre);
    $current->execute();
    $result = $current->get_result();
    
    $new_pages = $pages_increment;
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $new_pages = $row['pages_lues'] + $pages_increment;
    }
    
    // Mettre à jour avec la nouvelle valeur
    return updateProgression($id_user, $id_livre, $new_pages);
}

/**
 * Supprime la progression de lecture pour un livre
 * @param int $id_user
 * @param int $id_livre
 * @return array ['success' => bool, 'message' => string]
 */
function deleteProgression($id_user, $id_livre) {
    global $mysqli;
    
    $delete = $mysqli->prepare(
        "DELETE FROM progression_lecture WHERE id_user = ? AND id_livre = ?"
    );
    $delete->bind_param("ii", $id_user, $id_livre);
    
    if ($delete->execute()) {
        return [
            'success' => true,
            'message' => 'Progression supprimée'
        ];
    } else {
        return [
            'success' => false,
            'message' => 'Erreur lors de la suppression : ' . $mysqli->error
        ];
    }
}

/**
 * Marque un livre comme terminé
 * @param int $id_user
 * @param int $id_livre
 * @return array ['success' => bool, 'message' => string]
 */
function marquerTermine($id_user, $id_livre) {
    global $mysqli;
    
    // Récupérer le nombre total de pages du livre
    $book = $mysqli->prepare("SELECT nb_pages FROM livre WHERE id_livre = ?");
    $book->bind_param("i", $id_livre);
    $book->execute();
    $result = $book->get_result();
    
    if ($result->num_rows === 0) {
        return [
            'success' => false,
            'message' => 'Livre non trouvé'
        ];
    }
    
    $row = $result->fetch_assoc();
    $nb_pages = $row['nb_pages'];
    
    // Mettre à jour la progression
    return updateProgression($id_user, $id_livre, $nb_pages);
}

?>
