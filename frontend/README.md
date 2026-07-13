# Maison Vallée - Astrani E-commerce

Maison Vallée est une plateforme e-commerce de luxe spécialisée dans les mocassins faits main en Italie.
Ce projet est construit avec une stack moderne axée sur les performances, le SEO et une expérience utilisateur fluide.

## 🛠 Stack Technique

- **Framework React** : [TanStack Router](https://tanstack.com/router) (file-based routing)
- **Bundler & Build Tool** : [Vite](https://vitejs.dev/)
- **Gestion d'état serveur** : [TanStack Query](https://tanstack.com/query)
- **Styling** : [Tailwind CSS v4](https://tailwindcss.com/)
- **Runtime** : [Bun](https://bun.sh/)
- **Langage** : TypeScript

## 🚀 Démarrage Rapide

Assurez-vous d'avoir [Bun](https://bun.sh/) installé sur votre machine.

```bash
# 1. Installer les dépendances
bun install

# 2. Lancer le serveur de développement
bun run dev
```

L'application sera accessible sur `http://localhost:3000` (ou le port indiqué dans la console si 3000 est occupé).

## 🏗 Structure du Projet

```text
src/
├── assets/         # Images, fonts, et autres fichiers statiques
├── components/     # Composants React réutilisables (UI)
├── hooks/          # Hooks React personnalisés
├── lib/            # Utilitaires, gestion des données (collection.ts), et configuration
├── routes/         # Pages de l'application (TanStack Router file-based routing)
├── main.tsx        # Point d'entrée principal React
├── router.tsx      # Configuration de TanStack Router et QueryClient
└── styles.css      # Fichier CSS global incluant les définitions Tailwind et le design system
```

## 🎨 Design System

Le design system est défini dans `src/styles.css` à l'aide de variables CSS (format OKLCH pour une meilleure gestion des couleurs) et de la directive `@theme` de Tailwind CSS v4.
- Couleurs de base : Cream, Bone, Cognac, Espresso.
- Polices : Cormorant Garamond (Serif), Karla (Sans-serif).

## 🌿 Git Flow

Ce projet utilise le workflow Git Flow standard :
- **`main`** : Branche de production, toujours stable.
- **`develop`** : Branche de développement principal. Les nouvelles fonctionnalités sont intégrées ici.
- **Branches de features** (`feature/nom-de-la-feature`) : Créées à partir de `develop` et mergées dans `develop`.
- **Branches de hotfix** (`hotfix/nom-du-hotfix`) : Créées à partir de `main` et mergées dans `main` et `develop`.

## 📦 Commandes Disponibles

- `bun run dev` : Lance le serveur de développement.
- `bun run build` : Compile le projet pour la production.
- `bun run preview` : Lance un serveur local pour tester la build de production.
- `bun run generate-routes` : Génère manuellement le fichier `routeTree.gen.ts` de TanStack Router.
