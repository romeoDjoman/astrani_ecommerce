<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php');

$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

if (!$db_connection) {
    $_SESSION['error_message'] = "Erreur: Connexion à la base de données non disponible.";
    header("Location: gestion_a_propos.php");
    exit();
}

// Activer le mode d'erreur PDO (recommandé)
if ($db_connection) {
    $db_connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
}

// Fonctions de validation des données
function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Fonction pour gérer l'upload d'images
function handleImageUpload($fieldName, $uploadDir, $allowedFileTypes, $existingImage = null) {
    $imageFileName = '';
    $uploadFile = '';  // Initialize here
    if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] !== UPLOAD_ERR_NO_FILE) {
        // Un fichier a été uploadé

        // Créer le répertoire de destination s'il n'existe pas
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                $_SESSION['error_message'] = "Erreur : Impossible de créer le répertoire d'upload.";
                return false; // Arrêter l'upload si la création du répertoire échoue
            }
        }

        $uploadFile = $uploadDir . '/' . basename($_FILES[$fieldName]["name"]); // use / for the path separator

        $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));

        // Validation du type de fichier
        if (!in_array($imageFileType, $allowedFileTypes)) {
            $_SESSION['error_message'] = "Type de fichier non autorisé pour " . $fieldName . ".";
            return false;
        }
        // Validation de la taille du fichier (10MB)
        if ($_FILES[$fieldName]["size"] > 10000000) {
            $_SESSION['error_message'] = "Le fichier est trop volumineux pour " . $fieldName . ".";
            return false;
        }

        // Génération d'un nom de fichier unique
        $imageFileName = uniqid(basename($_FILES[$fieldName]["name"]) . "_", true) . "." . $imageFileType;
        $uploadFile = $uploadDir . '/' . $imageFileName; // build the full path with the new file name

         // Vérification si le fichier existe déjà, et si oui, on le renomme
         if (file_exists($uploadFile)) {
            $imageFileName = uniqid(basename($_FILES[$fieldName]["name"]) . "_", true) . "." . $imageFileType;
            $uploadFile = $uploadDir . '/' . $imageFileName; // rebuild the full path with the new file name
         }

        // Déplacement du fichier
        if (!move_uploaded_file($_FILES[$fieldName]["tmp_name"], $uploadFile)) {
            $_SESSION['error_message'] = "Erreur lors de l'upload de l'image pour " . $fieldName . ".";
            return false;
        }

        // Si on arrive ici, l'upload a réussi, on retourne le nom du fichier généré
        return $imageFileName;

    } elseif ($existingImage) {
        // Si aucun nouveau fichier n'est uploadé, mais qu'une image existait, on conserve l'ancienne
        return $existingImage;
    }

    // Si aucun fichier n'est uploadé et qu'il n'y avait pas d'image existante, on retourne null.
    return null;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier quelle action a été soumise
    if (isset($_POST['action']) && $_POST['action'] == 'update_page_title') {
        // Récupération des données du formulaire de titre et sous-titre
        $page_title = validate_input($_POST['page_title']);
        $page_subtitle = $_POST['page_subtitle'];

        // Préparation de la requête SQL (en utilisant une transaction pour la sécurité)
        try {
            $db_connection->beginTransaction(); // Début de la transaction

            // Construction de la requête UPDATE et de ses paramètres
            $update_sql = "UPDATE page_settings SET
                page_title = ?,
                page_subtitle = ?
                WHERE id = 1"; // On suppose qu'il n'y a qu'une seule entrée avec l'ID 1

            $update_params = [
                $page_title,
                $page_subtitle
            ];

            $stmt = $db_connection->prepare($update_sql);
            $stmt->execute($update_params);

            $db_connection->commit(); // Validation de la transaction
            $_SESSION['success_message'] = "Le titre et le sous-titre de la page ont été mis à jour avec succès.";

        } catch (PDOException $e) {
            $db_connection->rollBack(); // Annulation de la transaction en cas d'erreur
            error_log("Erreur SQL dans S_a_propos.php: " . $e->getMessage());
            $_SESSION['error_message'] = "Erreur lors de l'enregistrement des informations. Erreur: " . $e->getMessage();
        }

        header("Location: gestion_a_propos.php"); // Redirection après succès ou échec
        exit();
    } else {
        $a_propos_id = isset($_POST['a_propos_id']) ? intval($_POST['a_propos_id']) : null;

        // Récupération et validation des données
        $section_story_titre = validate_input($_POST['section_story_titre']);
        $section_story_contenu = $_POST['section_story_contenu']; // On suppose le WYSIWYG
        $section_about_titre = validate_input($_POST['section_about_titre']);
        $section_about_contenu = $_POST['section_about_contenu']; // On suppose le WYSIWYG
        $section_histoire_titre = validate_input($_POST['section_histoire_titre']);
        $section_histoire_contenu = $_POST['section_histoire_contenu']; // On suppose le WYSIWYG

        // --- Gestion des tags (Valeurs) ---
        $valeurs_brutes = isset($_POST['valeurs']) ? $_POST['valeurs'] : ''; // Récupérer les tags (provenant du champ texte)
        $valeurs = array_map('trim', explode(',', $valeurs_brutes)); // Séparer les tags par virgule et nettoyer les espaces
        $valeurs = array_filter($valeurs); // Supprimer les éléments vides

        // Gestion des uploads d'images
        $uploadDir = 'img/a_propos/';
        $allowedFileTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        // **IMPORTANT: Appelez handleImageUpload() pour CHAQUE champ d'image**
        // Récupérer les images existantes du formulaire
        $existing_image_about = isset($_POST['section_image_about_hidden']) ? $_POST['section_image_about_hidden'] : null;
        $existing_image_story = isset($_POST['section_image_story_hidden']) ? $_POST['section_image_story_hidden'] : null;
        $existing_image_histoire = isset($_POST['section_image_histoire_hidden']) ? $_POST['section_image_histoire_hidden'] : null;

        $section_image_about = handleImageUpload('section_image_about', $uploadDir, $allowedFileTypes, $existing_image_about);
        $section_image_story = handleImageUpload('section_image_story', $uploadDir, $allowedFileTypes, $existing_image_story);
        $section_image_histoire = handleImageUpload('section_image_histoire', $uploadDir, $allowedFileTypes, $existing_image_histoire);

        // **IMPORTANT: Vérifiez que handleImageUpload() retourne un résultat valide**
        if ($section_image_about === false || $section_image_histoire === false || $section_image_story === false) {
            header("Location: gestion_a_propos.php");
            exit();
        }

        // Préparation de la requête SQL (en utilisant une transaction pour la sécurité)
        try {
            $db_connection->beginTransaction(); // Début de la transaction

            if ($a_propos_id) { // Mise à jour (UPDATE)
                // Construction de la requête UPDATE et de ses paramètres
                $update_sql = "UPDATE a_propos SET
                    section_about_titre = ?, section_about_contenu = ?,
                    section_histoire_titre = ?, section_histoire_contenu = ?,
                    section_image_about = ?, section_image_histoire = ?,
                    section_story_titre = ?, section_story_contenu = ?,
                    section_image_story = ?
                    WHERE id = ?";
                $update_params = [
                    $section_about_titre,
                    $section_about_contenu,
                    $section_histoire_titre,
                    $section_histoire_contenu,
                    $section_image_about,
                    $section_image_histoire,
                    $section_story_titre,
                    $section_story_contenu,
                    $section_image_story,
                    $a_propos_id
                ];

                $stmt = $db_connection->prepare($update_sql);
                $stmt->execute($update_params);
                $_SESSION['success_message'] = "Les informations 'À Propos' ont été mises à jour avec succès.";

            } else { // Insertion (INSERT)
                // Construction de la requête INSERT et de ses paramètres
                $insert_sql = "INSERT INTO a_propos (
                    section_about_titre, section_about_contenu,
                    section_histoire_titre, section_histoire_contenu,
                    section_image_about, section_image_histoire,
                    section_story_titre, section_story_contenu,
                    section_image_story
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $insert_params = [
                    $section_about_titre,
                    $section_about_contenu,
                    $section_histoire_titre,
                    $section_histoire_contenu,
                    $section_image_about, // Le nom de fichier (ou NULL)
                    $section_image_histoire, // Le nom de fichier (ou NULL)
                    $section_story_titre,
                    $section_story_contenu,
                    $section_image_story
                ];

                $stmt = $db_connection->prepare($insert_sql);
                $stmt->execute($insert_params);
                $a_propos_id = $db_connection->lastInsertId(); // Récupérer l'ID après l'insertion
                $_SESSION['success_message'] = "Les informations 'À Propos' ont été ajoutées avec succès.";
            }

            // --- Gestion des tags (Valeurs) ---
            if ($a_propos_id) {
                // Supprimer les anciens tags
                $delete_tags_stmt = $db_connection->prepare("DELETE FROM about_valeurs WHERE a_propos_id = ?");
                $delete_tags_stmt->execute([$a_propos_id]);
                // Insérer les nouveaux tags
                if (!empty($valeurs)) {
                    $insert_tags_sql = "INSERT INTO about_valeurs (a_propos_id, valeur) VALUES (?, ?)";
                    $insert_tags_stmt = $db_connection->prepare($insert_tags_sql);
                    foreach ($valeurs as $valeur) {
                        $insert_tags_stmt->execute([$a_propos_id, $valeur]);
                    }
                }
            }

            $db_connection->commit(); // Validation de la transaction
        } catch (PDOException $e) {
            $db_connection->rollBack(); // Annulation de la transaction en cas d'erreur
            error_log("Erreur SQL dans S_a_propos.php: " . $e->getMessage());
            $_SESSION['error_message'] = "Erreur lors de l'enregistrement des informations. Erreur: " . $e->getMessage();
        }
        header("Location: gestion_a_propos.php"); // Redirection après succès ou échec
        exit();
    }
} else {
    header("Location: gestion_a_propos.php"); // Redirection si la méthode de requête n'est pas POST
    exit();
}
?>