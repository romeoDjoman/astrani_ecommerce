<?php
// filepath: c:\wamp64\www\AstraniVente\S_contact_form.php
session_start();
require_once('connect_data.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et validation des données
    $name    = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
    $email   = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));
    $subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
    $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $_SESSION['error_message'] = "Tous les champs sont obligatoires et doivent être valides.";
        header('Location: contact.php');
        exit;
    }

    try {
        $db = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);
        if (!$db) throw new Exception("Erreur de connexion à la base de données.");

        $sql = "INSERT INTO contact (name, email, subject, message, created_at) VALUES (:name, :email, :subject, :message, NOW())";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':name', $name, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':subject', $subject, PDO::PARAM_STR);
        $stmt->bindParam(':message', $message, PDO::PARAM_STR);
        $stmt->execute();

        $_SESSION['success_message'] = "Votre message a bien été envoyé. Nous vous répondrons rapidement.";
        header('Location: contact.php');
        exit;
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Erreur lors de l'envoi du message : " . $e->getMessage();
        header('Location: contact.php');
        exit;
    }
} else {
    $_SESSION['error_message'] = "Requête invalide.";
    header('Location: contact.php');
    exit;
}