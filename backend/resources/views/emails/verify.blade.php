<!DOCTYPE html>
<html>
<head>
    <title>Vérifiez votre adresse e-mail - Astrani</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px;">
    <div style="background-color: #ffffff; padding: 20px; border-radius: 8px; max-width: 600px; margin: 0 auto; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h2 style="color: #333333; text-align: center; text-transform: uppercase; letter-spacing: 0.1em;">Astrani</h2>
        <p>Bonjour {{ $user->firstname }},</p>
        <p>Merci de vous être inscrit(e) sur Astrani. Veuillez cliquer sur le bouton ci-dessous pour vérifier votre adresse e-mail et activer votre compte.</p>
        <div style="text-align: center; margin: 30px 0;">
            <a href="{{ $url }}" style="background-color: #000000; color: #ffffff; padding: 12px 25px; text-decoration: none; border-radius: 4px; text-transform: uppercase; font-size: 12px; letter-spacing: 0.2em;">Vérifier mon e-mail</a>
        </div>
        <p>Si vous n'avez pas créé de compte, aucune action supplémentaire n'est requise.</p>
        <hr style="border: 0; border-top: 1px solid #eeeeee; margin: 20px 0;">
        <p style="font-size: 11px; color: #999999; word-break: break-all;">
            Si le bouton ne fonctionne pas, copiez-collez l'URL suivante dans votre navigateur :<br>
            <a href="{{ $url }}" style="color: #666666;">{{ $url }}</a>
        </p>
        <p>L'équipe Astrani</p>
    </div>
</body>
</html>
