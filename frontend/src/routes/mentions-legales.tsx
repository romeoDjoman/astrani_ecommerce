import { createFileRoute } from '@tanstack/react-router';
import { DynamicPage } from '../components/DynamicPage';

export const Route = createFileRoute('/mentions-legales')({
  component: () => <DynamicPage slug="mentions-legales" />,
});
