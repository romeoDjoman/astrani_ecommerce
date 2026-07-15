<?php
SESSION_START();
include('../connect_data.php');

if (isset($_POST['link']) AND isset($_POST['icon_rs']) ) {

  $link=htmlspecialchars($_POST['link']);
  $icon_rs=htmlspecialchars($_POST['icon_rs']);

   $reponse= $bdd->prepare('INSERT INTO rs (link, icon) VALUES(:link, :icon) ');
   $reponse->execute(array(
    'link'=>$link,
    'icon'=>$icon_rs,
  ));

  $reponse =  'Réseaux sociaux rajouté avec succès.';
  header("location:fonts.php?aff_reponse=".$reponse);

}
else{
  $reponse =  'Veuillez remplir tous les champs du formulaire.';
  header("location:fonts.php?aff_reponse_fausse=".$reponse);
}


?>