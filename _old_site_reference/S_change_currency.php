<?php
session_start();
require_once('connect_data.php'); // Juste pour récupérer les infos de la devise sélectionnée

// Récupérer et valider le code devise demandé
$new_code = trim(filter_input(INPUT_GET, 'code', FILTER_SANITIZE_SPECIAL_CHARS));

if (!empty($new_code)) {
    $db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
    if ($db_connection) {
        try {
            // Vérifier si la devise existe et est active
            $sql = "SELECT code, symbol, exchange_rate FROM currencies WHERE code = :code AND is_active = 1 LIMIT 1";
            $stmt = $db_connection->prepare($sql);
            $stmt->bindParam(':code', $new_code, PDO::PARAM_STR);
            $stmt->execute();
            $currency_data = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($currency_data) {
                // Mettre à jour la session
                $_SESSION['currency_code'] = $currency_data['code'];
                $_SESSION['currency_symbol'] = $currency_data['symbol'];
                $_SESSION['exchange_rate'] = (float)$currency_data['exchange_rate']; // Stocker le taux pour les calculs
                $_SESSION['success_message'] = "Devise changée en " . $currency_data['code'];
            } else {
                $_SESSION['error_message'] = "Devise invalide ou inactive.";
            }
        } catch (PDOException $e) {
             error_log("S_change_currency: Erreur PDO: " . $e->getMessage());
             $_SESSION['error_message'] = "Erreur lors du changement de devise.";
        }
    } else {
         $_SESSION['error_message'] = "Erreur de connexion BDD.";
    }
} else {
     $_SESSION['error_message'] = "Code devise manquant.";
}

// Rediriger vers la page précédente (ou une page par défaut)
$previous_page = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: " . $previous_page);
exit;
?>