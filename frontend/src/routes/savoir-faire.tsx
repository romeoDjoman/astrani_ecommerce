import { createFileRoute } from '@tanstack/react-router';
import { useEffect } from 'react';
import heroImg from '@/assets/craft.jpg';
import historyImg from '@/assets/hero-moccasin2.png';

export const Route = createFileRoute('/savoir-faire')({
  component: SavoirFaire,
});

function SavoirFaire() {
  useEffect(() => {
    document.title = "Astrani | Savoir-Faire";
  }, []);

  return (
    <div className="min-h-screen bg-background text-foreground pt-32">
      
      {/* HERO SECTION */}
      <section className="relative w-full h-[60vh] md:h-[80vh] flex items-center justify-center overflow-hidden">
        <img 
          src={heroImg} 
          alt="Artisanat Astrani" 
          className="absolute inset-0 w-full h-full object-cover opacity-80"
        />
        <div className="absolute inset-0 bg-black/40" />
        <div className="relative z-10 text-center px-6">
          <p className="text-xs md:text-sm uppercase tracking-[0.4em] text-white/80 mb-6">La Maison</p>
          <h1 className="font-serif text-5xl md:text-7xl lg:text-8xl text-white leading-tight">
            Savoir-Faire &<br />
            <span className="italic text-white/90">Héritage</span>
          </h1>
        </div>
      </section>

      {/* EDITORIAL CONTENT */}
      <main className="max-w-[1400px] mx-auto px-6 md:px-10 py-24">
        
        {/* BLOCK 1 : Intro & Promesse (Texte à Gauche / Image à Droite) */}
        <section className="grid md:grid-cols-2 gap-16 md:gap-24 items-center py-24 border-b border-border/40">
          <div className="order-2 md:order-1 flex flex-col justify-center max-w-lg mx-auto md:mx-0">
            <h2 className="font-serif text-4xl md:text-5xl mb-8 leading-tight">
              L'essence de <br/>
              <em>l'Authenticité</em>
            </h2>
            <div className="prose prose-sm md:prose-base text-foreground/80 leading-loose">
              <p className="first-letter:text-5xl first-letter:font-serif first-letter:float-left first-letter:pr-3 first-letter:text-accent">
                Nous croyons que l'excellence véritable réside dans l'authenticité et l'originalité. 
                Nous souhaitons que nos clients se perçoivent tels des astres, capables de rehausser leurs 
                standards et de se montrer à la hauteur de ceux-ci.
              </p>
              <p className="mt-6">
                Pour nos “Astres”, nous racontons des histoires, qui inspirent et qui transcendent 
                les tendances éphémères ; afin de leur offrir un morceau d'Afrique dans chaque création.
              </p>
              <blockquote className="mt-8 border-l-2 border-accent pl-6 italic font-serif text-xl md:text-2xl text-foreground">
                « Nous promettons une histoire, une émotion et l’occasion d’incarner le Black Excellence. »
              </blockquote>
            </div>
          </div>
          <div className="order-1 md:order-2">
            <div className="aspect-[3/4] bg-secondary overflow-hidden">
              <img 
                src={historyImg} 
                alt="Nos créations" 
                className="w-full h-full object-cover hover:scale-105 transition-transform duration-1000"
              />
            </div>
          </div>
        </section>

        {/* BLOCK 2 : Vision (Image à Gauche / Texte à Droite) */}
        <section className="grid md:grid-cols-2 gap-16 md:gap-24 items-center py-24 border-b border-border/40">
          <div className="order-1">
             <div className="aspect-[4/5] bg-secondary overflow-hidden">
              {/* En attendant d'avoir l'image exacte de l'ancien site, on utilise heroImg */}
              <img 
                src={heroImg} 
                alt="Notre Vision" 
                className="w-full h-full object-cover hover:scale-105 transition-transform duration-1000 grayscale opacity-90"
              />
            </div>
          </div>
          <div className="order-2 flex flex-col justify-center max-w-lg mx-auto md:mx-0">
            <p className="text-xs uppercase tracking-[0.3em] text-accent mb-4">Notre Vision</p>
            <h2 className="font-serif text-4xl md:text-5xl mb-8 leading-tight">
              Célébrer la <br/>
              <em>Terre Mère</em>
            </h2>
            <div className="text-base text-foreground/80 leading-loose space-y-6">
              <p>
                ASTRANI est le résultat d’une volonté profonde de promouvoir le “Black Excellence”, 
                dans l’optique de rendre un hommage mérité à la Terre Mère, notre chère Afrique, 
                en redorant son blason sur la scène internationale.
              </p>
              <p>
                Nous aspirons à devenir une référence majeure dans le secteur du luxe et un modèle 
                entrepreneurial de “success-story made by Africa”. Notre ambition est de valoriser 
                l’artisanat et le savoir-faire africain, à travers des créations authentiques qui marient 
                l'élégance intemporelle à l'héritage culturel.
              </p>
            </div>
          </div>
        </section>

        {/* BLOCK 3 : Histoire (Texte Centré ou Texte à Gauche) */}
        <section className="grid md:grid-cols-2 gap-16 md:gap-24 items-center py-24">
          <div className="order-2 md:order-1 flex flex-col justify-center max-w-lg mx-auto md:mx-0">
            <p className="text-xs uppercase tracking-[0.3em] text-accent mb-4">Notre Histoire</p>
            <h2 className="font-serif text-4xl md:text-5xl mb-8 leading-tight">
              Il était une fois... <br/>
              <em>Astrani</em>
            </h2>
            <div className="text-base text-foreground/80 leading-loose space-y-6">
              <p>
                L'histoire de deux juristes africains, Paul et André, qui, animés par leur passion pour la mode 
                et leur désir de valoriser l’artisanat, ont créé une marque de luxe mêlant tradition et modernité.
              </p>
              <p>
                Paul, de Côte d'Ivoire, et André, du Cameroun, se sont rencontrés sur les bancs de l'Université 
                Sorbonne Paris Nord. De cette expatriation académique est née une amitié solide, forgée dans les 
                défis de l'immigration et une passion commune pour le droit, la mode, et la gastronomie africaine.
              </p>
              <p>
                Déterminés à briser les stéréotypes, ils utilisent la mode comme marqueur fort d’affirmation de soi, 
                un moyen d'expression culturelle et le parfait outil de promotion de l'identité africaine.
              </p>
            </div>
          </div>
          <div className="order-1 md:order-2">
            <div className="aspect-[3/4] bg-secondary overflow-hidden">
              <img 
                src={historyImg} 
                alt="Les fondateurs" 
                className="w-full h-full object-cover hover:scale-105 transition-transform duration-1000 sepia-[0.3]"
              />
            </div>
          </div>
        </section>
        
      </main>
    </div>
  );
}
