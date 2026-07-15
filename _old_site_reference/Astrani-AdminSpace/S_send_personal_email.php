<?php
session_start();
header('Content-Type: application/json');

require_once('../connect_data.php');
require_once('S_include_acces.php');
require_once('../send_email_helper.php');

$response = ['success' => false, 'message' => 'Erreur inconnue.'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $response['message'] = 'Méthode non autorisée.'; echo json_encode($response); exit; }

$recipient = filter_input(INPUT_POST, 'recipient_email', FILTER_VALIDATE_EMAIL);
$subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
$body = $_POST['body'] ?? '';

if (!$recipient) { $response['message'] = 'Adresse e-mail destinataire invalide.'; echo json_encode($response); exit; }
if (empty($subject)) { $response['message'] = 'Le sujet est requis.'; echo json_encode($response); exit; }
if (empty($body)) { $response['message'] = 'Le contenu est requis.'; echo json_encode($response); exit; }

// On pourrait récupérer le nom/prénom de l'abonné ici pour personnaliser le "To:" name
// $subscriber_name = ... (SELECT first_name, last_name FROM ... WHERE email = :recipient)

if (send_newsletter_email($recipient, $subject, $body/*, $subscriber_name*/)) {
    $response['success'] = true;
    $response['message'] = 'E-mail personnel envoyé avec succès à ' . $recipient;
} else {
    $response['message'] = 'Échec de l\'envoi de l\'e-mail personnel.';
}

echo json_encode($response);
exit;
?>