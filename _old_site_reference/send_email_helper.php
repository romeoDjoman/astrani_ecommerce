<?php
// send_email_helper.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP; // Nécessaire pour le debug

// Inclure l'autoloader de Composer
// Adaptez le chemin relatif à l'emplacement de CE fichier helper
require_once __DIR__ . '/../vendor/autoload.php';
// Inclure la configuration SMTP sécurisée
require_once __DIR__ . '/config_smtp.php'; // Adaptez le chemin si nécessaire

function send_newsletter_email(string $to_email, string $subject, string $htmlBody, ?string $to_name = null, ?string $altBody = null): bool
{
    $mail = new PHPMailer(true); // true active les exceptions
    try {
        // Paramètres Serveur
        // $mail->SMTPDebug = SMTP::DEBUG_SERVER; // Décommenter pour debug détaillé
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USERNAME;
        $mail->Password   = SMTP_PASSWORD;
        $mail->SMTPSecure = (SMTP_ENCRYPTION === 'ssl') ? PHPMailer::ENCRYPTION_SMTPS : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = SMTP_PORT;

        // Expéditeur et Destinataire(s)
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($to_email, $to_name ?? ''); // Nom optionnel
        $mail->addReplyTo(SMTP_REPLYTO_EMAIL, SMTP_REPLYTO_NAME);

        // Contenu
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        $mail->Subject = $subject;
        $mail->Body    = $htmlBody;
        $mail->AltBody = $altBody ?: strip_tags(str_replace("<br>", "\n", $htmlBody)); // Meilleure conversion texte simple

        $mail->send();
        return true; // Succès

    } catch (Exception $e) {
        error_log("Erreur PHPMailer vers {$to_email}: {$mail->ErrorInfo}");
        return false; // Échec
    }
}
?>