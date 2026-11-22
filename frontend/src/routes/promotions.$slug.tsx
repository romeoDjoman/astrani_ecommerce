import { createFileRoute, Link } from '@tanstack/react-router';
import { useEffect } from 'react';
import { useQuery } from '@tanstack/react-query';
import { format } from 'date-fns';
import { fr } from 'date-fns/locale';
import { ArrowLeft, Calendar, Clock } from 'lucide-react';
import { sanitizeHtml } from '@/lib/sanitize';

export const Route = createFileRoute('/promotions/$slug')({
  component: PromotionDetail,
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

import { useConfigStore } from '@/store/config';
import { apiFetch } from '../lib/api';


const getLocalizedText = (text: any, lang: string) => {
  if (!text) return '';
  if (typeof text === 'string') return text;
  return text[lang] || text['fr'] || Object.values(text)[0] || '';
};

function PromotionDetail() {
  const { language } = useConfigStore();
  const { slug } = Route.useParams();

  const { data: promo, isLoading, error } = useQuery<Promotion>({
    queryKey: ['promotion', slug, language],
    queryFn: async () => {
      const res = await apiFetch(`/promotions/${slug}`);
      if (!res.ok) throw new Error('Promotion non trouvée');
      return res.json();
    },
  });

  useEffect(() => {
    if (promo?.title) {
      document.title = `Astrani | ${getLocalizedText(promo.title, language)}`;
    } else {
      document.title = language === 'en' ? "Astrani | Special Offer" : "Astrani | Offre Privilège";
    }
  }, [promo?.title, language]);

  if (isLoading) return <div className="min-h-screen bg-cream pt-32 flex justify-center text-espresso"><div className="animate-spin rounded-none h-8 w-8 border-b-2 border-espresso"></div></div>;
  if (error || !promo) return <div className="min-h-screen bg-cream pt-32 text-center text-espresso"><p className="text-2xl font-serif mb-6">Promotion introuvable.</p><Link to="/promotions" className="mt-8 inline-block bg-espresso text-cream px-8 py-4 text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-cognac transition-colors rounded-none">Retour aux promotions</Link></div>;

  return (
    <div className="min-h-screen bg-cream text-espresso pt-24 md:pt-32 pb-24 px-6 md:px-10">
      <div className="mx-auto max-w-[1000px]">
        <Link to="/promotions" className="inline-flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] font-medium text-espresso/60 hover:text-espresso transition-colors mb-12">
          <ArrowLeft size={14} /> Retour aux promotions
        </Link>

        {!promo.is_active && (
          <div className="bg-red-50 text-red-800 p-4 mb-8 text-center uppercase tracking-widest text-[10px] font-medium border border-red-200">
            Cette promotion est terminée
          </div>
        )}

        <div className="text-center mb-16">
          <h1 className="font-serif text-4xl md:text-5xl lg:text-6xl leading-tight mb-8 text-espresso">
            {getLocalizedText(promo.title, language)}
          </h1>
          
          <div className="flex flex-wrap justify-center gap-6 text-[10px] uppercase tracking-[0.2em] font-medium text-espresso/60">
            {promo.start_date && (
              <div className="flex items-center gap-2">
                <Calendar size={14} className="text-cognac" />
                <span>Du {format(new Date(promo.start_date), 'dd MMMM yyyy', { locale: fr })}</span>
              </div>
            )}
            {promo.end_date && (
              <div className="flex items-center gap-2">
                <Clock size={14} className="text-cognac" />
                <span>Au {format(new Date(promo.end_date), 'dd MMMM yyyy', { locale: fr })}</span>
              </div>
            )}
          </div>
        </div>

        {promo.image_url && (
          <div className="mb-16 aspect-video overflow-hidden border border-espresso/10 rounded-none bg-background/50 p-2">
            <img 
              src={`${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${promo.image_url}`} 
              alt={getLocalizedText(promo.title, language)}
              className="w-full h-full object-cover"
            />
          </div>
        )}

        {promo.description && (
          <div className="bg-background/50 border border-espresso/10 p-8 md:p-12">
            <div 
              className="prose prose-sm md:prose-base lg:prose-lg mx-auto text-espresso/80 leading-relaxed max-w-none prose-headings:font-serif prose-headings:text-espresso prose-headings:font-normal prose-a:text-cognac hover:prose-a:text-espresso prose-strong:font-medium prose-strong:text-espresso prose-p:mb-6 prose-p:text-sm prose-p:leading-loose"
              dangerouslySetInnerHTML={{ __html: sanitizeHtml(getLocalizedText(promo.description, language)) }}
            />
          </div>
        )}
        
        <div className="mt-24 text-center">
            <Link to="/collection" className="inline-block bg-espresso text-cream py-4 px-12 text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-cognac transition-colors rounded-none">
                Explorer la collection
            </Link>
        </div>
      </div>
    </div>
  );
}
