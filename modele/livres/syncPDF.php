<?php
/**
 * modele/livres/syncPDF.php
 * 
 * Script pour synchroniser les fichiers PDF de Livres/ avec la base de données
 * Mettre à jour les colonnes chemin_pdf pour les livres existants
 */

require_once dirname(__FILE__) . '/../../db.php';

/**
 * Scanne le dossier Livres/ et met à jour les chemins PDF en BD
 * @return array ['success' => bool, 'message' => string, 'updated' => int]
 */
function syncPDFsWithDatabase() {
    global $mysqli;
    
    $booksFolder = dirname(__FILE__) . '/../../Livres/';
    
    // Vérifier que le dossier existe
    if (!is_dir($booksFolder)) {
        return [
            'success' => false,
            'message' => 'Le dossier Livres/ n\'existe pas'
        ];
    }
    
    // Récupérer tous les PDFs
    $pdfFiles = glob($booksFolder . '*.pdf');
    
    if (empty($pdfFiles)) {
        return [
            'success' => false,
            'message' => 'Aucun fichier PDF trouvé'
        ];
    }
    
    $updated = 0;
    $errors = [];
    
    // Pour chaque PDF, essayer de le lier à un livre
    foreach ($pdfFiles as $file) {
        $filename = basename($file);
        $filepath = 'Livres/' . $filename;
        
        // Essayer de matcher le fichier avec un livre en BD
        // Format attendu: "Auteur-Prenom-Titre" ou "Titre-Auteur"
        $matched = matchPdfToBook($filename);
        
        if ($matched) {
            // Mettre à jour le livre avec le chemin du PDF
            $update = $mysqli->prepare("UPDATE livre SET chemin_pdf = ? WHERE id_livre = ?");
            $update->bind_param("si", $filepath, $matched['id_livre']);
            
            if ($update->execute()) {
                $updated++;
            } else {
                $errors[] = "Erreur lors de la mise à jour pour " . $filename;
            }
            $update->close();
        }
    }
    
    $message = "Synchronisation terminée. $updated livre(s) mis à jour.";
    if (!empty($errors)) {
        $message .= " Erreurs: " . implode(", ", $errors);
    }
    
    return [
        'success' => true,
        'message' => $message,
        'updated' => $updated
    ];
}

/**
 * Essaye de matcher un nom de fichier PDF avec un livre en BD
 * @param string $filename Nom du fichier PDF
 * @return array|null ['id_livre' => int] si match, null sinon
 */
function matchPdfToBook($filename) {
    global $mysqli;
    
    // Nettoyer le nom du fichier
    $cleanName = preg_replace('/\.pdf$/i', '', $filename);
    $cleanName = str_replace('-', ' ', $cleanName);
    
    // Essayer de matcher par titre ou auteur
    $query = "SELECT id_livre FROM livre 
              WHERE LOWER(titre) LIKE LOWER(?) 
              OR LOWER(auteur) LIKE LOWER(?)
              LIMIT 1";
    
    $stmt = $mysqli->prepare($query);
    $searchTerm = '%' . substr($cleanName, 0, 20) . '%';
    $stmt->bind_param("ss", $searchTerm, $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row;
    }
    
    $stmt->close();
    return null;
}

// Si appelé directement, synchroniser les PDFs
if (php_sapi_name() === 'cli' || (isset($_GET['sync']) && $_GET['sync'] === '1' && php_sapi_name() !== 'cli')) {
    $result = syncPDFsWithDatabase();
    echo json_encode($result);
    exit();
}
?>
