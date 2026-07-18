import React from 'react';
import '../styles.css';

export function Maintenance() {
  return (
    <>
      <link rel="preconnect" href="https://fonts.googleapis.com" />
      <link rel="preconnect" href="https://fonts.gstatic.com" crossOrigin="anonymous" />
      <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,400&family=Karla:wght@300;400;500;600&display=swap" />
      
      <div className="min-h-screen bg-cream flex flex-col items-center justify-center p-6 text-center relative overflow-hidden">
      {/* Decorative background elements */}
      <div className="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-20">
        <div className="absolute -top-[20%] -left-[10%] w-[50%] h-[50%] rounded-full bg-bone blur-3xl"></div>
        <div className="absolute -bottom-[20%] -right-[10%] w-[50%] h-[50%] rounded-full bg-bone blur-3xl"></div>
      </div>

      <div className="max-w-2xl mx-auto space-y-10 animate-in slide-in-from-bottom-4 fade-in duration-1000 relative z-10">
        <h1 className="text-4xl md:text-6xl font-serif tracking-[0.2em] text-espresso uppercase">
          Astrani
        </h1>
        
        <div className="w-24 h-px bg-cognac mx-auto opacity-60"></div>
        
        <h2 className="text-2xl md:text-4xl font-serif text-espresso/90 font-light">
          Nous préparons quelque chose d'exceptionnel.
        </h2>
        
        <p className="text-espresso/80 text-lg md:text-xl font-sans max-w-lg mx-auto font-light leading-relaxed">
          Notre boutique est actuellement en cours de mise à jour pour vous offrir une expérience encore plus raffinée. Nous serons de retour très prochainement.
        </p>

        <div className="pt-12">
          <p className="text-sm font-sans tracking-[0.3em] text-cognac uppercase">
            À très vite
          </p>
        </div>
      </div>
    </div>
    </>
  );
}
