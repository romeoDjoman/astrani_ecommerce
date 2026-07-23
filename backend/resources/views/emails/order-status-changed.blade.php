<!DOCTYPE html>
<html>
<head>
    <title>Mise à jour de votre commande</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">
    <div style="background-color: #ffffff; padding: 30px; border-radius: 8px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #333333; text-align: center; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 30px;">Astrani</h2>
        
        <p style="font-size: 14px; color: #555555;">Bonjour {{ $order->billing_prenom ?? $order->billing_name }},</p>
        
        <p style="font-size: 14px; color: #555555; line-height: 1.6;">
            Nous vous informons que le statut de votre commande <strong>#{{ $order->id }}</strong> a été mis à jour. 
        </p>
        
        <div style="background-color: #f3f4f6; padding: 20px; border-radius: 6px; text-align: center; margin: 30px 0;">
            <p style="font-size: 12px; text-transform: uppercase; letter-spacing: 0.1em; color: #888888; margin-bottom: 5px;">Nouveau statut</p>
            <p style="font-size: 20px; font-weight: bold; color: #111111; margin: 0;">{{ $order->status->getLabel() }}</p>
        </div>

        @if($order->status === \App\Enums\OrderStatus::Shipped && $order->tracking_url)
            <div style="text-align: center; margin: 30px 0;">
                <p style="font-size: 14px; color: #555555; margin-bottom: 15px;">Vous pouvez suivre l'acheminement de votre colis en cliquant sur le lien ci-dessous :</p>
                <a href="{{ $order->tracking_url }}" style="background-color: #000000; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 4px; text-transform: uppercase; font-size: 12px; letter-spacing: 0.2em;">Suivre ma livraison</a>
            </div>
        @endif

        <p style="font-size: 14px; color: #555555; line-height: 1.6;">Si vous avez la moindre question, n'hésitez pas à nous contacter en répondant à cet e-mail.</p>
        
        <hr style="border: 0; border-top: 1px solid #eeeeee; margin: 30px 0;">
        <p style="font-size: 12px; color: #999999; text-align: center;">L'équipe Astrani</p>
    </div>
</body>
</html>
