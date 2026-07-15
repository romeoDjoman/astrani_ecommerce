<?php
SESSION_START();
INCLUDE('../connect_data.php');

$id=htmlspecialchars($_GET['delete']);
$comptage=$bdd->prepare('DELETE FROM slider WHERE id=? ');
$comptage->execute(array($id));

$reponse =  'SLIDER SUPPRIMER AVEC SUCCES.';
    header("location:gestion_slide.php?aff_reponse=".$reponse);

?>