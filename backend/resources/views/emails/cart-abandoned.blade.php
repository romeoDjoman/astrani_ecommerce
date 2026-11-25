<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Votre panier vous attend — Astrani</title>
</head>

<body
    style="font-family: Arial, sans-serif; color: #333; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h1 style="color: #231815; letter-spacing: 3px; font-family: 'Times New Roman', serif;">ASTRANI</h1>
    </div>

    <p>Bonjour {{ $order->billing_prenom ?? 'Cher client' }},</p>

    <p>Nous avons remarqué que vous n'avez pas finalisé votre commande n° {{ $order->id }}. Vos articles d'exception
        vous attendent toujours !</p>

    <p>S'il s'agit d'un oubli ou si vous avez rencontré une difficulté lors du règlement, vous pouvez reprendre votre
        sélection là où vous l'avez laissée :</p>

    <div style="text-align: center; margin: 40px 0;">
        <a href="{{ $checkoutUrl }}"
            style="background-color: #231815; color: #FAF8F5; text-decoration: none; padding: 15px 30px; font-weight: bold; letter-spacing: 1px; display: inline-block;">
            FINALISER MA COMMANDE
        </a>
    </div>

    <p>Si vous avez des questions concernant nos créations ou besoin d'un conseil personnalisé pour choisir votre
        pointure, n'hésitez pas à répondre à cet e-mail. Notre équipe conciergerie se tient à votre entière disposition.
    </p>

    <p>À très bientôt,<br>L'équipe Astrani</p>

    <hr style="border: 0; border-top: 1px solid #eee; margin-top: 40px; margin-bottom: 20px;">

    <div style="text-align: center; font-size: 12px; color: #999;">
        <p>Astrani — Maison de Souliers &bull; Abidjan, Côte d'Ivoire</p>
    </div>
</body>

</html>