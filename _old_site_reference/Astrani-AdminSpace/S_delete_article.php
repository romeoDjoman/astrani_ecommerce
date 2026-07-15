<?php
SESSION_START();
include('../connect_data.php');

$id=htmlspecialchars($_GET['id']);
$comptage=$bdd->prepare('DELETE FROM article WHERE id=? ');
$comptage->execute(array($id));

$comptage=$bdd->prepare('DELETE FROM picture WHERE article=? ');
$comptage->execute(array($id));

$comptage=$bdd->prepare('DELETE FROM color WHERE article=? ');
$comptage->execute(array($id));

$comptage=$bdd->prepare('DELETE FROM pointure WHERE article=? ');
$comptage->execute(array($id));

$comptage=$bdd->prepare('DELETE FROM taille WHERE article=? ');
$comptage->execute(array($id));

$comptage=$bdd->prepare('DELETE FROM promo WHERE article=? ');
$comptage->execute(array($id));

$comptage=$bdd->prepare('DELETE FROM reduction WHERE article=? ');
$comptage->execute(array($id));

$reponse =  'PRODUIT SUPPRIMER AVEC SUCCES.';
    header("location:supprimer_article_page.php?aff_reponse=".$reponse);

?>