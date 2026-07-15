<?php
session_start();
require_once('../connect_data.php'); // Assurez-vous que le chemin est correct
require_once('S_include_acces.php'); // Assurez-vous que le chemin est correct

// Connexion à la base de données
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

if (!$db_connection) {
    $_SESSION['error_message'] = "Erreur: Connexion à la base de données non disponible.";
    header("Location: gestion_partenaires.php");
    exit();
}

// Fonctions pour valider les données (à adapter selon vos besoins)
function validate_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Gestion de l'ajout/modification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $partenaire_id = isset($_POST['partenaire_id']) ? intval($_POST['partenaire_id']) : null;
    $nom = validate_input($_POST['nom']);
    $lien = validate_input($_POST['lien']);

    // Validation du lien (simple vérification)
    if (!filter_var($lien, FILTER_VALIDATE_URL)) {
        $_SESSION['error_message'] = "Le format du lien est invalide.";
        header("Location: gestion_partenaires.php");
        exit();
    }

    // Gestion de l'upload du logo
    $uploadDir = 'img/partenaires/'; // Chemin relatif
    $uploadFile = $uploadDir . basename($_FILES["logo"]["name"]);
    $imageFileType = strtolower(pathinfo($uploadFile, PATHINFO_EXTENSION));
    $logoFileName = '';

    if (!empty($_FILES["logo"]["name"])) {
        // Validation du type de fichier (sécurité)
        $allowedFileTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($imageFileType, $allowedFileTypes)) {
            $_SESSION['error_message'] = "Seuls les fichiers JPG, JPEG, PNG, GIF et WEBP sont autorisés.";
            header("Location: gestion_partenaires.php");
            exit();
        }
        //  Validation de la taille du fichier (optionnel)
        if ($_FILES["logo"]["size"] > 5000000) { // 5MB
            $_SESSION['error_message'] = "Le fichier est trop volumineux.";
            header("Location: gestion_partenaires.php");
            exit();
        }

        // Génération d'un nom de fichier unique (pour éviter les conflits)
        $logoFileName = uniqid("partenaire_", true) . "." . $imageFileType;
        $uploadFile = $uploadDir . $logoFileName;

        if (!move_uploaded_file($_FILES["logo"]["tmp_name"], $uploadFile)) {
            $_SESSION['error_message'] = "Erreur lors de l'upload de l'image.";
            header("Location: gestion_partenaires.php");
            exit();
        }
    }


    try {
        if ($partenaire_id) { // Modification
            $update_values = [];
            $update_sql = "UPDATE partenaires SET nom = ?, lien = ?";
            $update_values[] = $nom;
            $update_values[] = $lien;

            if (!empty($logoFileName)) {
                // Supprimer l'ancien logo si un nouveau est uploadé
                $stmt_select_old_logo = $db_connection->prepare("SELECT logo FROM partenaires WHERE id = ?");
                $stmt_select_old_logo->execute([$partenaire_id]);
                $old_logo_row = $stmt_select_old_logo->fetch(PDO::FETCH_ASSOC);
                $old_logo = $old_logo_row ? $old_logo_row['logo'] : '';

                if ($old_logo && file_exists($uploadDir . $old_logo)) {
                    unlink($uploadDir . $old_logo);
                }
                $update_sql .= ", logo = ?";
                $update_values[] = $logoFileName;

            }

            $update_sql .= " WHERE id = ?";
            $update_values[] = $partenaire_id;
            $stmt = $db_connection->prepare($update_sql);
            $stmt->execute($update_values);

            $_SESSION['success_message'] = "Le partenaire a été modifié avec succès.";

        } else { // Ajout
            // Vérifier si un logo a été uploadé, sinon, utiliser une valeur par défaut ou gérer l'erreur
            if (empty($logoFileName)) {
                $_SESSION['error_message'] = "Veuillez sélectionner un logo.";
                header("Location: gestion_partenaires.php");
                exit();
            }
            $stmt = $db_connection->prepare("INSERT INTO partenaires (nom, logo, lien) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $logoFileName, $lien]);
            $_SESSION['success_message'] = "Le partenaire a été ajouté avec succès.";
        }
    } catch (PDOException $e) {
        error_log("Erreur SQL dans S_ajout_partenaire.php: " . $e->getMessage());
        $_SESSION['error_message'] = "Erreur lors de l'enregistrement du partenaire.";
    }
    header("Location: gestion_partenaires.php");
    exit();
} else {
    // Redirection si on accède directement au script sans POST
    header("Location: gestion_partenaires.php");
    exit();
}
?>