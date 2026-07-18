import { createFileRoute } from "@tanstack/react-router";
import { Link } from "@tanstack/react-router";
import { useEffect } from "react";
import heroImg from "@/assets/hero-moccasin2.png";
import craftImg from "@/assets/craft.jpg";

export const Route = createFileRoute("/")({
  component: Index,
});

function Index() {
  useEffect(() => {
    document.title = "Astrani | Accueil";
  }, []);

  return (
    <div className="bg-background text-foreground">
      <Hero />
      <Marquee />
      <Collection />
      <Craft />
      <Heritage />
      <Journal />
    </div>
  );
}

import { useCurrency } from "@/components/CurrencyProvider";

function Hero() {
  return (
    <section className="relative min-h-screen w-full overflow-hidden">
      <img
        src={heroImg}
        alt="Mocassin en cuir cognac sur marbre crème"
        width={1600}
        height={1200}
        className="absolute inset-0 h-full w-full object-cover"
      />
      <div className="absolute inset-0 bg-gradient-to-b from-background/20 via-background/10 to-background/80" />
      <div className="relative z-10 mx-auto flex min-h-screen max-w-[1400px] flex-col justify-end px-6 md:px-10 pb-24 pt-40">
        <p className="text-xs uppercase tracking-[0.35em] text-foreground/70 mb-6">L'Héritage Astrani</p>
        <h1 className="font-serif text-6xl md:text-8xl lg:text-9xl leading-[0.95] max-w-5xl">
          L'incarnation du<br/><em className="text-accent">Black Excellence</em>.
        </h1>
        <div className="mt-10 flex flex-col md:flex-row items-start md:items-end justify-between gap-6">
          <p className="max-w-md text-base text-foreground/80 leading-relaxed">
            Des créations authentiques qui marient l'élégance intemporelle à l'héritage culturel africain, façonnées pour sublimer votre parcours.
          </p>
          <Link to="/collection" className="group inline-flex items-center gap-4 border-b border-foreground/60 pb-2 text-xs uppercase tracking-[0.25em]">
            Découvrir la collection
            <span className="transition-transform group-hover:translate-x-2">→</span>
          </Link>
        </div>
      </div>
    </section>
  );
}

function Marquee() {
  const items = ["Artisanat Africain", "Black Excellence", "Design Innovant", "Qualité Supérieure", "Élégance Intemporelle"];
  return (
    <section className="border-y border-border/40 bg-secondary/40 py-6 overflow-hidden">
      <div className="flex gap-16 whitespace-nowrap animate-[marquee_40s_linear_infinite] text-xs uppercase tracking-[0.3em] text-muted-foreground">
        {[...items, ...items, ...items].map((t, i) => (
          <span key={i} className="flex items-center gap-16">
            {t}
            <span className="text-accent">✦</span>
          </span>
        ))}
      </div>
      <style>{`@keyframes marquee { from { transform: translateX(0) } to { transform: translateX(-33.333%) } }`}</style>
    </section>
  );
}

import { useQuery } from "@tanstack/react-query";
import { getProducts } from "@/lib/collection";

function Collection() {
  const { data: products, isLoading, isError } = useQuery({
    queryKey: ["products"],
    queryFn: getProducts,
  });
  const { formatPrice } = useCurrency();

  return (
    <section id="collection" className="w-full py-32 md:py-40 px-6 md:px-10">
      <div className="mx-auto max-w-[1400px]">
        <div className="flex items-end justify-between mb-20 flex-wrap gap-6">
          <div>
            <p className="text-xs uppercase tracking-[0.35em] text-accent mb-4">La Collection</p>
            <h2 className="font-serif text-5xl md:text-7xl max-w-3xl leading-[1]">L'artisanat redéfini.</h2>
          </div>
          <Link to="/collection" className="text-xs uppercase tracking-[0.25em] border-b border-foreground/40 pb-1 hover:text-accent hover:border-accent">Voir tout →</Link>
        </div>

        {isLoading && <p>Chargement de la collection...</p>}
        {isError && <p>Erreur lors du chargement de la collection.</p>}

        {products && (
          <div className="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-20">
            {products.slice(0, 4).map((p, i) => (
              <Link key={p.id} to="/collection/$slug" params={{ slug: p.slug }} className={`group block ${i % 2 === 1 ? "md:mt-24" : ""}`}>
                <div className="relative overflow-hidden bg-secondary aspect-[4/5] mb-6">
                  {p.mainImage ? (
                    <img src={p.mainImage} alt={p.name} width={1000} height={1200} loading="lazy" className="h-full w-full object-cover transition-transform duration-[1200ms] group-hover:scale-105" />
                  ) : (
                    <div className="h-full w-full bg-muted flex items-center justify-center">Sans image</div>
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
                    <span className="border border-border px-4 py-2 text-[10px] uppercase tracking-[0.2em] group-hover:bg-foreground group-hover:text-background transition-colors">
                      Voir le produit
                    </span>
                  </div>
                </div>
              </Link>
            ))}
          </div>
        )}
      </div>
    </section>
  );
}

function Craft() {
  return (
    <section id="savoir-faire" className="w-full bg-primary text-primary-foreground py-32 md:py-40 px-6 md:px-10">
      <div className="mx-auto max-w-[1400px] grid md:grid-cols-2 gap-16 md:gap-24 items-center">
        
        <div className="order-2 md:order-1 flex flex-col justify-center">
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">La Maison</p>
          <h2 className="font-serif text-5xl md:text-6xl leading-[1.05] mb-8">
            L'excellence de <br/>
            <em>l'héritage.</em>
          </h2>
          
          <p className="text-base leading-relaxed opacity-80 mb-10 max-w-lg">
            ASTRANI valorise l'artisanat et le savoir-faire africain, à travers des créations 
            authentiques qui marient l'élégance intemporelle à notre héritage culturel.
          </p>
          
          <div>
            <Link 
              to="/savoir-faire" 
              className="inline-flex items-center gap-4 border-b border-primary-foreground/60 pb-2 text-xs uppercase tracking-[0.25em] hover:text-accent hover:border-accent transition-colors group"
            >
              Découvrir notre Savoir-Faire
              <span className="transition-transform group-hover:translate-x-2">→</span>
            </Link>
          </div>
        </div>

        <div className="order-1 md:order-2">
          <img 
            src={craftImg} 
            alt="L'artisanat ASTRANI" 
            width={1400} 
            height={1600} 
            loading="lazy" 
            className="w-full h-[70vh] object-cover" 
          />
        </div>

      </div>
    </section>
  );
}

function Heritage() {
  return (
    <section id="heritage" className="w-full py-32 md:py-40 px-6 md:px-10 bg-bone">
      <div className="mx-auto max-w-4xl text-center">
        <p className="text-xs uppercase tracking-[0.35em] text-accent mb-8">La Promesse ASTRANI</p>
        <blockquote className="font-serif text-3xl md:text-5xl leading-[1.15] italic">
          « Nous offrons plus que des produits raffinés : une histoire, une émotion 
          et l’occasion d’incarner l'excellence. »
        </blockquote>
        <p className="mt-10 text-xs uppercase tracking-[0.3em] text-muted-foreground">— Paul & André, fondateurs</p>
      </div>
    </section>
  );
}

function Journal() {
  const posts = [
    { tag: "Inspiration", title: "L'ascension du Black Excellence dans le luxe", read: "5 min" },
    { tag: "Savoir-faire", title: "Rencontre avec nos artisans passionnés", read: "8 min" },
    { tag: "Style", title: "Affirmer son identité à travers l'élégance", read: "4 min" },
  ];
  return (
    <section id="journal" className="w-full py-32 md:py-40 px-6 md:px-10">
      <div className="mx-auto max-w-[1400px]">
        <div className="flex items-end justify-between mb-16 flex-wrap gap-4">
          <h2 className="font-serif text-5xl md:text-6xl">Le Journal</h2>
          <a href="#" className="text-xs uppercase tracking-[0.25em] border-b border-foreground/40 pb-1 hover:text-accent">Tous les articles →</a>
        </div>
        <div className="grid md:grid-cols-3 gap-10">
          {posts.map((p) => (
            <article key={p.title} className="group cursor-pointer">
              <div className="aspect-[4/3] bg-secondary mb-6 overflow-hidden">
                <div className="h-full w-full bg-gradient-to-br from-cognac/30 to-espresso/40 transition-transform duration-1000 group-hover:scale-105" />
              </div>
              <p className="text-[11px] uppercase tracking-[0.3em] text-accent mb-3">{p.tag} · {p.read}</p>
              <h3 className="font-serif text-2xl md:text-3xl leading-tight group-hover:text-accent transition-colors">{p.title}</h3>
            </article>
          ))}
        </div>
      </div>
    </section>
  );
}

