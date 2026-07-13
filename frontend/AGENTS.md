# AGENTS.md — Astrani Frontend

## Project Overview
Vite + TanStack Router + Bun frontend project for Astrani luxury e-commerce.

## Stack
- **Runtime**: Bun
- **Bundler**: Vite
- **Framework**: React + TanStack Router (file-based routing)
- **Styling**: Tailwind CSS
- **Language**: TypeScript

## Commands
```bash
bun install       # install dependencies
bun run dev       # start dev server
bun run build     # production build
bun run lint      # lint codebase
```

## File Structure
- `src/routes/` — file-based routes (TanStack Router)
- `src/components/ui/` — reusable UI components
- `src/hooks/` — custom React hooks
- `src/lib/` — utility functions & helpers
- `src/assets/` — static assets

## Conventions
- All components are typed with TypeScript
- Use named exports
- Co-locate styles with components when needed
