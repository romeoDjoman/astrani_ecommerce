<?php
SESSION_START();
include('../connect_data.php');

if (isset($_POST['etat']) AND isset($_POST['text']) AND isset($_POST['promo']) AND isset($_POST['valeur']) AND isset($_POST['type']) ) {

   $etat=htmlspecialchars($_POST['etat']);
   $infos=htmlspecialchars($_POST['text']);
   $promo=htmlspecialchars($_POST['promo']);
   $valeur=htmlspecialchars($_POST['valeur']);
   $type=htmlspecialchars($_POST['type']);

   $existe= $bdd->prepare('SELECT * FROM promo WHERE type= ?');
   $existe->execute(array($type));
   $res_existe = $existe->fetch();

   if (!empty($res_existe['code'])) {

     $reponse =  'VOUS AVEZ UN CODE PROMO DEJA  ACTIF, VEILLEZ SUPPRIMER ET REESSAYER.';
     header("location:promo.php?aff_reponse_fausse=".$reponse);
   }
   else{

    $req = $bdd->prepare('UPDATE popup SET etat= :etat, infos=:infos WHERE id=1 ');
    $req->execute(array(
        'etat' => $etat,
        'infos' => $infos
    )); 

    $req = $bdd->prepare('INSERT INTO promo (code, valeur, utiliser, type, article, dateposte) VALUES (:code, :valeur, :utiliser, :type, :article, NOW() ) ');
        $req->execute(array(
             'code' => $promo,
             'valeur' => $valeur,
             'utiliser' =>0,
             'type' =>$type,
             'article' =>'none'
     )); 


   }



   $reponse =  'BANNER ACTIF';
   header("location:newletter_page.php?aff_reponse=".$reponse);
        
}
else{
  $reponse =  'REMPLISSEZ TOUS LES CHAMPS DU FORMULAIRE SVP.';
  header("location:newletter_page.php?aff_reponse_fausse=".$reponse);
}

?>