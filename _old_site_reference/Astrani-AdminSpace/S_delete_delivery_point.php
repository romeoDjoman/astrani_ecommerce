<?php
// /admin/S_delete_delivery_point.php
session_start();
require_once('../connect_data.php'); // Ajuster chemin
require_once('S_include_acces.php');
$db = isset($pdo)?$pdo:(isset($bdd)?$bdd:null);
$target = 'address_livraison.php';

if (!$db) { /* erreur db */ $_SESSION['error_message'] = "DB Error."; header("Location: $target"); exit; }

$dp_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($dp_id) {
    try {
        $sql = "DELETE FROM delivery_points WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $dp_id, PDO::PARAM_INT);
        if ($stmt->execute()) {
             if($stmt->rowCount() > 0) $_SESSION['success_message'] = "Point/Zone supprimé.";
             else $_SESSION['warning_message'] = "Point/Zone non trouvé.";
        } else { $_SESSION['error_message'] = "Erreur SQL suppression."; error_log("S_delete_delivery_point: " . implode(":", $stmt->errorInfo()));}
    } catch (PDOException $e) { $_SESSION['error_message'] = "Erreur BDD."; error_log("S_delete_delivery_point: " . $e->getMessage()); }
} else { $_SESSION['error_message'] = "ID invalide."; }

header("Location: $target"); exit;
?>