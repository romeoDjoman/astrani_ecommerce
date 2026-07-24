<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Votre panier vous attend - ASTRANI</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h1 style="color: #000; letter-spacing: 2px;">ASTRANI</h1>
    </div>

    <p>Bonjour {{ $order->billing_prenom ?? 'Cher client' }},</p>

    <p>Nous avons remarqué que vous n'avez pas finalisé votre commande n° {{ $order->id }}. Vos articles de luxe vous attendent toujours !</p>

    <p>S'il s'agit d'un oubli ou si vous avez rencontré des difficultés lors du paiement, vous pouvez reprendre votre commande là où vous l'avez laissée :</p>

    <div style="text-align: center; margin: 40px 0;">
        <a href="{{ $checkoutUrl }}" style="background-color: #000; color: #fff; text-decoration: none; padding: 15px 30px; font-weight: bold; letter-spacing: 1px; display: inline-block;">
            FINALISER MA COMMANDE
        </a>
    </div>

    <p>Si vous avez des questions concernant ces articles ou besoin d'aide pour choisir votre taille, n'hésitez pas à répondre à cet email. Notre équipe d'experts se tient à votre entière disposition.</p>

    <p>À très bientôt,<br>L'équipe ASTRANI</p>
    
    <hr style="border: 0; border-top: 1px solid #eee; margin-top: 40px; margin-bottom: 20px;">
    
    <div style="text-align: center; font-size: 12px; color: #999;">
        <p>ASTRANI Paris - L'élégance à chaque pas</p>
    </div>
</body>
</html>
