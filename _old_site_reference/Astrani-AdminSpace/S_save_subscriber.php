<?php
session_start();
header('Content-Type: application/json');

require_once('../connect_data.php');
require_once('S_include_acces.php'); // Vérifie connexion admin
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

if (!$db_connection) {
    $response['message'] = 'Erreur connexion BDD.';
    echo json_encode($response); exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Méthode non autorisée.';
    echo json_encode($response); exit;
}

// Récupération et validation
$subscriber_id = filter_input(INPUT_POST, 'subscriber_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
$first_name = trim(filter_input(INPUT_POST, 'first_name', FILTER_SANITIZE_SPECIAL_CHARS)) ?: null;
$last_name = trim(filter_input(INPUT_POST, 'last_name', FILTER_SANITIZE_SPECIAL_CHARS)) ?: null;
$is_active = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);

if (!$email) {
    $response['message'] = 'Adresse e-mail invalide.';
    echo json_encode($response); exit;
}
if ($is_active === false) $is_active = 1; // Défaut si invalide

try {
    // Vérifier si l'email existe DEJA pour un AUTRE ID (important pour UPDATE)
    $sql_check = "SELECT id FROM newsletter_subscribers WHERE email = :email";
    $params_check = [':email' => $email];
    if ($subscriber_id) { // Si c'est un update, exclure l'ID courant de la vérif
        $sql_check .= " AND id != :id";
        $params_check[':id'] = $subscriber_id;
    }
    $stmt_check = $db_connection->prepare($sql_check);
    $stmt_check->execute($params_check);
    if ($stmt_check->fetch()) {
         $response['message'] = 'Cette adresse e-mail est déjà utilisée par un autre abonné.';
         echo json_encode($response); exit;
    }

    // Préparer les données
    $data = [
        ':email' => $email,
        ':fname' => $first_name,
        ':lname' => $last_name,
        ':active' => $is_active
    ];

    if ($subscriber_id) { // UPDATE
        $sql = "UPDATE newsletter_subscribers SET email = :email, first_name = :fname, last_name = :lname, is_active = :active";
        // Si on désactive, enregistrer la date
        if ($is_active == 0) { $sql .= ", unsubscribed_at = NOW()"; } else { $sql .= ", unsubscribed_at = NULL"; }
        $sql .= " WHERE id = :id";
        $data[':id'] = $subscriber_id;
        $stmt = $db_connection->prepare($sql);
        if ($stmt->execute($data)) {
             $response['success'] = true;
             $response['message'] = 'Abonné mis à jour.';
        } else { $response['message'] = 'Erreur SQL lors de la mise à jour.'; }

    } else { // INSERT
        $sql = "INSERT INTO newsletter_subscribers (email, first_name, last_name, is_active, source, subscribed_at) VALUES (:email, :fname, :lname, :active, 'admin', NOW())";
        $stmt = $db_connection->prepare($sql);
         if ($stmt->execute($data)) {
             $response['success'] = true;
             $response['message'] = 'Abonné ajouté avec succès.';
        } else { $response['message'] = 'Erreur SQL lors de l\'ajout.'; }
    }

} catch (PDOException $e) {
    $response['message'] = 'Erreur base de données.';
    error_log("S_save_subscriber Error: " . $e->getMessage());
}

echo json_encode($response);
exit;
?>