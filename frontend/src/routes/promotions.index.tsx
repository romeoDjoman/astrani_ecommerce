import { createFileRoute, Link } from '@tanstack/react-router';
import { useEffect } from 'react';
import { useQuery } from '@tanstack/react-query';
import { format } from 'date-fns';
import { fr } from 'date-fns/locale';
import { Calendar, ArrowRight } from 'lucide-react';

export const Route = createFileRoute('/promotions/')({
  component: PromotionsIndex,
});

interface Promotion {
  id: number;
  title: string;
  slug: string;
  image_url: string | null;
  description: string | null;
  start_date: string | null;
  end_date: string | null;
  is_active: boolean;
}

import { FlashPromo } from '@/components/FlashPromo';
import { useConfigStore } from '@/store/config';
import { apiFetch } from '../lib/api';


const getLocalizedText = (text: any, lang: string) => {
  if (!text) return '';
  if (typeof text === 'string') return text;
  return text[lang] || text['fr'] || Object.values(text)[0] || '';
};

function PromotionsIndex() {
  const { language } = useConfigStore();

  useEffect(() => {
    document.title = language === 'en' ? "Astrani | Special Offers" : "Astrani | Offres & Privilèges";
  }, [language]);

  const { data: promotions, isLoading } = useQuery<Promotion[]>({
    queryKey: ['promotions', language],
    queryFn: async () => {
      const res = await apiFetch(`/promotions`);
      if (!res.ok) throw new Error('Failed to fetch promotions');
      return res.json();
    },
  });

  return (
    <div className="min-h-screen bg-cream text-espresso pt-32 pb-24 px-6 md:px-10">
      <div className="mx-auto max-w-[1400px] mb-12">
        <FlashPromo />
      </div>
      <div className="mx-auto max-w-[1200px]">
        <div className="text-center mb-16 md:mb-24">
          <p className="text-[10px] uppercase tracking-[0.35em] text-cognac mb-6 font-medium">Offres & Événements</p>
          <h1 className="font-serif text-5xl md:text-6xl lg:text-7xl leading-tight">
            Promotions <em className="text-cognac font-serif italic">Astrani</em>
          </h1>
        </div>

        {isLoading ? (
          <div className="flex justify-center items-center h-64 text-espresso">
            <div className="animate-spin rounded-none h-8 w-8 border-b-2 border-espresso"></div>
          </div>
        ) : promotions && promotions.length > 0 ? (
          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            {promotions.map((promo) => (
              <div key={promo.id} className={`group relative bg-background/50 border border-espresso/10 overflow-hidden rounded-none ${!promo.is_active ? 'opacity-60' : ''}`}>
                {promo.image_url ? (
                  <div className="aspect-[4/3] overflow-hidden">
                    <img 
                      src={`${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${promo.image_url}`} 
                      alt={promo.title}
                      className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />
                  </div>
                ) : (
                  <div className="aspect-[4/3] bg-espresso/5 flex items-center justify-center">
                    <span className="font-serif text-2xl text-espresso/40">Astrani</span>
                  </div>
                )}
                
                <div className="p-8">
                  <div className="flex items-center gap-2 text-[10px] text-espresso/60 uppercase tracking-[0.2em] font-medium mb-4">
                    <Calendar size={14} />
                    <span>
                      {promo.start_date ? format(new Date(promo.start_date), 'dd MMM yyyy', { locale: fr }) : 'En cours'}
                    </span>
                    {!promo.is_active && (
                      <span className="bg-espresso/5 text-espresso px-2 py-1 ml-auto">Terminée</span>
                    )}
                  </div>
                  
                  <h2 className="font-serif text-2xl mb-6 text-espresso line-clamp-2">{getLocalizedText(promo.title, language)}</h2>
                  
                  <Link 
                    to={`/promotions/${promo.slug}`}
                    className="inline-flex items-center gap-2 text-[10px] font-medium uppercase tracking-[0.3em] text-espresso hover:text-cognac transition-colors"
                  >
                    Découvrir <ArrowRight size={14} />
                  </Link>
                </div>
              </div>
            ))}
          </div>
        ) : (
          <div className="text-center py-24 bg-background/50 border border-espresso/10 rounded-none">
            <p className="font-serif text-2xl text-espresso/60">Aucune promotion pour le moment.</p>
          </div>
        )}
      </div>
    </div>
  );
}
