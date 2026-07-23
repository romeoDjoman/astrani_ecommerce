import { createFileRoute, Link } from '@tanstack/react-router';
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

const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";

import { FlashPromo } from '@/components/FlashPromo';
import { useConfigStore } from '@/store/config';

const getLocalizedText = (text: any, lang: string) => {
  if (!text) return '';
  if (typeof text === 'string') return text;
  return text[lang] || text['fr'] || Object.values(text)[0] || '';
};

function PromotionsIndex() {
  const { language } = useConfigStore();
  const { data: promotions, isLoading } = useQuery<Promotion[]>({
    queryKey: ['promotions'],
    queryFn: async () => {
      const res = await fetch(`${API_URL}/promotions`);
      if (!res.ok) throw new Error('Failed to fetch promotions');
      return res.json();
    },
  });

  return (
    <div className="min-h-screen bg-background text-foreground pt-32 pb-24 px-6 md:px-10">
      <div className="mx-auto max-w-[1400px] mb-12">
        <FlashPromo />
      </div>
      <div className="mx-auto max-w-[1200px]">
        <div className="text-center mb-16 md:mb-24">
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">Offres & Événements</p>
          <h1 className="font-serif text-5xl md:text-6xl lg:text-7xl leading-tight">
            Promotions <em className="text-accent">Astrani</em>
          </h1>
        </div>

        {isLoading ? (
          <div className="flex justify-center items-center h-64">
            <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-accent"></div>
          </div>
        ) : promotions && promotions.length > 0 ? (
          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-10">
            {promotions.map((promo) => (
              <div key={promo.id} className={`group relative bg-secondary/30 overflow-hidden ${!promo.is_active ? 'opacity-60' : ''}`}>
                {promo.image_url ? (
                  <div className="aspect-[4/3] overflow-hidden">
                    <img 
                      src={`${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${promo.image_url}`} 
                      alt={promo.title}
                      className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />
                  </div>
                ) : (
                  <div className="aspect-[4/3] bg-primary/10 flex items-center justify-center">
                    <span className="font-serif text-2xl text-muted-foreground">Astrani</span>
                  </div>
                )}
                
                <div className="p-8">
                  <div className="flex items-center gap-2 text-xs text-muted-foreground uppercase tracking-widest mb-4">
                    <Calendar size={14} />
                    <span>
                      {promo.start_date ? format(new Date(promo.start_date), 'dd MMM yyyy', { locale: fr }) : 'En cours'}
                    </span>
                    {!promo.is_active && (
                      <span className="bg-foreground/10 text-foreground px-2 py-1 ml-auto">Terminée</span>
                    )}
                  </div>
                  
                  <h2 className="font-serif text-2xl mb-4 line-clamp-2">{getLocalizedText(promo.title, language)}</h2>
                  
                  <Link 
                    to={`/promotions/${promo.slug}`}
                    className="inline-flex items-center gap-2 text-sm uppercase tracking-widest hover:text-accent transition-colors"
                  >
                    Découvrir <ArrowRight size={16} />
                  </Link>
                </div>
              </div>
            ))}
          </div>
        ) : (
          <div className="text-center py-24 bg-secondary/30">
            <p className="font-serif text-2xl text-muted-foreground">Aucune promotion pour le moment.</p>
          </div>
        )}
      </div>
    </div>
  );
}
