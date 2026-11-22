import { createFileRoute } from '@tanstack/react-router';
import { LegalPage } from '../components/LegalPage';

export const Route = createFileRoute('/cgu')({
  component: () => <LegalPage slug="cgv" />,
});
