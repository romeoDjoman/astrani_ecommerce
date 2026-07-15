<?php
SESSION_START();
include('../connect_data.php');

if (isset($_GET['etat']) AND isset($_GET['id']) AND isset($_GET['identifiant']) AND isset($_GET['dateposte']) ) {

   $etat=htmlspecialchars($_GET['etat']);
   $id=htmlspecialchars($_GET['id']);
   $identifiant=htmlspecialchars($_GET['identifiant']);
   $dateposte=htmlspecialchars($_GET['dateposte']);

   $req = $bdd->prepare('UPDATE commande SET etat= :etat WHERE id=:id ');
   $req->execute(array(
      'etat' =>$etat,
      'id' =>$id
  ));


if ($etat=='livrer') {
  $commande2 = $bdd->prepare('SELECT * FROM commande2 WHERE identifiant=:identifiant AND dateposte=:dateposte ');
  $commande2->execute(array(
      'identifiant' =>$identifiant,
      'dateposte' =>$dateposte
  ));
  while ( $res_commande2 = $commande2->fetch() ){

    $article_quantite_restant= $bdd->prepare('SELECT * FROM article WHERE id=:id_article');
    $article_quantite_restant->execute(array('id_article'=>$res_commande2['article']));
    $res_article_quantite_restant = $article_quantite_restant->fetch();
    $article_quantite_total=$res_article_quantite_restant['quantite']-$res_commande2['quantite'];

    $req = $bdd->prepare('UPDATE article SET quantite = :nv_quantite WHERE id=:id_produit');
    $req->execute(array(
             'nv_quantite' => $article_quantite_total,
             'id_produit' => $res_commande2['article']
                ));

  }
}
  

  $reponse =  'ETAT COCHER.';
  header("location:index.php?aff_reponse=".$reponse);

}
else{
  $reponse =  'VEUILLEZ CLICKER SUR UN BUTTON.';
  header("location:index.php?aff_reponse_fausse=".$reponse);
}


?>
