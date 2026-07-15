<?php
SESSION_START();
include('../connect_data.php');

if ( isset($_POST['title']) || isset($_POST['keyword']) || isset($_POST['description']) ) {

  $title=htmlspecialchars($_POST['title']);
  $keyword=htmlspecialchars($_POST['keyword']);
  $description=htmlspecialchars($_POST['description']);

   $reponse= $bdd->prepare('UPDATE description SET title=:title, keyword=:keyword, description= :description WHERE id=1 ');
   $reponse->execute(array(
      'title'=>$title,
      'keyword'=>$keyword,
      'description'=>$description
  ));

  $reponse =  'Données mise à jour avec succès.';
  header("location:fonts.php?aff_reponse=".$reponse);

}
else{
  $reponse =  'Veuillez remplir tous les champs du formulaire.';
  header("location:fonts.php?aff_reponse_fausse=".$reponse);
}


?>