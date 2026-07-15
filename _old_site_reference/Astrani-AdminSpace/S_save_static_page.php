<?php
session_start();
require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérification Admin

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $page_id = isset($_POST['page_id']) ? intval($_POST['page_id']) : 0;
    $page_key = trim(htmlspecialchars($_POST['page_key']));
    $title = trim(htmlspecialchars($_POST['title']));
    $content = $_POST['content']; //  Pas de htmlspecialchars ici car on veut garder le HTML
    $is_active = isset($_POST['is_active']) ? intval($_POST['is_active']) : 0;
    $sort_order = isset($_POST['sort_order']) ? intval($_POST['sort_order']) : 0;

    // Validation (ajouter plus de validations)
    $errors = [];
    if (empty($page_key)) {
        $errors[] = "La clé de la page est obligatoire.";
    }
    if (empty($title)) {
        $errors[] = "Le titre de la page est obligatoire.";
    }
    if (empty($content)) {
        $errors[] = "Le contenu de la page est obligatoire.";
    }
    if (!preg_match('/^[a-z0-9-]+$/', $page_key)) {
        $errors[] = "La clé de page doit contenir uniquement des lettres minuscules, des chiffres et des tirets.";
    }

    if (empty($errors)) {
        try {
            $db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
            if ($db_connection) {
                if ($page_id > 0) {
                    // Modification de la page
                    $sql = "UPDATE static_pages SET page_key = :page_key, title = :title, content = :content, is_active = :is_active, sort_order = :sort_order, updated_at = NOW() WHERE id = :page_id";
                    $stmt = $db_connection->prepare($sql);
                    $stmt->bindParam(':page_key', $page_key, PDO::PARAM_STR);
                    $stmt->bindParam(':title', $title, PDO::PARAM_STR);
                    $stmt->bindParam(':content', $content, PDO::PARAM_STR);
                    $stmt->bindParam(':is_active', $is_active, PDO::PARAM_INT);
                    $stmt->bindParam(':sort_order', $sort_order, PDO::PARAM_INT);
                    $stmt->bindParam(':page_id', $page_id, PDO::PARAM_INT);
                    $stmt->execute();

                    if ($stmt->rowCount() > 0) {
                        $_SESSION['success_message'] = "Page mise à jour avec succès.";
                    } else {
                        $_SESSION['warning_message'] = "Aucune modification effectuée."; // Si aucune ligne n'a été affectée
                    }

                } else {
                    // Insertion d'une nouvelle page
                    $sql = "INSERT INTO static_pages (page_key, title, content, is_active, sort_order) VALUES (:page_key, :title, :content, :is_active, :sort_order)";
                    $stmt = $db_connection->prepare($sql);
                    $stmt->bindParam(':page_key', $page_key, PDO::PARAM_STR);
                    $stmt->bindParam(':title', $title, PDO::PARAM_STR);
                    $stmt->bindParam(':content', $content, PDO::PARAM_STR);
                    $stmt->bindParam(':is_active', $is_active, PDO::PARAM_INT);
                    $stmt->bindParam(':sort_order', $sort_order, PDO::PARAM_INT);
                    $stmt->execute();

                    $_SESSION['success_message'] = "Page ajoutée avec succès.";
                }
                header("Location: gestion_pages_statiques.php");
                exit();
            } else {
                $_SESSION['error_message'] = "Erreur de connexion à la base de données.";
            }
        } catch (PDOException $e) {
            error_log("Erreur BDD S_save_static_page: " . $e->getMessage());
            $_SESSION['error_message'] = "Erreur lors de l'enregistrement de la page: " . $e->getMessage();
        }
    } else {
        $_SESSION['error_message'] = implode("<br>", $errors);
    }
} else {
    $_SESSION['error_message'] = "Requête invalide.";
}

header("Location: gestion_pages_statiques.php");
exit();
?>