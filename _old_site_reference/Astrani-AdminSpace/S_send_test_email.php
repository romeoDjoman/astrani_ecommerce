<?php
session_start();
header('Content-Type: application/json');

require_once('../connect_data.php');
require_once('S_include_acces.php');
require_once('../send_email_helper.php'); // Inclure l'helper

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $response['message'] = 'Méthode non autorisée.'; echo json_encode($response); exit; }

$recipient = filter_input(INPUT_POST, 'recipient', FILTER_VALIDATE_EMAIL);
$subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
$body = $_POST['body'] ?? ''; // Récupérer le HTML brut (TinyMCE le nettoie déjà un peu)

if (!$recipient) { $response['message'] = 'Adresse e-mail de test invalide.'; echo json_encode($response); exit; }
if (empty($subject)) { $response['message'] = 'Le sujet est requis.'; echo json_encode($response); exit; }
if (empty($body)) { $response['message'] = 'Le contenu est requis.'; echo json_encode($response); exit; }

// Essayer d'envoyer l'email
if (send_newsletter_email($recipient, "TEST :: " . $subject, $body)) {
    $response['success'] = true;
    $response['message'] = 'E-mail de test envoyé avec succès à ' . $recipient;
} else {
    $response['message'] = 'Échec de l\'envoi de l\'e-mail de test.';
    // L'erreur détaillée est déjà loggée dans send_email_helper
}

echo json_encode($response);
exit;
?>