<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Confirmation de Commande</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">

    @php
        $lang = $order->locale ?? 'fr';
        $t = [
            'fr' => [
                'hello' => 'Bonjour',
                'thanks' => 'Nous vous remercions pour votre achat sur Astrani. Votre commande',
                'recorded' => 'a bien été enregistrée et son statut est actuellement :',
                'attached' => 'Vous trouverez ci-joint la facture correspondant à votre commande au format PDF.',
                'shipping' => 'Détails de la livraison',
                'track' => 'Vous pouvez suivre l\'état de votre commande à tout moment en vous connectant à votre compte client sur notre site.',
                'team' => 'L\'équipe Astrani',
            ],
            'en' => [
                'hello' => 'Hello',
                'thanks' => 'Thank you for your purchase at Astrani. Your order',
                'recorded' => 'has been recorded and its status is currently:',
                'attached' => 'Please find attached the PDF invoice for your order.',
                'shipping' => 'Shipping Details',
                'track' => 'You can track the status of your order at any time by logging into your customer account on our site.',
                'team' => 'The Astrani Team',
            ]
        ];
        $trans = $t[$lang] ?? $t['fr'];
    @endphp

    <div style="text-align: center; margin-bottom: 30px;">
        <h1 style="font-family: serif; letter-spacing: 2px; margin: 0;">ASTRANI</h1>
        <p style="color: #777; margin: 5px 0;">Maison de Souliers &bull; Côte d'Ivoire</p>
    </div>

    <p>{{ $trans['hello'] }} <strong>{{ $order->billing_prenom }}</strong>,</p>

    <p>{{ $trans['thanks'] }} <strong>#{{ $order->tracking_number ?? $order->id }}</strong> {{ $trans['recorded'] }} <strong>{{ strtoupper($order->order_status) }}</strong>.</p>

    <p>{{ $trans['attached'] }}</p>

    <div style="background-color: #f9f9f9; padding: 15px; border-radius: 5px; margin: 20px 0;">
        <h3 style="margin-top: 0;">{{ $trans['shipping'] }}</h3>
        <p style="margin-bottom: 0;">
            @php
                try {
                    $addr = json_decode($order->shipping_address, true);
                    echo ($addr['line1'] ?? '') . "<br>";
                    if(!empty($addr['line2'])) echo $addr['line2'] . "<br>";
                    echo ($addr['postal_code'] ?? '') . " " . ($addr['city'] ?? '') . "<br>";
                    echo $addr['country'] ?? '';
                } catch (\Exception $e) {
                    echo nl2br(e($order->shipping_address));
                }
            @endphp
        </p>
    </div>

    <p>{{ $trans['track'] }}</p>

    <div style="text-align: center; margin-top: 40px; border-top: 1px solid #eee; padding-top: 20px; font-size: 12px; color: #777;">
        <p>{{ $trans['team'] }}</p>
        <p>Contact: contact@group-astrani.com</p>
    </div>

</body>
</html>
