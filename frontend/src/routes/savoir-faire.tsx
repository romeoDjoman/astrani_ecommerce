import { createFileRoute } from '@tanstack/react-router';
import { useEffect } from 'react';
import { useConfigStore } from '@/store/config';
import { LaMarque } from './la-marque';

export const Route = createFileRoute('/savoir-faire')({
  component: SavoirFairePage,
});

function SavoirFairePage() {
  const language = useConfigStore((state) => state.language);
  useEffect(() => {
    document.title = language === 'en' ? "Astrani | Craftsmanship" : "Astrani | Savoir-Faire";
  }, [language]);

  return <LaMarque />;
}
