<?php
session_start();
header('Content-Type: application/json'); // Indique que la réponse est au format JSON

require_once('connect_data.php'); //  Assurez-vous que le chemin est correct

$response = ['success' => false, 'message' => 'Erreur inconnue.']; // Structure de base de la réponse

// 1.  Vérification de la connexion et de l'authentification (si applicable - mais ici on se base sur la session, sans login obligatoire)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) {
    $response['message'] = "Erreur de connexion à la base de données.";
    echo json_encode($response);
    exit;
}

// 2. Récupération et Validation de l'ID de l'article
$article_id = filter_input(INPUT_POST, 'article_id', FILTER_VALIDATE_INT);
if (!$article_id || $article_id <= 0) {
    $response['message'] = "ID d'article invalide.";
    echo json_encode($response);
    exit;
}

// 3.  Récupérer l'ID de session (cookie)
$session_id = session_id();

// 4.  Logique d'Ajout / Suppression  (dans une transaction pour la cohérence)
try {
    $db_connection->beginTransaction(); // Début de la transaction

    // 5. Vérifier si l'article est déjà dans les favoris de cet utilisateur (via session_id)
    $sql_check = "SELECT id FROM favorites WHERE session_id = :session_id AND article_id = :article_id";
    $stmt_check = $db_connection->prepare($sql_check);
    $stmt_check->bindParam(':session_id', $session_id, PDO::PARAM_STR);
    $stmt_check->bindParam(':article_id', $article_id, PDO::PARAM_INT);
    $stmt_check->execute();
    $favorite = $stmt_check->fetch(PDO::FETCH_ASSOC); // Récupère la ligne si elle existe, sinon false

    if ($favorite) {
        // L'article est déjà en favori : on le supprime
        $sql_delete = "DELETE FROM favorites WHERE id = :favorite_id"; // Utiliser l'ID du favori est plus sûr
        $stmt_delete = $db_connection->prepare($sql_delete);
        $stmt_delete->bindParam(':favorite_id', $favorite['id'], PDO::PARAM_INT); // Lier l'ID récupéré

        if ($stmt_delete->execute()) {
            $response['action'] = 'removed'; // Pour le JS
        } else {
            throw new PDOException("Erreur lors de la suppression du favori.");
        }

    } else {
        // L'article n'est pas un favori : on l'ajoute
        $sql_insert = "INSERT INTO favorites (session_id, article_id, added_at) VALUES (:session_id, :article_id, NOW())";
        $stmt_insert = $db_connection->prepare($sql_insert);
        $stmt_insert->bindParam(':session_id', $session_id, PDO::PARAM_STR);
        $stmt_insert->bindParam(':article_id', $article_id, PDO::PARAM_INT);

        if ($stmt_insert->execute()) {
            $response['action'] = 'added'; // Pour le JS
        } else {
            throw new PDOException("Erreur lors de l'ajout aux favoris.");
        }
    }

    // *** PARTIE AJOUTÉE : Compter les favoris APRÈS modification ***
    $sql_count = "SELECT COUNT(*) FROM favorites WHERE session_id = :session_id";
    $stmt_count = $db_connection->prepare($sql_count);
    $stmt_count->bindParam(':session_id', $session_id, PDO::PARAM_STR);
    $stmt_count->execute();
    $new_count = (int)$stmt_count->fetchColumn(); // Récupère le compte

    // Ajouter le nouveau compte à la réponse JSON
    $response['success'] = true;
    $response['message'] = ($response['action'] === 'added' ? "Article ajouté aux favoris." : "Article retiré des favoris.");
    $response['new_favorite_count'] = $new_count; // <-- Nouvelle clé dans la réponse

    // Valider la transaction (si tout s'est bien passé)
    $db_connection->commit();

} catch (PDOException $e) {
    // En cas d'erreur (ou pendant la transaction), annuler les changements
    if ($db_connection->inTransaction()) {
        $db_connection->rollBack();
    }
    error_log("add_remove_favorite: Erreur PDO : " . $e->getMessage());
    $response['message'] = "Erreur technique. Veuillez réessayer plus tard.";
    // Laisser $response['success'] à false (sa valeur par défaut)
}

// 6. Renvoyer la réponse JSON
echo json_encode($response);
exit;
?>