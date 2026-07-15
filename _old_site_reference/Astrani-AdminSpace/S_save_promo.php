<?php
session_start();

// 1. Includes et Vérification d'accès
require_once('../connect_data.php'); // Assurez-vous que ce fichier définit $pdo ou $bdd
require_once('S_include_acces.php');   // Vérifie si l'admin est connecté (essentiel !)

// --- Configuration ---
$target_page = 'promo.php'; // Page de retour (adaptez!)
$status_param_name = 'promo_status';

// 2. Vérifier la connexion BDD
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
if (!$db_connection) {
    error_log("S_save_promo: Erreur de connexion BDD.");
    $_SESSION['error_message'] = "Erreur serveur.";
    header("Location: {$target_page}?{$status_param_name}=error_db");
    exit;
}

// 3. Vérifier si la requête est de type POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Requête invalide.";
    header("Location: {$target_page}?{$status_param_name}=error_method");
    exit;
}

// 4. Récupération et Validation des Données
$promo_id = filter_input(INPUT_POST, 'promo_id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$code = trim(strtoupper(filter_input(INPUT_POST, 'code', FILTER_SANITIZE_SPECIAL_CHARS))); // Majuscules
$description = trim(filter_input(INPUT_POST, 'description', FILTER_SANITIZE_SPECIAL_CHARS));
$type = filter_input(INPUT_POST, 'type', FILTER_SANITIZE_SPECIAL_CHARS);
$value = filter_input(INPUT_POST, 'value', FILTER_VALIDATE_FLOAT); // Doit être FLOAT pour pourcentage ou fixe
$min_cart_value = filter_input(INPUT_POST, 'min_cart_value', FILTER_VALIDATE_FLOAT); // Optionnel
$expiry_date_str = filter_input(INPUT_POST, 'expiry_date', FILTER_SANITIZE_SPECIAL_CHARS); // Format YYYY-MM-DD
$is_active = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]); // 0 ou 1

// Traitement de la date
$expiry_date = null; // Initialiser à NULL
if (!empty($expiry_date_str)) {
    // Valider le format de la date
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $expiry_date_str)) {
        $expiry_date = $expiry_date_str; // Conserver au format YYYY-MM-DD (adapté pour la BDD)
    } else {
        $errors[] = "Le format de la date d'expiration est invalide (AAAA-MM-JJ).";
    }
}

// Validation des données (à compléter)
$errors = [];
if (empty($code)) $errors[] = "Le code promo est requis.";
if (empty($type) || !in_array($type, ['percentage', 'fixed'])) $errors[] = "Le type de réduction est invalide.";
if ($value === false || $value <= 0) $errors[] = "La valeur de la réduction est invalide.";
// Valider que min <= max si les deux sont définis, but keep null to prevent errors
if($min_cart_value !== null){
    if (!is_numeric($min_cart_value) || $min_cart_value < 0) $errors[] = "Le montant minimum de panier est invalide.";
}

// 5. Vérifier que le code est unique (si c'est un ajout)
if (!$promo_id) {
    try {
        $sql_check = "SELECT COUNT(*) FROM promo_codes WHERE code = :code";
        $stmt_check = $db_connection->prepare($sql_check);
        $stmt_check->bindParam(':code', $code, PDO::PARAM_STR);
        $stmt_check->execute();
        if ($stmt_check->fetchColumn() > 0) {
             $errors[] = "Ce code promo existe déjà.";
        }
    } catch (PDOException $e) {
        error_log("S_save_promo: Erreur SQL check code: " . $e->getMessage());
         $errors[] = "Erreur lors de la vérification du code promo.";
    }
}

// S'assurer que min_cart_value est null si vide, sinon float
$min_cart_value_db = (empty($min_cart_value) && $min_cart_value !== 0 && $min_cart_value !== '0') ? null : floatval($min_cart_value);

// 6. Préparer la requête SQL
if (empty($errors)) {
    try {
        if ($promo_id) {
            // ** UPDATE **
            $sql = "UPDATE promo_codes SET
                        code = :code,
                        description = :description,
                        type = :type,
                        value = :value,
                        min_cart_value = :min_cart_value,
                        expiry_date = :expiry_date,
                        is_active = :is_active
                    WHERE id = :id";

            $stmt = $db_connection->prepare($sql);
            $stmt->bindParam(':code', $code, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':type', $type, PDO::PARAM_STR);
            $stmt->bindParam(':value', $value, PDO::PARAM_STR);
             // Lier $min_cart_value_db ou NULL si applicable
             if ($min_cart_value_db !== null) {
                 $stmt->bindParam(':min_cart_value', $min_cart_value_db, PDO::PARAM_STR); // Doit être STR pour DECIMAL
             } else {
                  $stmt->bindValue(':min_cart_value', null, PDO::PARAM_NULL); // Insérer NULL
             }
            // Lier $expiry_date ou NULL si applicable
            if ($expiry_date !== null) {
                 $stmt->bindParam(':expiry_date', $expiry_date, PDO::PARAM_STR); // Garder le format YYYY-MM-DD
            } else {
                 $stmt->bindValue(':expiry_date', null, PDO::PARAM_NULL);
            }
            $stmt->bindParam(':is_active', $is_active, PDO::PARAM_INT);
            $stmt->bindParam(':id', $promo_id, PDO::PARAM_INT);

            // Si insertion a fonctionné
            if ($stmt->execute()) {
                  $redirect_status = 'success_update';
                  $redirect_message = "Code promo '{$code}' mis à jour.";
            } else {
                // Une erreur plus spécifique, utile pour le débug
                $redirect_status = 'error_sql_update';
                $redirect_message = "Erreur lors de la mise à jour du code promo.";
                error_log("S_save_promo: Erreur SQL UPDATE ID {$promo_id}. Erreur: " . implode(":", $stmt->errorInfo()));
            }

        } else {
            // ** INSERT **
            $sql = "INSERT INTO promo_codes (code, description, type, value, min_cart_value, expiry_date, is_active)
                    VALUES (:code, :description, :type, :value, :min_cart_value, :expiry_date, :is_active)";

            $stmt = $db_connection->prepare($sql);
            $stmt->bindParam(':code', $code, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':type', $type, PDO::PARAM_STR);
            $stmt->bindParam(':value', $value, PDO::PARAM_STR);
              // Lier $min_cart_value_db ou NULL si applicable
             if ($min_cart_value_db !== null) {
                 $stmt->bindParam(':min_cart_value', $min_cart_value_db, PDO::PARAM_STR);
             } else {
                  $stmt->bindValue(':min_cart_value', null, PDO::PARAM_NULL);
             }
            // Lier $expiry_date ou NULL si applicable
            if ($expiry_date !== null) {
                 $stmt->bindParam(':expiry_date', $expiry_date, PDO::PARAM_STR); // Garder le format YYYY-MM-DD
            } else {
                 $stmt->bindValue(':expiry_date', null, PDO::PARAM_NULL);
            }
            $stmt->bindParam(':is_active', $is_active, PDO::PARAM_INT);

            if ($stmt->execute()) {
                $redirect_status = 'success_add';
                $redirect_message = "Code promo '{$code}' ajouté avec succès.";
            } else {
                $redirect_status = 'error_sql_insert';
                $redirect_message = "Erreur lors de l'ajout du code promo.";
                error_log("S_save_promo: Erreur SQL INSERT. Code: {$code}. Erreur: " . implode(":", $stmt->errorInfo()));
            }
        }
    } catch (PDOException $e) {
        $redirect_status = 'error_pdo';
        $redirect_message = "Une erreur technique est survenue.";
        error_log("S_save_promo: Exception PDO. Code: {$code}. Erreur: " . $e->getMessage());
    }
} else {
    $redirect_status = 'error_invalid_data';
    $redirect_message = "Données invalides ou manquantes.";
}

// 7. Redirection (même code que dans S_delete_articles.php)
if (!empty($redirect_message)) {
     // Assurer qu'un seul type de message est défini
     if (isset($_SESSION['success_message'])) { unset($_SESSION['error_message']); unset($_SESSION['warning_message']); }
     elseif (isset($_SESSION['warning_message'])) { unset($_SESSION['success_message']); unset($_SESSION['error_message']); }
     elseif (isset($_SESSION['error_message'])) { unset($_SESSION['success_message']); unset($_SESSION['warning_message']); }
     else { // Si le message vient d'une erreur avant la BDD, on le met en erreur par défaut
         $_SESSION['error_message'] = $redirect_message;
     }
}

header("Location: {$target_page}?{$status_param_name}=" . urlencode($redirect_status));
exit;
?>