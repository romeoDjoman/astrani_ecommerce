<?php

SESSION_START();
include('../connect_data.php');

if (isset($_POST['titre']) AND isset($_POST['prix']) AND isset($_POST['description']) AND isset($_POST['categorie']) AND isset($_POST['quantite']) AND isset($_POST['poids']) AND isset($_POST['solde']) AND isset($_POST['id']) ) {

   $titre=htmlspecialchars($_POST['titre']);
   $prix=htmlspecialchars($_POST['prix']);
   $desc=htmlspecialchars($_POST['description']);
   $categorie=htmlspecialchars($_POST['categorie']);
   $quantite=htmlspecialchars($_POST['quantite']);
   $poids=htmlspecialchars($_POST['poids']);
   $solde=htmlspecialchars($_POST['solde']);

   $req = $bdd->prepare('UPDATE article SET titre= :titre, prix=:prix, description=:description, categorie=:categorie, quantite=:quantite, poids=:poids, solde=:solde WHERE id=:id ');
   $req->execute(array(
      'titre' =>$titre,
      'prix' =>$prix,
      'description' =>$desc,
      'categorie' =>$categorie,
      'quantite' =>$quantite,
      'poids' =>$poids,
      'solde' =>$solde,
      'id' =>$_POST['id']
  ));

   $reponse =  'MODIFICATION REUSSIT.';
  header("location:supprimer_article_page.php?aff_reponse=".$reponse);

}
else{
  $reponse =  'VEUILLEZ REMPLIR TOUS LES CHAMPS DU FORMULAIRE.';
  header("location:supprimer_article_page.php?aff_reponse_fausse=".$reponse);
}
?>
