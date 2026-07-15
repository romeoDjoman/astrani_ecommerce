<?php
session_start(); // IMPORTANT: Démarrez la session
// Vérifiez si les données de session existent
if (isset($_SESSION['cinetpay_data'])) {
    $data = $_SESSION['cinetpay_data'];
    // Extraire les données de la session
    $order_id = $data['order_id'];
    $order_total = $data['order_total'];
    $cinetpayCurrency = $data['cinetpayCurrency'];
    $customer_name = $data['customer_name'];
    $customer_surname = $data['customer_surname'];
    $customer_email = $data['customer_email'];
    $customer_phone_number = $data['customer_phone_number'];
    $customer_address = $data['customer_address'];
    $customer_city = $data['customer_city'];
    $customer_country = $data['customer_country'];
    $cinetpayApiKey = $data['cinetpayApiKey'];
    $cinetpaySiteId = $data['cinetpaySiteId'];
    $cinetpayNotifyUrl = $data['cinetpayNotifyUrl'];
    $cinetpayPlatform = $data['cinetpayPlatform'];
    $website_name = $data['website_name'];

    $target_page_success = 'https://monsite.com/AstraniVente/confirmation.php';
    $target_page_error = 'https://monsite.com/AstraniVente/check-out.php';
} else {
    // Gérer l'erreur si les données de session ne sont pas présentes (redirection vers une page d'erreur)
    error_log("cinetpay_redirect.php: Données de session manquantes.");
    header("Location: check-out.php?order_status=session_error"); // ou une autre page d'erreur
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirection CinetPay</title>
    <!-- Bootstrap CSS (si nécessaire) -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- CinetPay CDN -->
    <script src="https://cdn.cinetpay.com/seamless/main.js"></script>
    <script>
        function checkout() {
            CinetPay.setConfig({
                apikey: '1860862136876a7de5144f3.23223845',
                site_id: '105902091',
                notify_url: '<?php echo $cinetpayNotifyUrl; ?>',
                mode: 'PRODUCTION'
            });

            CinetPay.getCheckout({
                transaction_id: "<?php echo 'ASTRANI_' . $order_id . '_' . time(); ?>",
                amount: <?php echo $order_total; ?>,
                currency: 'XOF', // Utilisez la devise appropriée
                channels: 'ALL',
                description: 'Commande #<?php echo $order_id; ?> sur <?php echo $website_name; ?>',
                customer_name:"<?php echo $customer_name; ?>",
                customer_surname:"<?php echo $customer_surname; ?>",
                customer_email: "<?php echo $customer_email; ?>",
                customer_phone_number: "<?php echo $customer_phone_number; ?>",
                customer_address : "<?php echo $customer_address; ?>",
                customer_city: "<?php echo $customer_city; ?>",
                customer_country : "CI",
                customer_state : "CI",
                customer_zip_code : "225",
            });
            CinetPay.waitResponse(function(data) {
                if (data.status == "REFUSED") {
                    if (alert("Votre paiement a échoué")) {
                        window.location.href = '<?php echo $target_page_error . "?order_id=" . $order_id . "&order_status=payment_failed"; ?>';
                    }
                } else if (data.status == "ACCEPTED") {
                    if (alert("Votre paiement a été effectué avec succès")) {
                        window.location.href = '<?php echo $target_page_success . "?order_id=" . $order_id; ?>';
                    }
                }
            });
            CinetPay.onError(function(data) {
                console.log(data);
                alert("Une erreur s'est produite : " + JSON.stringify(data));
                window.location.href = '<?php echo $target_page_error . "?order_id=" . $order_id . "&order_status=payment_error"; ?>';
            });
        }
    </script>
</head>
<body>
    <script> checkout(); </script>
</body>
</html>
<?php
// Optionnel : Vider les données de la session après utilisation (pour éviter les doublons, etc.)
unset($_SESSION['cinetpay_data']);
?>