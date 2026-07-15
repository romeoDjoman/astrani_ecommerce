import { Link } from "@tanstack/react-router";

export function Footer() {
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
              <ul className="space-y-3 text-sm">
                {c.l.map(x => (
                  <li key={x}>
                    <Link to="/" className="hover:text-accent">{x}</Link>
                  </li>
                ))}
              </ul>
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
