<?php
/**
 * Script pour importer les livres depuis le dossier Livres/
 * Analyse les noms de fichiers pour extraire titre et auteur
 * Format attendu : Auteur-Prenom-Titre-du-livre.pdf
 */

require_once dirname(__FILE__) . '/../db.php';

function importLivresFromFolder() {
    global $mysqli;
    
    $booksFolder = dirname(__FILE__) . '/../Livres/';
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
        $prenom = '';

        $knownBooks = [
            'Ellison-Harlan-Je-nai-pas-de-bouche-et-il-faut-que-je-crie' => [
                'titre' => 'Je n\'ai pas de bouche et il faut que je crie',
                'auteur' => 'Harlan Ellison'
            ],
            'Le-Petit-Prince-Antoine-de-Saint-Exupery' => [
                'titre' => 'Le Petit Prince',
                'auteur' => 'Antoine de Saint-Exupery'
            ],
            'Les_Legendaires' => [
                'titre' => 'Les Legendaires',
                'auteur' => 'Auteur inconnu'
            ],
            'Picsou_magazine_529' => [
                'titre' => 'Picsou Magazine 529',
                'auteur' => 'Auteur inconnu'
            ]
        ];

        if (isset($knownBooks[$filename])) {
            $titre = $knownBooks[$filename]['titre'];
            $auteur = $knownBooks[$filename]['auteur'];
        } else {
        
        // Parser le nom du fichier : Auteur-Prenom-Titre ou Titre-Auteur-Prenom
        // Exemple : Ellison-Harlan-Je-nai-pas-de-bouche-et-il-faut-que-je-crie
        // Exemple : Le-Petit-Prince-Antoine-de-Saint-Exupery
        $parts = explode('-', $filename);
        
        if (count($parts) < 2) {
            $results['skipped'][] = "Format de nom invalide : $filename";
            continue;
        }
        
        // Essayer de détecter le format
        // Si première partie a un tiret-majuscule dans le texte, c'est peut-être Titre-Auteur
        $titre = '';
        $auteur = '';
        $prenom = '';
        
        if (count($parts) >= 3) {
            // Format Auteur-Prenom-Titre
            // Vérifier si les deux premiers sont des noms (commencent par majuscule)
            if (ctype_upper(substr($parts[0], 0, 1)) && ctype_upper(substr($parts[1], 0, 1))) {
                $auteur = trim($parts[0]);
                $prenom = trim($parts[1]);
                $titre = implode(' ', array_slice($parts, 2));
            } else {
                // Format Titre-Auteur-Prenom
                $auteur = trim($parts[count($parts) - 2]);
                $prenom = trim($parts[count($parts) - 1]);
                $titre = implode(' ', array_slice($parts, 0, count($parts) - 2));
            }
        } else {
            // Seulement 2 parties - supposer Titre-Auteur
            $auteur = trim($parts[1]);
            $titre = trim($parts[0]);
        }
        }
        
        // Vérifier si le livre existe déjà (par titre et auteur)
        $check = $mysqli->prepare("SELECT id_livre FROM livre WHERE titre = ? AND auteur = ?");
        $check->bind_param("ss", $titre, $auteur);
        $check->execute();
        $checkResult = $check->get_result();
        
        if ($checkResult->num_rows > 0) {
            $results['skipped'][] = "$titre par $auteur (déjà en DB)";
            continue;
        }
        
        // Insérer le livre dans la DB (sans nombre de pages, à 0 par défaut)
        $pdfPath = 'Livres/' . basename($file);
        $insert = $mysqli->prepare("INSERT INTO livre (titre, auteur, nb_pages, chemin_pdf) VALUES (?, ?, 0, ?)");
        $insert->bind_param("sss", $titre, $auteur, $pdfPath);
        
        if ($insert->execute()) {
            $results['added'][] = [
                'titre' => $titre,
                'auteur' => $auteur,
                'prenom' => $prenom,
                'id' => $mysqli->insert_id
            ];
        } else {
            $results['errors'][] = "Erreur lors de l'insertion de $titre : " . $mysqli->error;
        }
    }
    
    return $results;
}

/**
 * Récupère tous les livres de la DB
 */
function getAllLivresFromDB() {
    global $mysqli;
    
    $query = "SELECT id_livre, titre, auteur, nb_pages 
              FROM livre 
              ORDER BY titre ASC";
    
    $result = $mysqli->query($query);
    
    if (!$result) {
        return [];
    }
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    
    return $livres;
}

/**
 * Récupère un livre spécifique avec ses informations
 */
function getLivreFromDB($id_livre) {
    global $mysqli;
    
    $query = "SELECT id_livre, titre, auteur, nb_pages 
              FROM livre 
              WHERE id_livre = ?";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $id_livre);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        return $result->fetch_assoc();
    }
    
    return null;
}

/**
 * Récupère les X derniers livres ajoutés
 */
function getDernierLivres($limit = 6) {
    global $mysqli;
    
    $query = "SELECT id_livre, titre, auteur, nb_pages 
              FROM livre 
              ORDER BY id_livre DESC 
              LIMIT ?";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $livres = [];
    while ($row = $result->fetch_assoc()) {
        $livres[] = $row;
    }
    
    return array_reverse($livres); // Pour avoir les plus récents en dernier
}

// Si le script est appelé directement, importer les livres
if (basename($_SERVER['PHP_SELF']) === 'importLivres.php') {
    $results = importLivresFromFolder();
    echo "=== Résultats de l'importation ===\n";
    echo "Ajoutés : " . count($results['added']) . "\n";
    foreach ($results['added'] as $livre) {
        echo "  ✓ {$livre['titre']} par {$livre['auteur']}\n";
    }
    echo "\nSautés : " . count($results['skipped']) . "\n";
    foreach ($results['skipped'] as $skipped) {
        echo "  - $skipped\n";
    }
    if (count($results['errors']) > 0) {
        echo "\nErreurs : " . count($results['errors']) . "\n";
        foreach ($results['errors'] as $error) {
            echo "  ! $error\n";
        }
    }
}
?>
