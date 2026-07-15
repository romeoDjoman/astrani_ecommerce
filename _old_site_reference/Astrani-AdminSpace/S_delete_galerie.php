<?php
SESSION_START();
include('../connect_data.php');

$id=htmlspecialchars($_GET['delete']);
$comptage=$bdd->prepare('DELETE FROM galerie WHERE id=? ');
$comptage->execute(array($id));

$reponse = 'IMAGE SUPPRIMER DE LA GALERIE.';
header("location:gestion_slide.php?aff_reponse=".$reponse);
?>