import { createFileRoute } from '@tanstack/react-router';
import { LegalPage } from '../components/LegalPage';

export const Route = createFileRoute('/mentions-legales')({
  component: () => <LegalPage slug="mentions-legales" />,
});
