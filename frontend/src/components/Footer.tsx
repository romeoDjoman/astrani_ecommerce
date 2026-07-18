import { Link } from "@tanstack/react-router";

export function Footer() {
  return (
    <footer className="w-full bg-primary text-primary-foreground px-6 md:px-10 pt-24 pb-10">
      <div className="mx-auto max-w-[1400px]">
        <div className="grid md:grid-cols-4 gap-12 pb-16 border-b border-primary-foreground/15">
          <div className="md:col-span-2">
            <div className="font-serif text-3xl tracking-widest mb-6">ASTRANI</div>
            <p className="text-sm opacity-70 max-w-sm leading-relaxed">
              L'incarnation du Black Excellence. Des créations authentiques 
              qui marient l'élégance intemporelle à l'héritage culturel africain.
            </p>
            <form className="mt-8 flex border-b border-primary-foreground/30 max-w-md">
              <input type="email" placeholder="Votre adresse e-mail" className="flex-1 bg-transparent py-3 text-sm placeholder:text-primary-foreground/50 focus:outline-none" />
              <button className="text-xs uppercase tracking-[0.25em] px-4 hover:text-accent">S'inscrire →</button>
            </form>
          </div>
          {[
            { h: "Maison", l: [
              { label: "Notre histoire", to: "/savoir-faire" }, 
              { label: "Ateliers", to: "/" }, 
              { label: "Journal", to: "/" }, 
              { label: "Contact", to: "/contact" }
            ]},
            { h: "Service", l: [
              { label: "Livraison", to: "/" }, 
              { label: "Retours", to: "/" }, 
              { label: "Entretien", to: "/" }, 
              { label: "Sur mesure", to: "/" }
            ]},
          ].map((c) => (
            <div key={c.h}>
              <p className="text-xs uppercase tracking-[0.3em] mb-6 opacity-70">{c.h}</p>
              <ul className="space-y-3 text-sm">
                {c.l.map(x => (
                  <li key={x.label}>
                    <Link to={x.to} className="hover:text-accent">{x.label}</Link>
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>
        <div className="flex flex-col md:flex-row justify-between items-center gap-4 pt-8 text-[11px] uppercase tracking-[0.25em] opacity-60">
          <p>© 2024 ASTRANI</p>
          <div className="flex gap-4">
            <Link to="/mentions-legales" className="hover:text-accent">Mentions légales</Link>
            <Link to="/politique-confidentialite" className="hover:text-accent">Confidentialité</Link>
            <Link to="/cookies" className="hover:text-accent">Cookies</Link>
            <Link to="/cgv" className="hover:text-accent">CGV</Link>
          </div>
        </div>
      </div>
    </footer>
  );
}
