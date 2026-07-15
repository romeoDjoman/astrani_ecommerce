<?php
session_start();
header('Content-Type: application/json'); // Indique que la réponse est en JSON

// --- Connexion à la base de données ---
try {
    require_once('../connect_data.php'); // Connexion à la BDD
} catch (Exception $e) {
    // Gestion des erreurs d'inclusion
    error_log("Erreur d'inclusion du fichier de connexion : " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur interne: Impossible de se connecter à la base de données.']);
    exit; // Arrêter l'exécution du script
}

// --- Vérification de la présence de l'ID ---
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'ID de l\'article manquant.']);
    exit;
}

// --- Récupération et validation de l'ID ---
$articleId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($articleId === false || $articleId === null || $articleId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID de l\'article invalide.']);
    exit;
}

// --- Requête SQL pour récupérer les détails de l'article ---
try {
    // Vérifiez que $pdo ou $bdd est défini (approche plus robuste)
    $db_connection = $pdo ?? $bdd ?? null; // Utilisez l'opérateur ?? (null coalescing)
    //  pour une vérification concise

    if ($db_connection) {
        $sql = "SELECT
                    a.id,
                    a.nom,
                    a.description,
                    a.prix,
                    a.prix_solde AS solde,
                    a.stock,
                    a.categorie_nom AS categorie,
                    a.poids,
                    a.tailles,
                    a.couleurs
                FROM articles a
                WHERE a.id = :id";

        $stmt = $db_connection->prepare($sql);
        $stmt->bindParam(':id', $articleId, PDO::PARAM_INT);
        $stmt->execute();
        $article = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($article) {
            // --- Envoi de la réponse JSON en cas de succès ---
            echo json_encode(['success' => true, 'data' => $article]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Article non trouvé.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Erreur: Impossible de se connecter à la base de données.']);
    }

} catch (PDOException $e) {
    // --- Gestion des erreurs SQL ---
    error_log("Erreur SQL lors de la récupération des détails de l'article: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Erreur lors de la récupération des détails de l\'article.']);
}
?>