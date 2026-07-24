import { createFileRoute, Link } from '@tanstack/react-router';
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
import { API_URL } from '../lib/api';


const getLocalizedText = (text: any, lang: string) => {
  if (!text) return '';
  if (typeof text === 'string') return text;
  return text[lang] || text['fr'] || Object.values(text)[0] || '';
};

function PromotionDetail() {
  const { language } = useConfigStore();
  const { slug } = Route.useParams();

  const { data: promo, isLoading, error } = useQuery<Promotion>({
    queryKey: ['promotion', slug],
    queryFn: async () => {
      const res = await fetch(`${API_URL}/promotions/${slug}`);
      if (!res.ok) throw new Error('Promotion non trouvée');
      return res.json();
    },
  });

  if (isLoading) return <div className="min-h-screen bg-background pt-32 flex justify-center"><div className="animate-spin rounded-full h-8 w-8 border-b-2 border-accent"></div></div>;
  if (error || !promo) return <div className="min-h-screen bg-background pt-32 text-center"><p className="text-2xl font-serif">Promotion introuvable.</p><Link to="/promotions" className="mt-8 inline-block underline">Retour aux promotions</Link></div>;

  return (
    <div className="min-h-screen bg-background text-foreground pt-24 md:pt-32 pb-24 px-6 md:px-10">
      <div className="mx-auto max-w-[1000px]">
        <Link to="/promotions" className="inline-flex items-center gap-2 text-sm uppercase tracking-widest text-muted-foreground hover:text-foreground transition-colors mb-12">
          <ArrowLeft size={16} /> Retour aux promotions
        </Link>

        {!promo.is_active && (
          <div className="bg-red-50 text-red-800 p-4 mb-8 text-center uppercase tracking-widest text-sm font-medium">
            Cette promotion est terminée
          </div>
        )}

        <div className="text-center mb-16">
          <h1 className="font-serif text-4xl md:text-5xl lg:text-6xl leading-tight mb-8">
            {getLocalizedText(promo.title, language)}
          </h1>
          
          <div className="flex flex-wrap justify-center gap-6 text-sm uppercase tracking-widest text-muted-foreground">
            {promo.start_date && (
              <div className="flex items-center gap-2">
                <Calendar size={16} className="text-accent" />
                <span>Du {format(new Date(promo.start_date), 'dd MMMM yyyy', { locale: fr })}</span>
              </div>
            )}
            {promo.end_date && (
              <div className="flex items-center gap-2">
                <Clock size={16} className="text-accent" />
                <span>Au {format(new Date(promo.end_date), 'dd MMMM yyyy', { locale: fr })}</span>
              </div>
            )}
          </div>
        </div>

        {promo.image_url && (
          <div className="mb-16 aspect-video overflow-hidden">
            <img 
              src={`${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${promo.image_url}`} 
              alt={getLocalizedText(promo.title, language)}
              className="w-full h-full object-cover"
            />
          </div>
        )}

        {promo.description && (
          <div 
            className="prose prose-sm md:prose-base lg:prose-lg mx-auto text-foreground/80 leading-relaxed max-w-none prose-headings:font-serif prose-headings:font-normal prose-a:text-accent hover:prose-a:text-foreground prose-strong:font-normal"
            dangerouslySetInnerHTML={{ __html: sanitizeHtml(getLocalizedText(promo.description, language)) }}
          />
        )}
        
        <div className="mt-24 text-center">
            <Link to="/collection" className="inline-block bg-primary text-primary-foreground py-4 px-12 text-xs uppercase tracking-[0.3em] hover:bg-[#4A3320] transition-colors">
                Explorer la collection
            </Link>
        </div>
      </div>
    </div>
  );
}
