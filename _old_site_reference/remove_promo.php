<?php
// /remove_promo.php (même dossier que shopping-cart.php)
session_start();

// Supprimer les variables de session liées au promo
unset($_SESSION['promo_code']);
unset($_SESSION['discount_amount']);

$_SESSION['success_message'] = "Code promo retiré.";

// Rediriger vers la page panier
header("Location: shopping-cart.php?promo_status=removed");
exit;
?>