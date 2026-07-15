<?php
// Démarrer la session pour la vérification d'accès
session_start();

// Définir le type de contenu de la réponse comme JSON
header('Content-Type: application/json');

// Initialiser la réponse par défaut (échec)
$response = ['success' => false, 'message' => 'Erreur inconnue.'];

// 1. Includes et Vérification d'accès
// Ces fichiers sont cruciaux pour la sécurité et la connexion BDD
require_once('../connect_data.php'); // Fournit $pdo ou $bdd
require_once('S_include_acces.php');   // Doit vérifier si l'admin est connecté et potentiellement arrêter le script si non

// Utiliser $pdo si défini, sinon $bdd (Adaptez selon votre fichier de connexion)
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

// Vérifier la connexion BDD
if (!$db_connection) {
    error_log("S_toggle_slide_status: Erreur connexion BDD.");
    $response['message'] = "Erreur de connexion au serveur de base de données.";
    echo json_encode($response);
    exit; // Arrêter le script
}

// 2. Vérifier la méthode de requête (POST recommandé pour les modifications)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = "Méthode de requête non autorisée.";
    http_response_code(405); // Method Not Allowed
    echo json_encode($response);
    exit;
}

// 3. Récupérer et Valider les données POST
$slide_id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$new_etat = filter_input(INPUT_POST, 'etat', FILTER_SANITIZE_SPECIAL_CHARS); // Nettoyer la chaîne

// Valider les données reçues
if (!$slide_id) {
    $response['message'] = "ID du slide manquant ou invalide.";
    http_response_code(400); // Bad Request
    echo json_encode($response);
    exit;
}

if ($new_etat !== 'active' && $new_etat !== 'neutre') {
    $response['message'] = "Nouvel état invalide fourni ('{$new_etat}'). Doit être 'active' ou 'neutre'.";
    // Log pour débug, mais message utilisateur simple :
    $response['message'] = "Statut invalide fourni.";
     http_response_code(400); // Bad Request
    echo json_encode($response);
    exit;
}

// 4. Exécuter la mise à jour en base de données
try {
    $sql = "UPDATE slider SET etat = :etat WHERE id = :id";
    $stmt = $db_connection->prepare($sql);

    // Lier les paramètres
    $stmt->bindParam(':etat', $new_etat, PDO::PARAM_STR);
    $stmt->bindParam(':id', $slide_id, PDO::PARAM_INT);

    // Exécuter la requête
    if ($stmt->execute()) {
        // Succès de l'exécution SQL
        $response['success'] = true;
        $response['message'] = "Statut du slide mis à jour avec succès."; // Message optionnel pour le client

        // Optionnel: Vérifier si une ligne a réellement été modifiée
        // if ($stmt->rowCount() > 0) {
        //     $response['message'] = "Statut mis à jour.";
        // } else {
        //     $response['message'] = "Aucun slide trouvé avec cet ID ou le statut était déjà à jour.";
        //     // On considère souvent cela comme un succès car l'état souhaité est atteint
        // }

    } else {
        // Erreur lors de l'exécution SQL
        $errorInfo = $stmt->errorInfo();
        error_log("S_toggle_slide_status: Erreur SQL UPDATE. ID: {$slide_id}, Etat: {$new_etat}. Erreur: " . ($errorInfo[2] ?? 'Inconnue'));
        $response['message'] = "Erreur lors de la mise à jour du statut dans la base de données.";
         http_response_code(500); // Internal Server Error
    }

} catch (PDOException $e) {
    // Gérer les erreurs de connexion ou de requête PDO
    error_log("S_toggle_slide_status: Exception PDO. ID: {$slide_id}. Erreur: " . $e->getMessage());
    $response['message'] = "Erreur technique lors de la communication avec la base de données.";
    http_response_code(500); // Internal Server Error
}

// 5. Renvoyer la réponse JSON
echo json_encode($response);
exit; // Terminer proprement le script

?>