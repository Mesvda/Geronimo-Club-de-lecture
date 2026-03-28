<?php
/**
 * modele/livres/import.php
 * 
 * Importe les livres depuis le dossier Livres/
 */

require_once dirname(__FILE__) . '/../../db.php';
require_once dirname(__FILE__) . '/create.php';

/**
 * Importe tous les livres du dossier Livres/
 * @return array ['added' => [], 'skipped' => [], 'errors' => []]
 */
function importLivresFromFolder() {
    $booksFolder = dirname(__FILE__) . '/../../Livres/';
    $results = [
        'added' => [],
        'skipped' => [],
        'errors' => []
    ];
    
    // Vérifier si le dossier existe
    if (!is_dir($booksFolder)) {
        $results['errors'][] = "Le dossier Livres n'existe pas";
        return $results;
    }
    
    // Lister les fichiers PDF du dossier
    $files = glob($booksFolder . '*.pdf');
    
    foreach ($files as $file) {
        $filename = basename($file, '.pdf');
        
        // Parser le nom du fichier
        $parts = explode('-', $filename);
        
        if (count($parts) < 2) {
            $results['skipped'][] = "Format de nom invalide : $filename";
            continue;
        }
        
        $titre = '';
        $auteur = '';
        
        if (count($parts) >= 3) {
            // Format Auteur-Prenom-Titre
            if (ctype_upper(substr($parts[0], 0, 1)) && ctype_upper(substr($parts[1], 0, 1))) {
                $auteur = trim($parts[0]);
                $titre = implode(' ', array_slice($parts, 2));
            } else {
                // Format Titre-Auteur-Prenom
                $auteur = trim($parts[count($parts) - 2]);
                $titre = implode(' ', array_slice($parts, 0, count($parts) - 2));
            }
        } else {
            // Seulement 2 parties - Titre-Auteur
            $auteur = trim($parts[1]);
            $titre = trim($parts[0]);
        }
        
        // Ajouter le livre
        $result = addLivre($titre, $auteur, 0);
        
        if ($result['success']) {
            $results['added'][] = [
                'titre' => $titre,
                'auteur' => $auteur,
                'id' => $result['id']
            ];
        } else {
            $results['skipped'][] = $result['message'];
        }
    }
    
    return $results;
}
?>
