<?php
session_start(); // Accéder à la session pour la détruire

// 1. Supprimer toutes les variables de session
$_SESSION = array();

// 2. Détruire le cookie de session (si utilisé)
// Ceci aide à s'assurer que la session est complètement terminée
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, // Expiration dans le passé
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Détruire la session sur le serveur
session_destroy();

// 4. Rediriger vers la page de connexion
header("Location: login.php?message=logout_success"); // Message optionnel
exit;
?>