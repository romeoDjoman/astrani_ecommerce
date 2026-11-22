<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue chez Astrani</title>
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
                                Bienvenue dans notre Maison, {{ $user->firstname }}.
                            </h2>
                            <p style="margin: 0 0 16px; font-size: 14px; line-height: 1.65; color: #4A3E39;">
                                Votre compte est désormais pleinement activé. Nous sommes honorés de vous compter parmi nos clients et membres privilégiés.
                            </p>
                            <p style="margin: 0 0 24px; font-size: 14px; line-height: 1.65; color: #4A3E39;">
                                Chez Astrani, chaque paire de mocassins, tennis et souliers est confectionnée artisanalement en Côte d'Ivoire dans des cuirs rigoureusement sélectionnés, alliant confort intemporel et élégance contemporaine.
                            </p>

                            <!-- Privileges box -->
                            <div style="background-color: #FAF8F5; border-left: 3px solid #C5A059; padding: 18px 22px; margin: 24px 0;">
                                <p style="margin: 0 0 10px; font-size: 11px; text-transform: uppercase; letter-spacing: 0.2em; color: #231815; font-weight: 600;">
                                    Vos privilèges membres :
                                </p>
                                <ul style="margin: 0; padding-left: 18px; font-size: 13px; line-height: 1.7; color: #4A3E39;">
                                    <li>Suivi précis de vos commandes et livraisons</li>
                                    <li>Carnet d'adresses et facturation simplifiés</li>
                                    <li>Accès prioritaire à nos nouvelles séries et éditions limitées</li>
                                    <li>Service client et conciergerie dédiés</li>
                                </ul>
                            </div>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 32px 0 28px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $shopUrl ?? env('FRONTEND_URL', 'https://group-astrani.com') . '/collection' }}" target="_blank" style="display: inline-block; background-color: #231815; color: #FAF8F5; text-decoration: none; padding: 15px 34px; font-size: 11px; font-weight: 600; letter-spacing: 0.25em; text-transform: uppercase;">
                                            Découvrir la collection &rarr;
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #7A6F68; font-style: italic;">
                                « Façonné avec passion par nos maîtres artisans pour sublimer votre parcours. »
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background-color: #FAF8F5; padding: 24px 32px; border-top: 1px solid #E8E2D9;">
                            <p style="margin: 0 0 6px; font-size: 11px; letter-spacing: 0.1em; color: #4A3E39; font-weight: 500;">
                                ASTRANI — Chaussures en Cuir Artisanal de Côte d'Ivoire
                            </p>
                            <p style="margin: 0; font-size: 10px; color: #9A8E85;">
                                Besoin d'assistance ? Écrivez-nous à <a href="mailto:contact@group-astrani.com" style="color: #4A3E39; text-decoration: underline;">contact@group-astrani.com</a>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
