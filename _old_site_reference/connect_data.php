<?PHP 
try  
{  
  $pdo_option[PDO::ATTR_ERRMODE] = PDO::ERRMODE_EXCEPTION;
  $bdd = new PDO('mysql:host=localhost;dbname=astranig_bdd','astranig_user','VZGx#xJ9^QdN',$pdo_option);
  // $bdd = new PDO('mysql:host=localhost;dbname=astrani_vente','root','',$pdo_option);
} 
catch (Exception $e){ 
  die('Erreur : ' . $e->getMessage());
} 

?>