import { createFileRoute } from '@tanstack/react-router';
import { useEffect, useRef } from 'react';
import { useQuery } from '@tanstack/react-query';
import { FadeIn } from '@/components/FadeIn';
import heroImgDefault from '@/assets/brand/hero-savoir-faire.jpg';
import philosophieImgDefault from '@/assets/brand/philosophie-craft.jpg';
import visionImgDefault from '@/assets/brand/vision-craft.jpg';
import histoireImgDefault from '@/assets/brand/histoire-craft.jpg';
import { ArrowDown } from 'lucide-react';
import { sanitizeHtml } from '@/lib/sanitize';
import { apiFetch } from '@/lib/api';
import { useConfigStore } from '@/store/config';
import { useTranslation } from 'react-i18next';

export const Route = createFileRoute('/la-marque')({
  component: LaMarque,
});

const fetchBrandSettings = async () => {
  const res = await apiFetch(`/settings/brand`);
  if (!res.ok) throw new Error('Failed to fetch brand settings');
  return res.json();
};

export function LaMarque() {
  const { t } = useTranslation();
  const language = useConfigStore((state) => state.language);

  useEffect(() => {
    document.title = language === 'en' ? "Astrani | The House" : "Astrani | La Marque";
  }, [language]);

  const { data: settings, isLoading } = useQuery({
    queryKey: ['brandSettings', language],
    queryFn: fetchBrandSettings,
  });

  const blocks = settings?.content_blocks || [];

  if (isLoading) {
    return (
      <div className="min-h-screen bg-cream flex justify-center items-center">
        <div className="animate-spin rounded-none h-8 w-8 border-b-2 border-cognac"></div>
      </div>
    );
  }

  // Find the hero block
  const heroBlock = blocks.find((b: any) => b.type === 'hero')?.data;
  const contentBlocks = blocks.filter((b: any) => b.type !== 'hero');

  const resolveBrandImage = (url: string | null | undefined, fallback: string) => {
    if (!url || url.includes('null')) return fallback;
    if (url.includes('hero-savoir-faire')) return heroImgDefault;
    if (url.includes('philosophie')) return philosophieImgDefault;
    if (url.includes('vision')) return visionImgDefault;
    if (url.includes('histoire')) return histoireImgDefault;
    if (url.startsWith('http://') || url.startsWith('https://')) return url;
    return `${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${url}`;
  };

  const defaultEditorialImages = [philosophieImgDefault, visionImgDefault, histoireImgDefault];
  const defaultSubtitles = [
    language === 'en' ? 'Our Philosophy' : 'Notre Philosophie',
    language === 'en' ? 'Our Commitment' : 'Notre Engagement',
    language === 'en' ? 'The Origins' : 'Les Origines',
  ];
  let textImageCount = 0;

  return (
    <div className="min-h-screen bg-cream text-espresso">
      
      {/* HERO SECTION */}
      {heroBlock && (
        <section className="relative w-full h-screen flex items-center justify-center overflow-hidden">
          {/* Subtle slow zoom animation on the image */}
          <div className="absolute inset-0 animate-[kenburns_20s_ease-out_forwards]">
            <img 
              src={resolveBrandImage(heroBlock.image_url, heroImgDefault)} 
              alt="La Marque Astrani" 
              className="w-full h-full object-cover opacity-90"
            />
          </div>
          {/* Refined gradient overlay for depth */}
          <div className="absolute inset-0 bg-gradient-to-b from-black/20 via-black/40 to-background/90" />
          
          <div className="relative z-10 text-center px-6 mt-16 max-w-4xl mx-auto flex flex-col items-center">
            <FadeIn direction="up" delay={0.2}>
              <div className="flex items-center gap-4 justify-center mb-8">
                <span className="w-12 h-px bg-white/40"></span>
                <p className="text-xs md:text-sm uppercase tracking-[0.4em] text-white/80">
                  {heroBlock.subtitle || (language === 'en' ? 'The House' : 'La Maison')}
                </p>
                <span className="w-12 h-px bg-white/40"></span>
              </div>
            </FadeIn>
            <FadeIn direction="up" delay={0.4}>
              <h1 
                className="font-serif text-5xl md:text-7xl lg:text-[6rem] text-white leading-[1.1] tracking-tight"
                dangerouslySetInnerHTML={{ __html: sanitizeHtml(heroBlock.title) }}
              />
            </FadeIn>
          </div>

          {/* Scroll Down Action Button */}
          <button 
            type="button"
            onClick={() => window.scrollTo({ top: window.innerHeight * 0.9, behavior: 'smooth' })}
            className="absolute bottom-8 left-1/2 -translate-x-1/2 flex items-center gap-3 bg-espresso/80 hover:bg-espresso text-cream px-6 py-3 border border-cream/20 backdrop-blur-md transition-all duration-300 group shadow-lg cursor-pointer"
          >
            <span className="text-[11px] uppercase tracking-[0.25em] font-medium">{t('brand.discover', 'Découvrir la Maison')}</span>
            <ArrowDown className="w-3.5 h-3.5 text-accent transition-transform group-hover:translate-y-0.5" />
          </button>
        </section>
      )}

      {/* EDITORIAL CONTENT */}
      <main className="w-full overflow-hidden">
        {contentBlocks.map((block: any, index: number) => {
          
          // ----------------------------------------------------------------
          // TYPE : TEXTE & IMAGE
          // ----------------------------------------------------------------
          if (block.type === 'text_image') {
            const { image_position, subtitle, title, content, quote, image_url } = block.data;
            const currentIdx = textImageCount++;
            const isRight = image_position === 'right';
            const displaySubtitle = subtitle || defaultSubtitles[currentIdx % defaultSubtitles.length];
            const displayImage = resolveBrandImage(image_url, defaultEditorialImages[currentIdx % defaultEditorialImages.length]);
            
            return (
              <section key={index} className="py-24 md:py-32 lg:py-40 relative">
                {/* Decorative subtle background line */}
                <div className="absolute top-0 left-1/2 -translate-x-1/2 w-px h-16 md:h-24 bg-border/40"></div>
                
                <div className="max-w-[1400px] mx-auto px-6 md:px-12 grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">
                  
                  {/* TEXT BLOCK */}
                  <div className={`lg:col-span-5 flex flex-col justify-center ${isRight ? 'lg:order-1' : 'lg:order-3 lg:col-start-8'}`}>
                    <FadeIn direction={isRight ? "right" : "left"}>
                      {displaySubtitle && (
                        <div className="flex items-center gap-4 mb-6">
                          <span className="w-8 h-px bg-cognac"></span>
                          <p className="text-[10px] uppercase tracking-[0.3em] text-cognac font-medium">{displaySubtitle}</p>
                        </div>
                      )}
                      
                      <h2 
                        className="font-serif text-4xl md:text-5xl lg:text-6xl mb-10 leading-[1.15] text-espresso"
                        dangerouslySetInnerHTML={{ __html: sanitizeHtml(title) }}
                      />
                      
                      <div 
                        className="prose prose-base text-espresso/90 prose-p:leading-[1.8] prose-p:font-normal"
                        dangerouslySetInnerHTML={{ __html: sanitizeHtml(content) }}
                      />
                      
                      {quote && (
                        <blockquote className="mt-12 relative">
                          <span className="absolute -top-4 -left-4 text-6xl text-cognac/20 font-serif leading-none">"</span>
                          <p className="relative z-10 italic font-serif text-xl md:text-2xl text-espresso leading-relaxed">
                            {quote}
                          </p>
                        </blockquote>
                      )}
                    </FadeIn>
                  </div>

                  {/* SPACING COLUMN FOR GRID */}
                  {!isRight && <div className="hidden lg:block lg:col-span-1 lg:order-2"></div>}
                  {isRight && <div className="hidden lg:block lg:col-span-1 lg:order-2"></div>}

                  {/* IMAGE BLOCK */}
                  <div className={`lg:col-span-6 relative ${isRight ? 'lg:order-3' : 'lg:order-1'}`}>
                    <FadeIn direction={isRight ? "left" : "right"}>
                      <div className="relative aspect-[3/4] md:aspect-[4/5] overflow-hidden group">
                        <div className="absolute inset-0 bg-espresso/5 transition-opacity duration-500 group-hover:opacity-0 z-10"></div>
                        <img 
                          src={displayImage} 
                          alt={title ? title.replace(/(<([^>]+)>)/gi, "") : "Astrani Savoir-Faire"} 
                          className="w-full h-full object-cover transition-transform duration-[1.5s] ease-out group-hover:scale-105"
                        />
                      </div>
                      {/* Decorative accent element */}
                      <div className={`absolute -bottom-6 ${isRight ? '-left-6' : '-right-6'} w-32 h-32 border border-cognac/20 -z-10`}></div>
                    </FadeIn>
                  </div>
                </div>
              </section>
            );
          }

          // ----------------------------------------------------------------
          // TYPE : VALEURS
          // ----------------------------------------------------------------
          if (block.type === 'values') {
            const { items } = block.data;
            return (
              <section key={index} className="py-24 md:py-32 bg-bone relative border-y border-espresso/10">
                <div className="max-w-[1400px] mx-auto px-6 md:px-12">
                  <FadeIn direction="up">
                    <div className="flex items-center gap-4 mb-16 justify-center">
                      <span className="w-12 h-px bg-cognac/50"></span>
                      <p className="text-[10px] uppercase tracking-[0.3em] text-cognac font-medium">{t('brand.values', 'Nos Valeurs')}</p>
                      <span className="w-12 h-px bg-cognac/50"></span>
                    </div>
                  </FadeIn>
                  
                  {/* Horizontal sleek scroller */}
                  <div className="flex overflow-x-auto gap-12 pb-12 snap-x snap-mandatory scrollbar-hide -mx-6 px-6 md:mx-0 md:px-0">
                    {items.map((item: any, i: number) => (
                      <FadeIn key={i} direction="up" delay={i * 0.1} className="shrink-0 snap-center">
                        <div className="w-[85vw] max-w-[450px] relative">
                          <span className="text-8xl font-serif absolute -top-8 -left-4 text-cognac/20 pointer-events-none select-none">
                            {String(i + 1).padStart(2, '0')}
                          </span>
                          <div className="pl-8 border-l border-cognac/20 pt-4">
                            <p className="text-lg md:text-xl leading-relaxed text-espresso font-normal font-serif italic">
                              "{item.text}"
                            </p>
                          </div>
                        </div>
                      </FadeIn>
                    ))}
                  </div>
                </div>
              </section>
            );
          }

          return null;
        })}
      </main>

      {/* Global CSS for custom animations (Ken Burns effect) */}
      <style dangerouslySetInnerHTML={{ __html: `
        @keyframes kenburns {
          0% { transform: scale(1); }
          100% { transform: scale(1.05); }
        }
        .writing-vertical-rl {
          writing-mode: vertical-rl;
        }
      `}} />
    </div>
  );
}
