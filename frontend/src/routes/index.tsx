import { createFileRoute } from "@tanstack/react-router";
import { Link } from "@tanstack/react-router";
import heroImg from "@/assets/hero-moccasin2.png";
import craftImg from "@/assets/craft.jpg";

export const Route = createFileRoute("/")({
  component: Index,
});

function Index() {
  return (
    <div className="min-h-screen bg-background text-foreground">
      <Nav />
      <Hero />
      <Marquee />
      <Collection />
      <Craft />
      <Heritage />
      <Journal />
      <Footer />
    </div>
  );
}

import { useCurrency } from "@/components/CurrencyProvider";
import { useCartStore } from "@/store/cart";

function Nav() {
  const { currency, toggleCurrency } = useCurrency();
  const { toggleCart, totalItems } = useCartStore();

  return (
    <header className="fixed top-0 z-50 w-full backdrop-blur-md bg-background/70 border-b border-border/40">
      <div className="mx-auto flex max-w-[1400px] items-center justify-between px-6 md:px-10 py-5">
        <a href="#" className="font-serif text-2xl tracking-widest">MAISON VALLÉE</a>
        <nav className="hidden md:flex items-center gap-10 text-xs uppercase tracking-[0.2em]">
          <Link to="/collection" className="hover:text-accent transition-colors">Collection</Link>
          <a href="#savoir-faire" className="hover:text-accent transition-colors">Savoir-faire</a>
          <a href="#heritage" className="hover:text-accent transition-colors">Héritage</a>
          <a href="#journal" className="hover:text-accent transition-colors">Journal</a>
        </nav>
        <div className="flex items-center gap-6 text-xs uppercase tracking-[0.2em]">
          <button onClick={toggleCurrency} className="hover:text-accent font-semibold transition-colors">
            {currency === "FCFA" ? "EUR" : "FCFA"}
          </button>
          <a href="#" className="hidden md:inline hover:text-accent">Compte</a>
          <button onClick={toggleCart} className="hover:text-accent font-semibold transition-colors">Panier ({totalItems()})</button>
        </div>
      </div>
    </header>
  );
}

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
        <p className="text-xs uppercase tracking-[0.35em] text-foreground/70 mb-6">Collection Automne · MMXXVI</p>
        <h1 className="font-serif text-6xl md:text-8xl lg:text-9xl leading-[0.95] max-w-5xl">
          L'art discret<br/>du <em className="text-accent">mocassin</em>.
        </h1>
        <div className="mt-10 flex flex-col md:flex-row items-start md:items-end justify-between gap-6">
          <p className="max-w-md text-base text-foreground/80 leading-relaxed">
            Cuirs pleine fleur tannés végétal, coutures sellier main, semelles cousues Blake.
            Chaque paire est façonnée par un seul artisan, de la coupe à la finition.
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
  const items = ["Cuir de veau florentin", "Tannage végétal", "Cousu main", "Made in Italy", "Édition limitée"];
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
import { fetchProducts } from "@/lib/collection";

function Collection() {
  const { data: products, isLoading, isError } = useQuery({
    queryKey: ["products"],
    queryFn: fetchProducts,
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
        <div className="order-2 md:order-1">
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">Savoir-faire</p>
          <h2 className="font-serif text-5xl md:text-6xl leading-[1.05] mb-8">
            72 gestes.<br/>
            <em>Une seule</em> paire.
          </h2>
          <p className="text-base leading-relaxed opacity-80 mb-10 max-w-lg">
            Dans notre atelier des Marches, un maître bottier consacre trois jours entiers à chaque paire.
            La coupe est faite à la main dans des peaux sélectionnées une à une, la couture sellier
            exécutée au fil de lin ciré, le montage sur forme en hêtre affiné pendant douze heures.
          </p>
          <div className="grid grid-cols-3 gap-6 pt-8 border-t border-primary-foreground/20">
            {[["72", "gestes main"], ["3", "jours d'atelier"], ["1", "artisan · 1 paire"]].map(([n, l]) => (
              <div key={l}>
                <div className="font-serif text-4xl md:text-5xl text-accent">{n}</div>
                <div className="text-[11px] uppercase tracking-[0.2em] opacity-70 mt-2">{l}</div>
              </div>
            ))}
          </div>
        </div>
        <div className="order-1 md:order-2">
          <img src={craftImg} alt="Artisan bottier au travail" width={1400} height={1600} loading="lazy" className="w-full h-[70vh] object-cover" />
        </div>
      </div>
    </section>
  );
}

function Heritage() {
  return (
    <section id="heritage" className="w-full py-32 md:py-40 px-6 md:px-10 bg-bone">
      <div className="mx-auto max-w-4xl text-center">
        <p className="text-xs uppercase tracking-[0.35em] text-accent mb-8">Depuis 1897</p>
        <blockquote className="font-serif text-3xl md:text-5xl leading-[1.15] italic">
          « Un mocassin n'est pas une chaussure, c'est une seconde peau — 
          il faut qu'il oublie le pied qui le porte. »
        </blockquote>
        <p className="mt-10 text-xs uppercase tracking-[0.3em] text-muted-foreground">— Emilio Vallée, fondateur</p>
      </div>
    </section>
  );
}

function Journal() {
  const posts = [
    { tag: "Matières", title: "Le tannage végétal, sept mois de patience", read: "5 min" },
    { tag: "Atelier", title: "Rencontre avec Giuseppe, maître bottier depuis 1974", read: "8 min" },
    { tag: "Style", title: "Trois façons de porter le mocassin en hiver", read: "4 min" },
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

function Footer() {
  return (
    <footer className="w-full bg-primary text-primary-foreground px-6 md:px-10 pt-24 pb-10">
      <div className="mx-auto max-w-[1400px]">
        <div className="grid md:grid-cols-4 gap-12 pb-16 border-b border-primary-foreground/15">
          <div className="md:col-span-2">
            <div className="font-serif text-3xl tracking-widest mb-6">MAISON VALLÉE</div>
            <p className="text-sm opacity-70 max-w-sm leading-relaxed">
              Mocassins faits main dans nos ateliers italiens depuis 1897. 
              Livraison offerte dès €500, retours étendus jusqu'à 60 jours.
            </p>
            <form className="mt-8 flex border-b border-primary-foreground/30 max-w-md">
              <input type="email" placeholder="Votre adresse e-mail" className="flex-1 bg-transparent py-3 text-sm placeholder:text-primary-foreground/50 focus:outline-none" />
              <button className="text-xs uppercase tracking-[0.25em] px-4 hover:text-accent">S'inscrire →</button>
            </form>
          </div>
          {[
            { h: "Maison", l: ["Notre histoire", "Ateliers", "Journal", "Contact"] },
            { h: "Service", l: ["Livraison", "Retours", "Entretien", "Sur mesure"] },
          ].map((c) => (
            <div key={c.h}>
              <p className="text-xs uppercase tracking-[0.3em] mb-6 opacity-70">{c.h}</p>
              <ul className="space-y-3 text-sm">{c.l.map(x => <li key={x}><a href="#" className="hover:text-accent">{x}</a></li>)}</ul>
            </div>
          ))}
        </div>
        <div className="flex flex-col md:flex-row justify-between items-center gap-4 pt-8 text-[11px] uppercase tracking-[0.25em] opacity-60">
          <p>© MMXXVI Maison Vallée · Firenze, Italia</p>
          <p>Mentions légales · Confidentialité · CGV</p>
        </div>
      </div>
    </footer>
  );
}
