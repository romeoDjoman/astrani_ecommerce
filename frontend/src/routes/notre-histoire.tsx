import { createFileRoute } from '@tanstack/react-router';
import { LegalPage } from '../components/LegalPage';

export const Route = createFileRoute('/notre-histoire')({
  component: () => <LegalPage slug="notre-histoire" />,
});
