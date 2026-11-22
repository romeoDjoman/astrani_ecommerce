<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réinitialisation de votre mot de passe — Astrani</title>
</head>
<body style="margin: 0; padding: 0; background-color: #FAF8F5; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #231815; -webkit-font-smoothing: antialiased;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #FAF8F5; padding: 40px 16px;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 560px; background-color: #FFFFFF; border: 1px solid #E8E2D9; border-radius: 0;">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding: 44px 32px 24px; border-bottom: 1px solid #FAF8F5;">
                            <h1 style="margin: 0; font-family: 'Times New Roman', Times, serif; font-size: 26px; font-weight: normal; letter-spacing: 0.35em; color: #231815; text-transform: uppercase;">A S T R A N I</h1>
                            <p style="margin: 10px 0 0; font-size: 10px; letter-spacing: 0.25em; text-transform: uppercase; color: #C5A059; font-weight: 500;">Maison de Souliers &bull; Côte d'Ivoire</p>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 36px 40px 28px;">
                            <h2 style="margin: 0 0 16px; font-family: 'Times New Roman', Times, serif; font-size: 22px; font-weight: normal; color: #231815; line-height: 1.3;">
                                Réinitialisation de mot de passe
                            </h2>
                            <p style="margin: 0 0 16px; font-size: 14px; line-height: 1.65; color: #4A3E39;">
                                Bonjour {{ $user->firstname }},
                            </p>
                            <p style="margin: 0 0 24px; font-size: 14px; line-height: 1.65; color: #4A3E39;">
                                Une demande de réinitialisation de mot de passe a été initiée pour votre compte client Astrani. Cliquez sur le bouton ci-dessous pour définir un nouveau mot de passe sécurisé :
                            </p>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 28px 0 32px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}" target="_blank" style="display: inline-block; background-color: #231815; color: #FAF8F5; text-decoration: none; padding: 15px 34px; font-size: 11px; font-weight: 600; letter-spacing: 0.25em; text-transform: uppercase;">
                                            Réinitialiser mon mot de passe &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 16px; font-size: 12px; line-height: 1.6; color: #7A6F68;">
                                <em>Ce lien de sécurité est strictement confidentiel et expire dans 60 minutes.</em>
                            </p>
                            <p style="margin: 0 0 28px; font-size: 12px; line-height: 1.6; color: #7A6F68;">
                                Si vous n'avez pas demandé cette réinitialisation, veuillez ignorer ce message : votre mot de passe actuel demeure actif et parfaitement protégé.
                            </p>

                            <!-- Fallback Link -->
                            <div style="border-top: 1px solid #F0ECE4; padding-top: 20px;">
                                <p style="margin: 0 0 8px; font-size: 11px; color: #9A8E85;">
                                    Si le bouton ne fonctionne pas, copiez et collez cette URL dans votre navigateur :
                                </p>
                                <p style="margin: 0; font-size: 11px; word-break: break-all; line-height: 1.4;">
                                    <a href="{{ $resetUrl }}" style="color: #8B5A2B; text-decoration: underline;">{{ $resetUrl }}</a>
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #FAF8F5; padding: 24px 32px; border-top: 1px solid #E8E2D9;">
                            <p style="margin: 0 0 6px; font-size: 11px; letter-spacing: 0.1em; color: #4A3E39; font-weight: 500;">
                                ASTRANI — Maison de Souliers &bull; Abidjan, Côte d'Ivoire
                            </p>
                            <p style="margin: 0; font-size: 10px; color: #9A8E85;">
                                Assistance conciergerie : <a href="mailto:contact@group-astrani.com" style="color: #4A3E39; text-decoration: underline;">contact@group-astrani.com</a>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
