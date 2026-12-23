import { createFileRoute } from "@tanstack/react-router";
import { Helmet } from "react-helmet-async";
import { Link } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { useEffect, useState } from "react";
import heroImg from "@/assets/hero-134A0573.jpg";
import heroImg2 from "@/assets/hero-134A0557.jpg";
import heroImg3 from "@/assets/craft.jpg";
import craftImg from "@/assets/craft.jpg";
import { Truck, ShieldCheck, Headphones, Star, Heart, CheckCircle, Package, RefreshCcw, ChevronLeft, ChevronRight } from "lucide-react";
import { FadeIn } from "@/components/FadeIn";
import { FlashPromo } from "@/components/FlashPromo";
import { useTranslation } from "react-i18next";

export const Route = createFileRoute("/")({
  component: Index,
});

function Index() {
  return (
    <div className="bg-background text-foreground">
      <Helmet>
        <title>Astrani | Chaussures &amp; Mocassins en Cuir Artisanal de Côte d'Ivoire</title>
        <meta name="description" content="Découvrez Astrani : mocassins, tennis et souliers d'exception en cuir véritable, fabriqués artisanalement en Côte d'Ivoire." />
      </Helmet>
      <Hero />
      <Marquee />
      <FlashPromo />
      <Collection />
      <Advantages />
      <Craft />
      <Heritage />
    </div>
  );
}

import { useConfigStore } from "@/store/config";

import { apiFetch } from "@/lib/api";

const fetchHeroSettings = async () => {
  const response = await apiFetch(`/settings/hero`);
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
};

function Hero() {
  const { t } = useTranslation();
  const { language } = useConfigStore();
  
  const defaultSlides = [
    {
      type: "image",
      media_url: heroImg,
      subtitle: t('home.hero.subtitle'),
      title: t('home.hero.title'),
      description: t('home.hero.desc'),
      cta_label: t('home.hero.cta'),
      cta_url: "/collection"
    },
    {
      type: "image",
      media_url: heroImg2,
      subtitle: t('home.hero2.subtitle'),
      title: t('home.hero2.title'),
      description: t('home.hero2.desc'),
      cta_label: t('home.hero2.cta'),
      cta_url: "/savoir-faire"
    }
  ];

  const { data: settings, isLoading } = useQuery({
    queryKey: ["heroSettings", language],
    queryFn: fetchHeroSettings,
  });

  const slides = settings?.slides_data && settings.slides_data.length > 0 
    ? settings.slides_data 
    : defaultSlides;

  const [currentSlideIndex, setCurrentSlideIndex] = useState(0);

  useEffect(() => {
    const interval = setInterval(() => {
      setCurrentSlideIndex((prevIndex) => (prevIndex + 1) % slides.length);
    }, 6000); // Change slide every 6 seconds

    return () => clearInterval(interval);
  }, [slides.length]);

  const nextSlide = () => setCurrentSlideIndex((prev) => (prev + 1) % slides.length);
  const prevSlide = () => setCurrentSlideIndex((prev) => (prev - 1 + slides.length) % slides.length);

  return (
    <section className="relative w-full overflow-hidden bg-background flex flex-col md:min-h-screen md:justify-center">
      {/* Visual Slider: on mobile, generous natural height so moccasins are fully visible; on desktop, right side full height */}
      <div className="relative w-full h-[54vh] sm:h-[58vh] md:absolute md:inset-y-0 md:right-0 md:w-[62%] lg:w-[60%] xl:w-[58%] md:h-full overflow-hidden">
        {slides.map((slide: any, index: number) => {
          const isActive = index === currentSlideIndex;
          const defaultHeroList = [heroImg, heroImg2];
          const rawMedia = slide.media_url;
          const isOldOrEmpty = !rawMedia || rawMedia === '' || rawMedia.includes('hero-moccasin') || rawMedia.includes('hero-moccasin2');
          const mediaSrc = isOldOrEmpty
            ? (defaultSlides[index]?.media_url || defaultHeroList[index % defaultHeroList.length] || heroImg)
            : (rawMedia.startsWith('hero/') ? `${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${rawMedia}` : rawMedia);

          return (
            <div 
              key={`media-${index}`} 
              className={`absolute inset-0 transition-opacity duration-1000 ease-in-out ${isActive ? "opacity-100 z-0" : "opacity-0 -z-10"}`}
            >
              {slide.type === 'video' ? (
                <video 
                  src={mediaSrc} 
                  autoPlay 
                  loop 
                  muted 
                  playsInline 
                  className="w-full h-full object-cover object-bottom md:object-[center_70%]" 
                />
              ) : (
                <img
                  src={mediaSrc}
                  alt={`Astrani Hero ${index + 1}`}
                  className="w-full h-full object-cover object-bottom md:object-[center_70%]"
                />
              )}

              {/* Soft feather blend on mobile bottom edge into cream background */}
              <div className="absolute inset-x-0 bottom-0 h-10 bg-gradient-to-t from-background to-transparent md:hidden pointer-events-none" />

              {/* Elegant feather blend on the left edge of the image on desktop */}
              <div className="hidden md:block absolute inset-y-0 left-0 w-24 lg:w-40 bg-gradient-to-r from-background via-background/60 to-transparent pointer-events-none" />
            </div>
          );
        })}
      </div>
      
      {/* Navigation Arrows (Desktop / Tablet) */}
      <div 
        className="absolute z-20 top-1/2 left-2 md:left-6 -translate-y-1/2 cursor-pointer p-2 hover:bg-black/10 rounded-full transition-colors hidden sm:block"
        onClick={prevSlide}
        aria-label="Diapositive précédente"
      >
        <ChevronLeft size={36} strokeWidth={1.5} className="text-espresso/70 hover:text-espresso transition-colors" />
      </div>
      <div 
        className="absolute z-20 top-1/2 right-2 md:right-6 -translate-y-1/2 cursor-pointer p-2 hover:bg-black/10 rounded-full transition-colors hidden sm:block"
        onClick={nextSlide}
        aria-label="Diapositive suivante"
      >
        <ChevronRight size={36} strokeWidth={1.5} className="text-espresso/70 hover:text-espresso transition-colors" />
      </div>

      {/* Content Section: below image on mobile, left column on desktop */}
      <div className="relative z-10 mx-auto w-full max-w-[1400px] px-6 sm:px-8 md:px-12 lg:px-16 pt-5 pb-8 md:py-28">
        <div className="relative grid">
          {slides.map((slide: any, index: number) => (
            <div
              key={`content-${index}`}
              className={`col-start-1 row-start-1 max-w-lg lg:max-w-xl transition-all duration-1000 ease-in-out ${
                index === currentSlideIndex ? "opacity-100 translate-y-0 z-10 pointer-events-auto" : "opacity-0 translate-y-4 -z-10 pointer-events-none"
              }`}
            >
              <div className="flex items-center gap-3 mb-3 md:mb-4">
                <span className="w-8 h-px bg-accent"></span>
                <p className="text-[11px] uppercase tracking-[0.3em] text-espresso/80 font-medium">
                  {slide.subtitle}
                </p>
              </div>

              <h1 
                className="font-serif text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-[4.25rem] leading-[1.1] text-espresso [&>em]:text-accent drop-shadow-sm"
                dangerouslySetInnerHTML={{ __html: slide.title || '' }}
              />

              <p className="mt-4 md:mt-5 text-sm md:text-base text-espresso/85 leading-relaxed max-w-md font-light">
                {slide.description}
              </p>

              {/* Full button CTA + Secondary CTA */}
              <div className="mt-6 md:mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
                <Link 
                  to={slide.cta_url || "/collection"} 
                  className="bg-espresso text-cream hover:bg-cognac px-7 py-3.5 text-xs uppercase tracking-[0.2em] font-medium transition-all duration-300 shadow-md hover:shadow-lg inline-flex items-center justify-center gap-3 group text-center"
                >
                  <span>{slide.cta_label || t('home.hero.cta', 'Découvrir la collection')}</span>
                  <span className="transition-transform group-hover:translate-x-1">→</span>
                </Link>

                <Link 
                  to="/la-marque" 
                  className="border border-espresso/40 text-espresso hover:border-espresso hover:bg-espresso/5 px-7 py-3.5 text-xs uppercase tracking-[0.2em] font-medium transition-colors text-center"
                >
                  {t('home.hero.cta_secondary', 'Notre histoire')}
                </Link>
              </div>

              {/* Position Indicators (Mobile in flow, Desktop absolute) */}
              <div className="mt-6 md:mt-0 md:absolute md:bottom-8 md:left-12 lg:left-16 z-20 flex items-center gap-2.5">
                {slides.map((_: any, idx: number) => (
                  <button
                    key={idx}
                    onClick={() => setCurrentSlideIndex(idx)}
                    aria-label={`Aller à la diapositive ${idx + 1}`}
                    className={`h-1 transition-all duration-500 ${
                      idx === currentSlideIndex 
                        ? "w-8 bg-accent" 
                        : "w-3 bg-espresso/25 hover:bg-espresso/50"
                    }`}
                  />
                ))}
                <span className="text-[10px] tracking-widest text-espresso/70 ml-2 font-mono font-medium">
                  0{currentSlideIndex + 1} / 0{slides.length}
                </span>
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  );
}

const fetchMarqueeSettings = async () => {
  const response = await apiFetch(`/settings/marquee`);
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
};

function Marquee() {
  const { language } = useConfigStore();
  const defaultItems = [
    { texte: "BLACK EXCELLENCE" },
    { texte: language === 'en' ? "INNOVATIVE DESIGN" : "DESIGN INNOVANT" },
    { texte: language === 'en' ? "SUPERIOR QUALITY" : "QUALITÉ SUPÉRIEURE" },
    { texte: language === 'en' ? "TIMELESS ELEGANCE" : "ÉLÉGANCE INTEMPORELLE" },
    { texte: language === 'en' ? "AFRICAN ARTISANSHIP" : "ARTISANAT AFRICAIN" }
  ];

  const { data: settings, isLoading } = useQuery({
    queryKey: ["marqueeSettings", language],
    queryFn: fetchMarqueeSettings,
  });

  const items = settings?.phrases && settings.phrases.length > 0 
    ? settings.phrases 
    : defaultItems;

  const renderItems = () => (
    <div className="flex gap-16 items-center shrink-0 pr-16">
      {items.map((item: any, i: number) => (
        <span key={i} className="flex items-center gap-16">
          <span>{item.texte}</span>
          <span className="text-accent/60">✦</span>
        </span>
      ))}
    </div>
  );

  return (
    <section className="border-y border-border/40 bg-secondary/40 py-6 overflow-hidden flex w-full">
      <div className="flex w-full overflow-hidden text-xs uppercase tracking-[0.3em] text-muted-foreground whitespace-nowrap">
        <div className="animate-[marquee_30s_linear_infinite] flex shrink-0">
          {renderItems()}
        </div>
        <div className="animate-[marquee_30s_linear_infinite] flex shrink-0" aria-hidden="true">
          {renderItems()}
        </div>
      </div>
      <style>{`@keyframes marquee { from { transform: translateX(0) } to { transform: translateX(-100%) } }`}</style>
    </section>
  );
}


const fetchHomeCollection = async () => {
  const response = await apiFetch(`/settings/home-collection`);
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
};

function Collection() {
  const { t } = useTranslation();
  const { formatPrice, language } = useConfigStore();
  const { data, isLoading, isError } = useQuery({
    queryKey: ["homeCollection", language],
    queryFn: fetchHomeCollection,
  });

  const products = data?.articles || [];
  const setting = data?.setting || {};

  return (
    <section id="collection" className="w-full py-32 md:py-40 px-6 md:px-10">
      <div className="mx-auto max-w-[1400px]">
        <FadeIn>
          <div className="flex items-end justify-between mb-20 flex-wrap gap-6">
            <div>
              <p className="text-xs uppercase tracking-[0.35em] text-accent mb-4">{t('home.collection.subtitle')}</p>
              <h2 className="font-serif text-5xl md:text-7xl max-w-3xl leading-[1]">{t('home.collection.title')}</h2>
            </div>
            <p className="max-w-md text-foreground/70">{setting.description}</p>
          </div>
        </FadeIn>

        {isLoading && <p>{t('home.collection.loading')}</p>}
        {isError && <p>{t('home.collection.error')}</p>}

        {products && (
          <>
          <div className="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-20">
            {products.slice(0, 4).map((p, i) => (
              <FadeIn key={p.id} delay={i * 150} className={i % 2 === 1 ? "md:mt-24" : ""}>
                <Link to="/collection/$slug" params={{ slug: p.slug }} className="group block">
                  <div className="relative overflow-hidden bg-secondary aspect-[4/5] mb-6">
                    {p.mainImage ? (
                      <img src={p.mainImage} alt={p.name} width={1000} height={1200} loading="lazy" className="h-full w-full object-cover transition-transform duration-[1200ms] group-hover:scale-105" />
                    ) : (
                      <div className="h-full w-full bg-muted flex items-center justify-center">{t('home.collection.no_image')}</div>
                    )}
                    <span className="absolute top-4 left-4 text-[10px] uppercase tracking-[0.3em] bg-background/80 backdrop-blur px-3 py-1.5">Nº 0{i+1}</span>
                  </div>
                  <div className="flex flex-col">
                    <div className="flex items-baseline justify-between">
                      <div>
                        <h3 className="font-serif text-3xl md:text-4xl group-hover:text-accent transition-colors">{p.name}</h3>
                        <p className="text-sm text-muted-foreground mt-1">{p.tagline}</p>
                      </div>
                    </div>
                    <div className="mt-6 flex items-center justify-between border-t border-border/40 pt-4">
                      <p className="font-serif text-2xl">{formatPrice(p.price)}</p>
                      <span className="px-5 py-2.5 text-[10px] uppercase tracking-[0.2em] bg-[#D4AF37] text-white hover:bg-[#b5952f] transition-colors">
                        {t('home.collection.view_model')}
                      </span>
                    </div>
                  </div>
                </Link>
              </FadeIn>
            ))}
          </div>
          <div className="mt-16 flex justify-center">
            <Link to="/collection" className="border border-espresso px-8 py-4 text-xs uppercase tracking-[0.25em] text-espresso transition-colors hover:bg-espresso hover:text-cream">
              {t('home.collection.see_all')} →
            </Link>
          </div>
          </>
        )}
      </div>
    </section>
  );
}

const fetchHomeSavoirFaire = async () => {
  const response = await apiFetch(`/settings/home-savoir-faire`);
  if (!response.ok) throw new Error('Network response was not ok');
  return response.json();
};

function Craft() {
  const { t, i18n } = useTranslation();
  
  const { data: savoirFaire, isLoading } = useQuery({
    queryKey: ["homeSavoirFaire", i18n.language],
    queryFn: fetchHomeSavoirFaire,
  });

  if (isLoading) {
    return (
      <section id="savoir-faire" className="w-full py-32 md:py-40 px-6 md:px-10 bg-cream">
        <div className="flex justify-center"><div className="animate-pulse h-8 w-8 bg-cognac rounded-full"></div></div>
      </section>
    );
  }

  const imageUrl = (savoirFaire?.image_url && !savoirFaire.image_url.includes('null') && savoirFaire.image_url !== '') 
    ? (savoirFaire.image_url.startsWith('http') ? savoirFaire.image_url : `${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${savoirFaire.image_url}`) 
    : craftImg;

  return (
    <section id="savoir-faire" className="w-full py-32 md:py-40 px-6 md:px-10">
      <div className="mx-auto max-w-[1400px] grid md:grid-cols-2 gap-16 md:gap-24 items-center">
        
        <FadeIn direction="up" delay={200} className="order-2 md:order-1 flex flex-col justify-center">
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">{savoirFaire?.subtitle || t('home.craft.subtitle')}</p>
          <h2 className="font-serif text-5xl md:text-6xl leading-[1.05] mb-8" dangerouslySetInnerHTML={{ __html: savoirFaire?.title || t('home.craft.title') }} />
          
          <p className="text-base leading-relaxed text-foreground/80 mb-10 max-w-lg" dangerouslySetInnerHTML={{ __html: savoirFaire?.description || t('home.craft.desc') }} />
          
          <div>
            <Link 
              to={savoirFaire?.cta_url || "/la-marque"}
              className="inline-flex items-center gap-4 border-b border-foreground/40 pb-2 text-xs uppercase tracking-[0.25em] hover:text-accent hover:border-accent transition-colors group"
            >
              {savoirFaire?.cta_label || t('home.craft.discover')}
              <span className="transition-transform group-hover:translate-x-2">→</span>
            </Link>
          </div>
        </FadeIn>

        <FadeIn direction="up" className="order-1 md:order-2">
          <img 
            src={imageUrl} 
            alt={savoirFaire?.title ? savoirFaire.title.replace(/(<([^>]+)>)/gi, "") : "L'artisanat Astrani"} 
            width={1400} 
            height={1600} 
            loading="lazy" 
            className="w-full h-[70vh] object-cover" 
          />
        </FadeIn>

      </div>
    </section>
  );
}

function Heritage() {
  const { t } = useTranslation();
  return (
    <section id="heritage" className="w-full py-32 md:py-40 px-6 md:px-10 bg-bone">
      <div className="mx-auto max-w-4xl text-center">
        <FadeIn>
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-8">{t('home.heritage.subtitle')}</p>
          <blockquote className="font-serif text-3xl md:text-5xl leading-[1.15] italic">
            {t('home.heritage.quote')}
          </blockquote>
          <p className="mt-10 text-xs uppercase tracking-[0.3em] text-muted-foreground">{t('home.heritage.author')}</p>
        </FadeIn>
      </div>
    </section>
  );
}

const fetchReassuranceSettings = async () => {
  const response = await apiFetch(`/settings/reassurance`);
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
};

const IconMap: Record<string, any> = {
  Truck,
  ShieldCheck,
  Headphones,
  Star,
  Heart,
  CheckCircle,
  Package,
  RefreshCcw,
};

function Advantages() {
  const { language } = useConfigStore();
  const defaultAdvantages = [
    { 
      icon: "Truck", 
      title: language === 'en' ? "Craftsmanship & Delivery" : "Fabrication et livraison", 
      desc: language === 'en' ? "Handmade production and delivery within 3 weeks maximum." : "Production et livraison en 3 semaines maximum." 
    },
    { 
      icon: "ShieldCheck", 
      title: language === 'en' ? "Secure Payment" : "Paiement Sécurisé", 
      desc: language === 'en' ? "100% encrypted & protected transactions." : "Transactions protégées à 100 %." 
    },
    { 
      icon: "Headphones", 
      title: language === 'en' ? "Concierge & Support" : "Service Client", 
      desc: language === 'en' ? "Assistance available 6 days a week." : "Assistance disponible 6j/7." 
    },
  ];

  const { data: settings, isLoading, isError } = useQuery({
    queryKey: ["reassuranceSettings", language],
    queryFn: fetchReassuranceSettings,
  });

  const advantages = (settings?.features_data) || defaultAdvantages;

  return (
    <section id="avantages" className="w-full py-24 md:py-32 px-6 md:px-10 bg-primary text-primary-foreground">
      <div className="mx-auto max-w-[1400px]">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-16 text-center">
          {advantages.map((adv: any, i: number) => {
            const Icon = IconMap[adv.icon] || CheckCircle; // Fallback icon
            return (
              <FadeIn key={adv.title} delay={i * 200} direction="up" className="flex flex-col items-center">
                <div className="mb-6 h-16 w-16 rounded-full bg-background/10 flex items-center justify-center text-accent">
                  <Icon size={28} strokeWidth={1.5} />
                </div>
                <h3 className="font-serif text-2xl md:text-3xl mb-4">{adv.title}</h3>
                <p className="text-sm text-primary-foreground/70 leading-relaxed max-w-xs">{adv.description || adv.desc}</p>
              </FadeIn>
            );
          })}
        </div>
      </div>
    </section>
  );
}

const fetchPartnerSettings = async () => {
  const response = await apiFetch(`/settings/partners`);
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
};

function PartnersSection() {
  const { language } = useConfigStore();
  const defaultPartnersList = [
    {
      name: "African Business Club",
      logo: "https://via.placeholder.com/300x120?text=African+Business+Club"
    }
  ];

  const { data: settings } = useQuery({
    queryKey: ["partnerSettings", language],
    queryFn: fetchPartnerSettings,
  });

  const partnersList = (settings?.partners_list && settings.partners_list.length > 0)
    ? settings.partners_list
    : defaultPartnersList;

  const title = settings?.homepage_title || (language === 'en' ? "Our Partners" : "Nos Partenaires");

  return (
    <section className="w-full py-24 md:py-32 px-6 md:px-10 bg-[#FAF7F2] border-t border-border/40">
      <div className="mx-auto max-w-[1400px]">
        <FadeIn>
          <div className="text-center mb-16">
            <p className="text-xs uppercase tracking-[0.35em] text-accent mb-4">
              Réseau & Collaborations
            </p>
            <h2 className="font-serif text-4xl md:text-5xl lg:text-6xl font-normal leading-tight">
              {title}
            </h2>
          </div>
        </FadeIn>
        
        <div className="flex flex-wrap justify-center items-center gap-12 md:gap-24 mb-16">
          {partnersList.map((partner: any, i: number) => {
            const rawLogo = partner.logo || partner.image;
            const fullSrc = rawLogo?.startsWith('http') 
              ? rawLogo 
              : `${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${rawLogo}`;

            return (
              <FadeIn key={i} delay={i * 100} direction="up">
                <Link to="/partenaires" className="block group flex flex-col items-center">
                  <img 
                    src={fullSrc} 
                    alt={partner.name || "Partenaire"} 
                    className="h-12 md:h-20 w-auto object-contain grayscale hover:grayscale-0 opacity-60 hover:opacity-100 transition-all duration-500 cursor-pointer" 
                  />
                  {partner.name && (
                    <span className="text-[10px] uppercase tracking-widest text-muted-foreground mt-3 opacity-0 group-hover:opacity-100 transition-opacity">
                      {partner.name}
                    </span>
                  )}
                </Link>
              </FadeIn>
            );
          })}
        </div>

        <FadeIn delay={300} direction="up">
          <div className="text-center">
            <Link 
              to="/partenaires" 
              className="inline-flex items-center gap-3 text-xs uppercase tracking-[0.25em] text-foreground/80 hover:text-accent border-b border-foreground/30 hover:border-accent pb-1 transition-all duration-300 group"
            >
              Découvrir notre réseau
              <span className="transition-transform group-hover:translate-x-1">→</span>
            </Link>
          </div>
        </FadeIn>
      </div>
    </section>
  );
}

