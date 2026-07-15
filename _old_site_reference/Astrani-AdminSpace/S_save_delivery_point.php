<?php
// /admin/S_save_delivery_point.php
session_start();
require_once('../connect_data.php'); // Ajuster chemin
require_once('S_include_acces.php');
$db = isset($pdo)?$pdo:(isset($bdd)?$bdd:null);
$target = 'address_livraison.php'; // Page de retour

if (!$db) { /* erreur db */ $_SESSION['error_message'] = "DB Error."; header("Location: $target"); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { /* erreur méthode */ $_SESSION['error_message'] = "Invalid Request."; header("Location: $target"); exit; }

// Récupération et validation
$dp_id = filter_input(INPUT_POST, 'dp_id', FILTER_VALIDATE_INT);
$name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
$city = trim(filter_input(INPUT_POST, 'city', FILTER_SANITIZE_SPECIAL_CHARS));
$address = trim(filter_input(INPUT_POST, 'address', FILTER_SANITIZE_SPECIAL_CHARS));
$details = trim(filter_input(INPUT_POST, 'details', FILTER_SANITIZE_SPECIAL_CHARS));
$min_w = filter_input(INPUT_POST, 'min_weight', FILTER_VALIDATE_FLOAT);
$max_w = filter_input(INPUT_POST, 'max_weight', FILTER_VALIDATE_FLOAT);
$cost = filter_input(INPUT_POST, 'shipping_cost', FILTER_VALIDATE_FLOAT);
$order = filter_input(INPUT_POST, 'sort_order', FILTER_VALIDATE_INT);
$active = filter_input(INPUT_POST, 'is_active', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1]]);

// Validations
$errors = [];
if (empty($name)) $errors[] = "Le nom est requis.";
if ($min_w === false || $min_w < 0) $errors[] = "Poids Min invalide.";
if ($max_w === false || $max_w <= 0) $errors[] = "Poids Max invalide.";
if ($cost === false || $cost < 0) $errors[] = "Coût invalide.";
if ($min_w !== false && $max_w !== false && $min_w >= $max_w) $errors[] = "Poids Min doit être inférieur au Poids Max.";
if ($order === false || $order < 0) $order = 0;
if ($active === false) $active = 1;

if (empty($errors)) {
    try {
        if ($dp_id) { // UPDATE
            $sql = "UPDATE delivery_points SET name=:n, city=:c, address=:a, details=:d, min_weight=:minw, max_weight=:maxw, shipping_cost=:cost, sort_order=:so, is_active=:act WHERE id=:id";
            $stmt = $db->prepare($sql);
            $params = [':n'=>$name, ':c'=>$city, ':a'=>$address, ':d'=>$details, ':minw'=>$min_w, ':maxw'=>$max_w, ':cost'=>$cost, ':so'=>$order, ':act'=>$active, ':id'=>$dp_id];
        } else { // INSERT
            $sql = "INSERT INTO delivery_points (name, city, address, details, min_weight, max_weight, shipping_cost, sort_order, is_active) VALUES (:n, :c, :a, :d, :minw, :maxw, :cost, :so, :act)";
            $stmt = $db->prepare($sql);
             $params = [':n'=>$name, ':c'=>$city, ':a'=>$address, ':d'=>$details, ':minw'=>$min_w, ':maxw'=>$max_w, ':cost'=>$cost, ':so'=>$order, ':act'=>$active];
        }
         if ($stmt->execute($params)) { $_SESSION['success_message'] = "Point/Zone de livraison enregistré."; }
         else { $_SESSION['error_message'] = "Erreur SQL lors de l'enregistrement."; error_log("S_save_delivery_point: " . implode(":", $stmt->errorInfo()));}

    } catch (PDOException $e) { $_SESSION['error_message'] = "Erreur BDD."; error_log("S_save_delivery_point: " . $e->getMessage()); }
} else { $_SESSION['error_message'] = "Erreurs: <br>- " . implode("<br>- ", $errors); }

header("Location: $target"); exit;
?>