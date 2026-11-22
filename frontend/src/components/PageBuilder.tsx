import { Link } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { FadeIn } from "@/components/FadeIn";
import { useQuery } from "@tanstack/react-query";
import { apiFetch } from "@/lib/api";
import { useConfigStore } from "@/store/config";
import { Truck, ShieldCheck, Headphones, Star, Heart, CheckCircle, Package, RefreshCcw, ChevronLeft, ChevronRight } from "lucide-react";
import RichTextBlock from "@/components/blocks/RichTextBlock";
import { sanitizeHtml } from "@/lib/sanitize";

// Block Interfaces
interface Block {
  type: string;
  data: any;
}

const IconMap: Record<string, any> = {
  Truck, ShieldCheck, Headphones, Star, Heart, CheckCircle, Package, RefreshCcw,
};

// 1. Hero Block
function HeroBlock({ data }: { data: any }) {
  const slides = data.slides || [];
  const [currentSlideIndex, setCurrentSlideIndex] = useState(0);

  useEffect(() => {
    if (slides.length <= 1) return;
    const interval = setInterval(() => {
      setCurrentSlideIndex((prev) => (prev + 1) % slides.length);
    }, 6000);
    return () => clearInterval(interval);
  }, [slides.length]);

  const nextSlide = () => setCurrentSlideIndex((prev) => (prev + 1) % slides.length);
  const prevSlide = () => setCurrentSlideIndex((prev) => (prev - 1 + slides.length) % slides.length);

  if (!slides.length) return null;

  return (
    <section className="relative min-h-[80vh] w-full overflow-hidden bg-cream">
      {slides.map((slide: any, index: number) => {
        const isActive = index === currentSlideIndex;
        return (
          <div key={`media-${index}`} className={`absolute inset-0 transition-opacity duration-1000 ease-in-out ${isActive ? "opacity-100 z-0" : "opacity-0 -z-10"}`}>
            {slide.media_type === 'video' ? (
              <video src={slide.media} autoPlay loop muted playsInline className="w-full h-full object-cover" />
            ) : (
              <img src={slide.media} alt={slide.subtitle || 'Hero'} className="w-full h-full object-cover" />
            )}
          </div>
        );
      })}

      <div className="absolute inset-0 bg-gradient-to-b from-cream/20 via-cream/10 to-cream/80 z-10" />
      
      {slides.length > 1 && (
        <>
          <div className="absolute z-20 top-1/2 left-2 md:left-6 -translate-y-1/2 cursor-pointer p-2 hover:bg-black/20 rounded-none transition-colors" onClick={prevSlide}>
            <ChevronLeft size={48} strokeWidth={1} className="text-cognac hover:text-cognac/80 transition-colors" />
          </div>
          <div className="absolute z-20 top-1/2 right-2 md:right-6 -translate-y-1/2 cursor-pointer p-2 hover:bg-black/20 rounded-none transition-colors" onClick={nextSlide}>
            <ChevronRight size={48} strokeWidth={1} className="text-cognac hover:text-cognac/80 transition-colors" />
          </div>
        </>
      )}

      <div className="relative z-10 mx-auto flex min-h-[80vh] max-w-[1400px] flex-col justify-end px-12 md:px-20 pb-24 pt-40">
        <div className="relative grid">
          {slides.map((slide: any, index: number) => (
            <div key={`content-${index}`} className={`col-start-1 row-start-1 transition-all duration-1000 ease-in-out ${index === currentSlideIndex ? "opacity-100 translate-y-0 z-10 pointer-events-auto" : "opacity-0 translate-y-4 -z-10 pointer-events-none"}`}>
              {slide.subtitle && <p className="text-xs uppercase tracking-[0.35em] text-espresso/70 mb-6">{slide.subtitle}</p>}
              {slide.title && <h1 className="font-serif text-5xl md:text-7xl lg:text-8xl leading-[0.95] max-w-5xl text-espresso [&>em]:text-cognac [&>em]:italic" dangerouslySetInnerHTML={{ __html: sanitizeHtml(slide.title) }} />}
              <div className="mt-10 flex flex-col md:flex-row items-start md:items-end justify-between gap-6">
                {slide.description && <p className="max-w-md text-base text-espresso/80 leading-relaxed">{slide.description}</p>}
                {slide.cta_label && slide.cta_url && (
                  <Link to={slide.cta_url} className="group inline-flex items-center gap-4 border-b border-espresso/60 pb-2 text-xs uppercase tracking-[0.25em] text-espresso hover:text-cognac hover:border-cognac transition-colors">
                    {slide.cta_label}
                    <span className="transition-transform group-hover:translate-x-2">→</span>
                  </Link>
                )}
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}

// 2. Marquee Block
function MarqueeBlock({ data }: { data: any }) {
  const items = data.items || [];
  if (!items.length) return null;

  const renderItems = () => (
    <div className="flex gap-16 items-center shrink-0 pr-16">
      {items.map((item: any, i: number) => (
        <span key={i} className="flex items-center gap-16">
          <span>{item.text}</span>
          <span className="text-cognac/60">✦</span>
        </span>
      ))}
    </div>
  );

  return (
    <section className="border-y border-espresso/10 bg-cream py-6 overflow-hidden flex w-full">
      <div className="flex w-full overflow-hidden text-[10px] uppercase tracking-[0.3em] text-espresso/70 whitespace-nowrap">
        <div className="animate-[marquee_30s_linear_infinite] flex shrink-0">{renderItems()}</div>
        <div className="animate-[marquee_30s_linear_infinite] flex shrink-0" aria-hidden="true">{renderItems()}</div>
      </div>
    </section>
  );
}

// 3. Flash Promo
function FlashPromoBlock({ data }: { data: any }) {
  return (
    <section className="w-full py-4 md:py-5 px-6" style={{ backgroundColor: data.background_color || 'var(--color-espresso)' }}>
      <div className="mx-auto max-w-[1400px] flex flex-col md:flex-row items-center justify-center gap-3 md:gap-8 text-center md:text-left">
        {data.badge_text && <span className="text-[10px] uppercase tracking-[0.2em] text-cognac font-medium">{data.badge_text}</span>}
        {data.title && <h2 className="font-serif text-lg md:text-xl text-cream/95">{data.title}</h2>}
        {data.button_label && data.button_url && (
          <Link to={data.button_url} className="shrink-0 bg-transparent border border-cream/30 text-cream hover:bg-cream hover:text-espresso transition-colors px-6 py-2 text-[10px] uppercase tracking-[0.2em] rounded-none">
            {data.button_label}
          </Link>
        )}
      </div>
    </section>
  );
}

// 4. Product Grid
function ProductGridBlock({ data }: { data: any }) {
  const limit = data.limit || 4;
  const categorySlug = data.category_slug || '';
  const { formatPrice, language } = useConfigStore();

  const { data: response } = useQuery({
    queryKey: ["products", categorySlug, limit, language],
    queryFn: async () => {
      const url = categorySlug ? `/products?category=${categorySlug}&limit=${limit}` : `/products?limit=${limit}`;
      const res = await apiFetch(url);
      return res.json();
    }
  });

  const products = response?.data || response || [];

  return (
    <section className="w-full py-20 md:py-32 px-6 md:px-10 bg-cream">
      <div className="mx-auto max-w-[1400px]">
        <FadeIn>
          <div className="flex items-end justify-between mb-16 flex-wrap gap-6">
            <div>
              {data.subtitle && <p className="text-[10px] uppercase tracking-[0.35em] text-cognac mb-4 font-medium">{data.subtitle}</p>}
              {data.title && <h2 className="font-serif text-4xl md:text-6xl max-w-3xl leading-[1] text-espresso">{data.title}</h2>}
            </div>
            {data.description && <p className="max-w-md text-espresso/70 leading-relaxed text-sm">{data.description}</p>}
            {data.cta_label && data.cta_url && (
              <Link to={data.cta_url} className="text-[10px] uppercase tracking-[0.25em] border-b border-espresso/40 pb-1 hover:text-cognac hover:border-cognac text-espresso transition-colors">
                {data.cta_label} →
              </Link>
            )}
          </div>
        </FadeIn>

        {products.length > 0 && (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-x-8 gap-y-12">
            {products.slice(0, limit).map((p: any, i: number) => (
              <FadeIn key={p.id} delay={i * 100}>
                <Link to="/collection/$slug" params={{ slug: p.slug }} className="group block">
                  <div className="relative overflow-hidden bg-background aspect-[4/5] mb-6 rounded-none">
                    {p.mainImage ? (
                      <img src={p.mainImage} alt={p.name} className="h-full w-full object-cover transition-transform duration-[1200ms] group-hover:scale-105" />
                    ) : (
                      <div className="h-full w-full bg-cream flex items-center justify-center text-espresso/40 text-[10px] uppercase tracking-widest">Sans image</div>
                    )}
                  </div>
                  <div>
                    <h3 className="font-serif text-xl text-espresso group-hover:text-cognac transition-colors truncate">{p.name}</h3>
                    <p className="text-[10px] uppercase tracking-widest text-espresso/60 mt-1 truncate">{p.tagline}</p>
                    <p className="font-serif text-lg mt-4 text-espresso">{formatPrice(p.price)}</p>
                  </div>
                </Link>
              </FadeIn>
            ))}
          </div>
        )}
      </div>
    </section>
  );
}

// 5. Text Media Split
function TextMediaSplitBlock({ data }: { data: any }) {
  const isRight = data.image_position !== 'left';
  const hasImage = !!data.image;

  return (
    <section className="w-full py-20 md:py-32 px-6 md:px-10 bg-cream">
      <div className={`mx-auto ${hasImage ? 'max-w-[1400px] grid md:grid-cols-2 gap-12 md:gap-24 items-center' : 'max-w-4xl'}`}>
        
        <FadeIn direction="up" delay={200} className={`flex flex-col justify-center ${hasImage && isRight ? 'order-2 md:order-1' : 'order-2'}`}>
          {data.subtitle && <p className={`text-[10px] uppercase tracking-[0.35em] text-cognac font-medium mb-6 ${!hasImage && 'text-center'}`}>{data.subtitle}</p>}
          {data.title && <h2 className={`font-serif text-4xl md:text-5xl leading-[1.05] text-espresso mb-8 ${!hasImage && 'text-center'}`} dangerouslySetInnerHTML={{ __html: sanitizeHtml(data.title) }} />}
          {data.content && <div className={`text-sm leading-relaxed text-espresso/80 mb-8 prose prose-neutral ${!hasImage && 'max-w-none'}`} dangerouslySetInnerHTML={{ __html: sanitizeHtml(data.content) }} />}
          
          {data.quote && (
            <blockquote className="border-l border-cognac pl-6 py-2 my-8 font-serif italic text-2xl text-espresso">
              {data.quote}
            </blockquote>
          )}

          {data.cta_label && data.cta_url && (
            <div>
              <Link to={data.cta_url} className="inline-flex items-center gap-4 border-b border-espresso/40 pb-2 text-[10px] uppercase tracking-[0.25em] text-espresso hover:text-cognac hover:border-cognac transition-colors group">
                {data.cta_label}
                <span className="transition-transform group-hover:translate-x-2">→</span>
              </Link>
            </div>
          )}
        </FadeIn>

        {hasImage && (
          <FadeIn direction="up" className={isRight ? 'order-1 md:order-2' : 'order-1'}>
            <img src={data.image} alt={data.subtitle || "Image"} className="w-full h-[60vh] object-cover" />
          </FadeIn>
        )}

      </div>
    </section>
  );
}

// 6. Quote Block
function QuoteBlock({ data }: { data: any }) {
  return (
    <section className="w-full py-24 md:py-32 px-6 md:px-10 bg-[#F5F5F0]">
      <div className="mx-auto max-w-4xl text-center">
        <FadeIn>
          {data.subtitle && <p className="text-[10px] uppercase tracking-[0.35em] text-cognac font-medium mb-8">{data.subtitle}</p>}
          {data.quote && <blockquote className="font-serif text-3xl md:text-5xl leading-[1.15] italic text-espresso">« {data.quote} »</blockquote>}
          {data.author && <p className="mt-10 text-[10px] uppercase tracking-[0.3em] text-espresso/60">— {data.author}</p>}
        </FadeIn>
      </div>
    </section>
  );
}

// 7. Reassurance
function ReassuranceBlock({ data }: { data: any }) {
  const features = data.features || [];
  if (!features.length) return null;

  return (
    <section className="w-full py-20 md:py-32 px-6 md:px-10 bg-espresso text-cream">
      <div className="mx-auto max-w-[1400px]">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-16 text-center justify-center">
          {features.map((adv: any, i: number) => {
            const Icon = IconMap[adv.icon] || CheckCircle;
            return (
              <FadeIn key={i} delay={i * 150} direction="up" className="flex flex-col items-center">
                <div className="mb-6 h-16 w-16 rounded-none bg-cream/5 flex items-center justify-center text-cognac border border-cream/10">
                  <Icon size={28} strokeWidth={1.5} />
                </div>
                {adv.title && <h3 className="font-serif text-2xl md:text-3xl mb-4 text-cream">{adv.title}</h3>}
                {adv.description && <p className="text-[10px] tracking-widest text-cream/70 uppercase leading-relaxed max-w-xs">{adv.description}</p>}
              </FadeIn>
            );
          })}
        </div>
      </div>
    </section>
  );
}

// 8. Partners Logo Block
function PartnersLogoBlock({ data }: { data: any }) {
  const logos = data.logos || [];
  if (!logos.length) return null;

  return (
    <section className="w-full py-24 md:py-32 px-6 md:px-10 bg-cream border-t border-espresso/10">
      <div className="mx-auto max-w-[1400px]">
        <FadeIn>
          <div className="text-center mb-16">
            {data.subtitle && (
              <p className="text-[10px] uppercase tracking-[0.35em] text-cognac font-medium mb-4">
                {data.subtitle}
              </p>
            )}
            {data.title && (
              <h2 className="font-serif text-4xl md:text-5xl lg:text-6xl font-normal leading-tight text-espresso">
                {data.title}
              </h2>
            )}
          </div>
        </FadeIn>
        
        <div className="flex flex-wrap justify-center items-center gap-12 md:gap-24 mb-16">
          {logos.map((logoItem: any, i: number) => {
            const logoSrc = logoItem.image || logoItem.logo;
            return (
              <FadeIn key={i} delay={i * 100} direction="up">
                <div className="flex flex-col items-center">
                  <img 
                    src={logoSrc} 
                    alt={logoItem.name || "Partenaire"} 
                    className="h-12 md:h-20 w-auto object-contain grayscale hover:grayscale-0 opacity-60 hover:opacity-100 transition-all duration-500 cursor-pointer" 
                  />
                  {logoItem.name && (
                    <span className="text-[10px] uppercase tracking-widest text-espresso/60 mt-3 opacity-0 hover:opacity-100 transition-opacity">
                      {logoItem.name}
                    </span>
                  )}
                </div>
              </FadeIn>
            );
          })}
        </div>

        <FadeIn delay={300} direction="up">
          <div className="text-center">
            <Link 
              to={data.cta_url || "/partenaires"} 
              className="inline-flex items-center gap-3 text-[10px] uppercase tracking-[0.25em] text-espresso hover:text-cognac border-b border-espresso/30 hover:border-cognac pb-1 transition-all duration-300 group"
            >
              {data.cta_label || "Découvrir notre réseau"}
              <span className="transition-transform group-hover:translate-x-1">→</span>
            </Link>
          </div>
        </FadeIn>
      </div>
    </section>
  );
}

// 9. Values List
function ValuesListBlock({ data }: { data: any }) {
  const items = data.items || [];
  if (!items.length) return null;

  return (
    <section className="w-full py-20 px-6 md:px-10 bg-cream">
      <div className="mx-auto max-w-3xl">
        <FadeIn>
          {data.title && <h2 className="font-serif text-4xl mb-10 text-center text-espresso">{data.title}</h2>}
          <ul className="space-y-6">
            {items.map((item: any, i: number) => (
              <li key={i} className="flex gap-4 items-start">
                <span className="text-cognac mt-1">✦</span>
                <p className="text-sm text-espresso/85 leading-relaxed font-sans font-light">{item.text}</p>
              </li>
            ))}
          </ul>
        </FadeIn>
      </div>
    </section>
  );
}

// 10. Rich Text Block (used for legal pages: CGV, Mentions Légales, etc.)


// Main PageBuilder Component
export function PageBuilder({ content }: { content: Block[] }) {
  if (!content || !Array.isArray(content)) {
    return null;
  }

  return (
    <div className="page-builder">
      {content.map((block, index) => {
        switch (block.type) {
          case 'hero':
            return <HeroBlock key={index} data={block.data} />;
          case 'marquee':
            return <MarqueeBlock key={index} data={block.data} />;
          case 'flash_promo':
            return <FlashPromoBlock key={index} data={block.data} />;
          case 'product_grid':
            return <ProductGridBlock key={index} data={block.data} />;
          case 'text_media_split':
            return <TextMediaSplitBlock key={index} data={block.data} />;
          case 'quote_block':
            return <QuoteBlock key={index} data={block.data} />;
          case 'reassurance':
            return <ReassuranceBlock key={index} data={block.data} />;
          case 'partners_logo':
            return <PartnersLogoBlock key={index} data={block.data} />;
          case 'values_list':
            return <ValuesListBlock key={index} data={block.data} />;
          case 'rich_text':
            return <RichTextBlock key={index} data={block.data} />;
          default:
            return <div key={index} className="p-4 border border-red-500 text-red-500">Bloc inconnu: {block.type}</div>;
        }
      })}
    </div>
  );
}
