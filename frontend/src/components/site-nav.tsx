import { Link } from "@tanstack/react-router";
import { useCartStore } from "@/store/cart";
import { useAuthStore } from "@/store/auth";
import { Search, User, ShoppingBag } from "lucide-react";
import { useState } from "react";
import { SearchModal } from "./SearchModal";
import { useLanguage } from "./LanguageProvider";
import { useCurrency } from "./CurrencyProvider";

export function SiteNav() {
  const { toggleCart, totalItems } = useCartStore();
  const { user, logout } = useAuthStore();
  const { language, toggleLanguage } = useLanguage();
  const { currency, toggleCurrency } = useCurrency();
  const [collectionOpen, setCollectionOpen] = useState(false);
  const [searchOpen, setSearchOpen] = useState(false);

  return (
    <>
      <header className="fixed top-0 z-50 w-full backdrop-blur-md bg-background/90 border-b border-border/40 text-gray-900">
      <div className="mx-auto flex max-w-[1400px] items-center justify-between px-6 md:px-10 py-5">
        <Link to="/" className="font-serif text-2xl tracking-widest text-foreground">ASTRANI</Link>
        
        <nav className="hidden md:flex items-center gap-10">
          
          {/* COLLECTION DROPDOWN */}
          <div 
            className="relative"
            onMouseEnter={() => setCollectionOpen(true)}
            onMouseLeave={() => setCollectionOpen(false)}
          >
            <Link 
              to="/collection" 
              className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-black transition-colors py-4 inline-block"
              activeProps={{ className: "text-black font-semibold" }}
            >
              COLLECTION
            </Link>
            
            {/* Mega-menu / Dropdown */}
            <div 
              className={`absolute top-full left-1/2 -translate-x-1/2 mt-0 w-48 bg-background shadow-lg border border-border/20 transition-all duration-300 ease-in-out ${
                collectionOpen ? "opacity-100 visible translate-y-0" : "opacity-0 invisible -translate-y-2"
              }`}
            >
              <div className="flex flex-col py-4 text-center text-sm tracking-[0.15em] uppercase">
                <Link 
                  to="/collection" 
                  search={{ category: 'homme' }}
                  className="py-3 px-4 hover:bg-black/5 hover:text-black text-gray-800 transition-colors relative group"
                >
                  <span className="relative inline-block">
                    Homme
                    <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-black transition-all duration-300 group-hover:w-full"></span>
                  </span>
                </Link>
                <Link 
                  to="/collection" 
                  search={{ category: 'femme' }}
                  className="py-3 px-4 hover:bg-black/5 hover:text-black text-gray-800 transition-colors relative group"
                >
                  <span className="relative inline-block">
                    Femme
                    <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-black transition-all duration-300 group-hover:w-full"></span>
                  </span>
                </Link>
                <Link 
                  to="/collection" 
                  search={{ category: 'exclusivites' }}
                  className="py-3 px-4 hover:bg-black/5 hover:text-black text-gray-800 transition-colors relative group"
                >
                  <span className="relative inline-block">
                    Exclusivités
                    <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-black transition-all duration-300 group-hover:w-full"></span>
                  </span>
                </Link>
              </div>
            </div>
          </div>

          <Link to="/savoir-faire" className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-black transition-colors py-4">SAVOIR-FAIRE</Link>
          <a href="/#heritage" className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-black transition-colors py-4">HÉRITAGE</a>
          <a href="/#journal" className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-black transition-colors py-4">JOURNAL</a>
        </nav>

        <div className="flex items-center gap-6">
          <div className="hidden md:flex items-center gap-4 text-xs font-medium tracking-widest uppercase text-gray-500 mr-4">
            <button onClick={toggleLanguage} className="hover:text-black transition-colors" title="Changer de langue">
              {language}
            </button>
            <span className="text-gray-300">|</span>
            <button onClick={toggleCurrency} className="hover:text-black transition-colors" title="Changer de devise">
              {currency}
            </button>
          </div>
          <button onClick={() => setSearchOpen(true)} className="hover:text-black transition-colors" aria-label="Recherche">
            <Search strokeWidth={1} size={20} className="text-gray-900" />
          </button>
          
          {user ? (
            <div className="relative group cursor-pointer">
              <User strokeWidth={1} size={20} className="text-gray-900" />
              <div className="absolute top-full right-0 mt-2 w-40 bg-background shadow-lg border border-border/20 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 flex flex-col py-2">
                <span className="text-xs text-center text-gray-800 mb-2 truncate px-2">{user.firstname}</span>
                <Link to="/profile" className="text-xs text-center uppercase tracking-[0.1em] text-gray-800 hover:text-black py-2 hover:bg-gray-50">Mon Compte</Link>
                <button onClick={logout} className="text-xs uppercase tracking-[0.1em] text-gray-800 hover:text-black py-2 hover:bg-gray-50">Déconnexion</button>
              </div>
            </div>
          ) : (
            <Link to="/login" className="hover:text-black transition-colors" aria-label="Connexion">
              <User strokeWidth={1} size={20} className="text-gray-900" />
            </Link>
          )}

          <button onClick={toggleCart} className="hover:text-black transition-colors flex items-center gap-2" aria-label="Panier">
            <ShoppingBag strokeWidth={1} size={20} className="text-gray-900" />
            <span className="text-xs tracking-widest text-gray-900">({totalItems()})</span>
          </button>
        </div>
      </div>
    </header>
    <SearchModal isOpen={searchOpen} onClose={() => setSearchOpen(false)} />
    </>
  );
}