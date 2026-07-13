# Changelog - 14 Juillet 2026

Ce document récapitule toutes les modifications apportées lors de la session de développement. Il sert de point de reprise pour poursuivre le développement avec l'IA.

## 🚀 Fonctionnalités Implémentées

### 1. Panier (Shopping Cart) & État Global
- **Zustand Store (`frontend/src/store/cart.ts`)** : Création d'un store global pour gérer l'état du panier (ajout, suppression, quantité totale, prix total) avec persistance locale (`localStorage`).
- **Cart Drawer (`frontend/src/components/CartDrawer.tsx`)** : Ajout d'un panneau latéral permettant de visualiser les articles du panier et leur quantité, ainsi que de déclencher le paiement via le bouton "Commander".
- **Logique Produit (`frontend/src/routes/collection.$slug.tsx`)** : Implémentation du flux `handleAddToCart` avec sélection de pointure et mise à jour de l'état du panier.
- **Résolution de Bugs** : Correction des erreurs de type "Invalid hook call" dues au cache Vite/React, et de l'import dynamique pour la gestion des devises (utilisation du hook `useCurrency()` au lieu d'un export direct).

### 2. Intégration Stripe & Backend (Checkout Flow)
- **SDK Stripe** : Intégration de `stripe/stripe-php` côté backend Laravel.
- **Contrôleur de Paiement (`backend/app/Http/Controllers/CheckoutController.php`)** :
  - Création de session Checkout sécurisée côté serveur pour calculer les prix réels (pour ne jamais faire confiance au prix venant du front).
  - Implémentation d'un Webhook Stripe (`checkout.session.completed`) pour valider définitivement et sécuriser le paiement de la commande en asynchrone.
- **Base de données & Modèles** : Ajout du modèle `OrderItem.php` pour lier les détails de la commande au panier, et mise en place de l'enregistrement de la commande via le webhook.
- **Routes API (`backend/routes/api.php`)** : Création des endpoints `/api/checkout` et `/api/webhooks/stripe` (en excluant ce dernier de la vérification CSRF).
- **Pages de Retour Frontend** : Création de `success.tsx` (redirection après paiement validé) et `cancel.tsx` (redirection si annulé).

### 3. Architecture Git & Monorepo
- **Migration vers un Monorepo** : Restructuration complète de l'espace de travail local.
  - Le frontend React/Vite a été déplacé dans le dossier `/frontend`.
  - Le backend Laravel a été migré dans le dossier `/backend`.
- **Git Flow** : Création de la branche de fonctionnalité (`feature/stripe-checkout`), fusion avec la branche `develop` et push sur GitHub (`origin/develop`) de toute l'infrastructure (le backend Laravel est désormais tracé et hébergé au même endroit que le frontend).

## 🛠️ Prochaines étapes (À continuer)
- Vérifier la configuration des clés d'API (Stripe Secret et Webhook Secret) dans le `.env` de Laravel.
- Connecter le bouton "Commander" de `CartDrawer.tsx` à la route backend `/api/checkout` (appel fetch/axios).
- Gérer l'état du stock et l'expérience utilisateur pendant le chargement du paiement.
- Redémarrer les serveurs (`cd frontend && bun run dev` et le serveur local Laravel dans `backend`) dans la nouvelle structure de monorepo.
