<?php

// À exécuter UNE SEULE FOIS pour obtenir le hash
$motDePasseEnClair = 'Astrani_123'; // <-- METTEZ VOTRE MOT DE PASSE ICI
$hash = password_hash($motDePasseEnClair, PASSWORD_DEFAULT);

echo "Nom d'utilisateur : admin<br>";
echo "Mot de passe hashé : " . $hash;
echo "<br><br>Utilisez ce hash dans votre requête SQL INSERT.";

?>