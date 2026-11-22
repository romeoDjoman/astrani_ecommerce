import { createFileRoute } from '@tanstack/react-router';
import { LaMarque } from './la-marque';

export const Route = createFileRoute('/savoir-faire')({
  component: LaMarque,
});
