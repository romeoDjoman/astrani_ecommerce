import { createFileRoute } from '@tanstack/react-router';
import { DynamicPage } from '../components/DynamicPage';

export const Route = createFileRoute('/cookies')({
  component: () => <DynamicPage slug="cookies" />,
});
