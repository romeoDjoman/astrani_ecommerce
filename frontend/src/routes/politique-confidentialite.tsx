import { createFileRoute } from '@tanstack/react-router';
import { DynamicPage } from '../components/DynamicPage';

export const Route = createFileRoute('/politique-confidentialite')({
  component: () => <DynamicPage slug="politique-confidentialite" />,
});
