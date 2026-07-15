import { Link } from "@tanstack/react-router";
import { useCartStore } from "@/store/cart";
import { useAuthStore } from "@/store/auth";

export function SiteNav() {
  const { toggleCart, totalItems } = useCartStore();
  const { user, logout } = useAuthStore();
  return (
    <header className="fixed top-0 z-50 w-full backdrop-blur-md bg-background/70 border-b border-border/40">
      <div className="mx-auto flex max-w-[1400px] items-center justify-between px-6 md:px-10 py-5">
        <Link to="/" className="font-serif text-2xl tracking-widest">MAISON VALLÉE</Link>
        <nav className="hidden md:flex items-center gap-10 text-xs uppercase tracking-[0.2em]">
          <Link to="/collection" className="hover:text-accent transition-colors" activeProps={{ className: "text-accent" }}>Collection</Link>
          <a href="/#savoir-faire" className="hover:text-accent transition-colors">Savoir-faire</a>
          <a href="/#heritage" className="hover:text-accent transition-colors">Héritage</a>
          <a href="/#journal" className="hover:text-accent transition-colors">Journal</a>
        </nav>
        <div className="flex items-center gap-6 text-xs uppercase tracking-[0.2em]">
          {user ? (
            <div className="hidden md:flex items-center gap-4">
              <span>{user.firstname}</span>
              <button onClick={logout} className="hover:text-accent transition-colors">Déconnexion</button>
            </div>
          ) : (
            <Link to="/login" className="hidden md:inline hover:text-accent transition-colors">Connexion</Link>
          )}
          <button onClick={toggleCart} className="hover:text-accent font-semibold transition-colors">Panier ({totalItems()})</button>
        </div>
      </div>
    </header>
  );
}