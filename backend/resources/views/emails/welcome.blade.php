<!DOCTYPE html>
<html>
<head>
    <title>Bienvenue chez Astrani !</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">
    <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #333333; text-align: center;">Bienvenue chez Astrani !</h2>
        <p>Bonjour {{ $user->firstname }},</p>
        <p>Nous sommes ravis de vous compter parmi nos clients.</p>
        <p>Votre compte a été créé avec succès. Vous pouvez désormais vous connecter et profiter de notre collection.</p>
        <div style="text-align: center; margin: 30px 0;">
            @if(!empty($verificationUrl))
                <p>Veuillez vérifier votre adresse e-mail en cliquant sur le bouton ci-dessous :</p>
                <br>
                <a href="{{ $verificationUrl }}" style="background-color: #000000; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 4px; font-weight: bold;">Vérifier mon e-mail</a>
            @else
                <a href="{{ env('FRONTEND_URL', 'http://localhost:3000') }}" style="background-color: #000000; color: #ffffff; padding: 10px 20px; text-decoration: none; border-radius: 4px;">Visiter la boutique</a>
            @endif
        </div>
        <p>Merci,</p>
        <p>L'équipe Astrani</p>
    </div>
</body>
</html>
