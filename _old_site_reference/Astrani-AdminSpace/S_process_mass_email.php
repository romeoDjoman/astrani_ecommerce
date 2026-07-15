<?php
@set_time_limit(0); // Tenter d'augmenter le temps d'exécution (peut ne pas marcher partout)
session_start();
header('Content-Type: application/json');

require_once('../connect_data.php');
require_once('S_include_acces.php');
require_once('../send_email_helper.php');
$db_connection = isset($pdo) ? $pdo : (isset($bdd) ? $bdd : null);

$response = ['success' => false, 'message' => 'Erreur inconnue.', 'sent_count' => 0];

if (!$db_connection) { $response['message'] = 'Erreur connexion BDD.'; echo json_encode($response); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $response['message'] = 'Méthode non autorisée.'; echo json_encode($response); exit; }

$subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_SPECIAL_CHARS));
$body_template = $_POST['body'] ?? ''; // HTML brut du template

if (empty($subject) || empty($body_template)) {
    $response['message'] = 'Sujet et contenu requis.';
    echo json_encode($response); exit;
}

$sent_count = 0;
$total_subscribers = 0;
$failed_emails = [];

try {
    // Récupérer tous les abonnés actifs
    $stmt = $db_connection->query("SELECT email, first_name, last_name FROM newsletter_subscribers WHERE is_active = 1");
    $subscribers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_subscribers = count($subscribers);

    if ($total_subscribers > 0) {
        foreach ($subscribers as $subscriber) {
            // Personnalisation simple (ajuster si besoin)
            $personalized_body = str_replace(
                ['{firstName}', '{lastName}', '{email}'],
                [
                    htmlspecialchars($subscriber['first_name'] ?? ''),
                    htmlspecialchars($subscriber['last_name'] ?? ''),
                    htmlspecialchars($subscriber['email'])
                ],
                $body_template
            );
            $recipient_name = trim(($subscriber['first_name'] ?? '') . ' ' . ($subscriber['last_name'] ?? ''));

            // Envoyer l'email
            if (send_newsletter_email($subscriber['email'], $subject, $personalized_body, $recipient_name ?: null)) {
                $sent_count++;
            } else {
                 $failed_emails[] = $subscriber['email'];
            }

            // ** PAUSE OBLIGATOIRE ** pour ne pas se faire blacklister/limiter
            sleep(1); // Pause de 1 seconde entre chaque email

        } // Fin foreach

        $response['success'] = true; // Même s'il y a des échecs partiels
        $response['sent_count'] = $sent_count;
        if (empty($failed_emails)) {
             $response['message'] = "Newsletter envoyée à {$sent_count}/{$total_subscribers} abonnés.";
        } else {
             $response['message'] = "Newsletter envoyée à {$sent_count}/{$total_subscribers} abonnés. Échecs pour : " . implode(', ', $failed_emails);
             error_log("Newsletter Mass Send Failures: " . implode(', ', $failed_emails));
        }

    } else {
         $response['success'] = true; // Pas d'erreur, juste personne à qui envoyer
         $response['message'] = 'Aucun abonné actif trouvé pour l\'envoi.';
    }

} catch (PDOException $e) {
    $response['message'] = 'Erreur base de données lors de la récupération des abonnés.';
    error_log("S_process_mass_email PDO Error: " . $e->getMessage());
} catch (Exception $e) { // Capturer d'autres erreurs potentielles
    $response['message'] = 'Erreur inattendue lors du traitement.';
    error_log("S_process_mass_email Generic Error: " . $e->getMessage());
}

echo json_encode($response);
exit;
?>