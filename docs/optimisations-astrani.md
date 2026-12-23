# Optimisations ASTRANI

## Migration et déploiement

Exécuter la migration avant de déployer le front :

```bash
cd backend
php artisan migrate --force
```

Puis reconstruire les applications :

```bash
cd backend && npm run build
cd frontend && bun run build
```

## Paramètres administrables

Dans l'administration Filament, ouvrir **Paramètres du Site > Réglages généraux**.

- **Fiche produit** : active la livraison offerte, son texte, le guide des tailles et le bouton WhatsApp. Le modèle de message accepte `{product}`, `{reference}`, `{size}`, `{color}`, `{price}` et `{url}`.
- **Commande** : gère la mention de protection des données et son lien.
- **Contact** : gère les sujets proposés par le formulaire et sa mention de protection des données.

Les contenus juridiques restent administrables depuis **Contenus & Pages**. Seules les pages publiées sont exposées publiquement.

## Vérifications effectuées

- `bun run build` dans `frontend`
- `./vendor/bin/phpunit` dans `backend` (10 tests, 24 assertions)
- validation syntaxique PHP et simulation de la migration

## Paiement Mobile Money Jèko

Le checkout propose Jèko en FCFA, avec Wave, Orange Money, MTN, Moov, Djamo et Jèko. Renseigner les variables suivantes dans l'environnement du backend, sans jamais les exposer au frontend :

```dotenv
JEKO_BASE_URL=https://api.jeko.africa
JEKO_API_KEY=
JEKO_API_KEY_ID=
JEKO_STORE_ID=
JEKO_WEBHOOK_SECRET=
```

Dans le dashboard Jèko, créer un seul webhook HTTPS public vers :

```text
https://api.group-astrani.com/api/webhooks/jeko
```

Le secret affiché une seule fois dans le dashboard devient `JEKO_WEBHOOK_SECRET`. Le backend valide `Jeko-Signature` sur le corps brut avec HMAC-SHA256 et ne marque une commande payée qu'après le webhook `TRANSACTION_COMPLETED` reçu avec le statut `success`.

## CinetPay marchand

Le checkout permet aussi de sélectionner **CinetPay**. Configurer les identifiants marchand exclusivement dans l'environnement du backend :

```dotenv
CINETPAY_API_KEY=
CINETPAY_API_PASSWORD=
CINETPAY_SANDBOX=false
```

Configurer le webhook CinetPay vers `https://api.group-astrani.com/api/webhooks/cinetpay`. Ne désactiver le mode sandbox qu'après validation avec les identifiants de production.

## Points fonctionnels existants réutilisés

- Carousel : **Paramètres du Site > Hero Section** (contenu des slides et média).
- Bande promotionnelle : **Paramètres du Site > Promo** (désactivable).
- Catégories, dont « Mixte » : **Catalogue > Catégories**. Créer la catégorie puis lui associer les produits ; elle est proposée dans la navigation front.
