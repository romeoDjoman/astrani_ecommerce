import { createFileRoute } from '@tanstack/react-router';
import { LegalPage } from '../components/LegalPage';

export const Route = createFileRoute('/guide-des-tailles')({
  component: () => <LegalPage slug="guide-des-tailles" />,
});
