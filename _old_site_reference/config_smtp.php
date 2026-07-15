<?php
// config_smtp.php - NE PAS mettre dans un dossier accessible publiquement !

define('SMTP_HOST', 'mail.group-astrani.com');        // Ex: smtp.gmail.com, smtp.mailgun.org
define('SMTP_PORT', 587);                          // 587 pour TLS, 465 pour SSL
define('SMTP_USERNAME', 'contact@group-astrani.com'); // Votre adresse d'envoi
define('SMTP_PASSWORD', '.cNGLV6GF3,7');     // Votre mot de passe SMTP ou clé API
define('SMTP_ENCRYPTION', 'tls');                  // 'tls' ou 'ssl'
define('SMTP_FROM_EMAIL', 'contact@group-astrani.com'); // Email affiché comme expéditeur
define('SMTP_ADMIN_EMAIL', 'contact@group-astrani.com'); // Email affiché comme expéditeur
define('SMTP_FROM_NAME', 'Astrani');           // Nom affiché comme expéditeur
define('SMTP_REPLYTO_EMAIL', 'contact@group-astrani.com'); // Adresse de réponse
define('SMTP_REPLYTO_NAME', 'Astrani Support'); // Nom pour réponse

?>