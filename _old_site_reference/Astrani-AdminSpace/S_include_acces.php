<?php

// --- Contrôle d'accès ---
// Si l'utilisateur n'est PAS connecté (variable de session non définie ou fausse)
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Rediriger vers la page de connexion
    header("Location: login.php?error=auth"); // Ajout optionnel d'un paramètre d'erreur
    exit; // Arrêter le script
}

// Si on arrive ici, l'utilisateur est connecté.
// On peut récupérer ses informations depuis la session en toute sécurité
$admin_username = htmlspecialchars($_SESSION['admin_username']);
$admin_nom_complet = isset($_SESSION['admin_nom_complet']) ? htmlspecialchars($_SESSION['admin_nom_complet']) : $admin_username;

//Récuperation de fonts
if(!isset($_SESSION['logo']) OR empty($_SESSION['logo']) ){ 
    // logo
    $LogoQuery= $bdd->query('SELECT * FROM logo WHERE id="1" ');
    $ResLogoQuery = $LogoQuery->fetch();
    $_SESSION['logo']=$ResLogoQuery['picture'];
}

?>