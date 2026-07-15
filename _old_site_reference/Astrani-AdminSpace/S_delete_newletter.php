<?php
SESSION_START();
include('../connect_data.php');

$id=htmlspecialchars($_GET['delete']);
$comptage=$bdd->prepare('DELETE FROM newletter WHERE id=? ');
$comptage->execute(array($id));

$reponse =  'MAIL SUPPRIMER AVEC SUCCES.';
header("location:newletter_page.php?aff_reponse=".$reponse);

?>