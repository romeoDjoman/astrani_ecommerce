import { Link } from "@tanstack/react-router";
import { useCartStore } from "@/store/cart";
import { useAuthStore } from "@/store/auth";
import { Search, User, ShoppingBag, Menu, X } from "lucide-react";
import { useState, useEffect } from "react";
import { SearchModal } from "./SearchModal";
import { useConfigStore } from "@/store/config";
import { useTranslation } from "react-i18next";
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from "@/components/ui/dropdown-menu";

export function SiteNav() {
  const { toggleCart, totalItems } = useCartStore();
  const { user, logout } = useAuthStore();
  const { language, currency, setLanguage, setCurrency } = useConfigStore();
  const { t } = useTranslation();

  const toggleLanguage = () => {
    setLanguage(language === "fr" ? "en" : "fr");
  };

  const toggleCurrency = () => {
    if (currency === "FCFA") setCurrency("EUR");
    else if (currency === "EUR") setCurrency("USD");
    else setCurrency("FCFA");
  };
  const [collectionOpen, setCollectionOpen] = useState(false);
  const [searchOpen, setSearchOpen] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  // Close mobile menu on Escape key
  useEffect(() => {
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === "Escape" && mobileMenuOpen) {
        setMobileMenuOpen(false);
      }
    };
    document.addEventListener("keydown", handleKeyDown);
    return () => document.removeEventListener("keydown", handleKeyDown);
  }, [mobileMenuOpen]);

  // Prevent scrolling when mobile menu is open
  useEffect(() => {
    if (mobileMenuOpen) {
      document.body.style.overflow = "hidden";
    } else {
      document.body.style.overflow = "unset";
    }
    return () => {
      document.body.style.overflow = "unset";
    };
  }, [mobileMenuOpen]);

  return (
    <>
      <header className="fixed top-0 z-50 w-full backdrop-blur-md bg-background/90 border-b border-border/40 text-gray-900">
        <div className="mx-auto flex max-w-[1400px] items-center justify-between px-6 md:px-10 py-5">
          <div className="flex items-center gap-4">
            <button
              className="md:hidden hover:text-black transition-colors"
              onClick={() => setMobileMenuOpen(true)}
              aria-expanded={mobileMenuOpen}
              aria-controls="mobile-menu"
              aria-label="Ouvrir le menu de navigation"
            >
              <Menu strokeWidth={1.5} size={24} className="text-gray-900" />
            </button>
            <Link to="/" className="font-serif text-2xl tracking-widest text-foreground">
              ASTRANI
            </Link>
          </div>

          <nav className="hidden md:flex items-center gap-10">
            {/* COLLECTION DROPDOWN */}
            <div
              className="relative"
              onMouseEnter={() => setCollectionOpen(true)}
              onMouseLeave={() => setCollectionOpen(false)}
            >
              <Link
                to="/collection"
                className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-mustard transition-colors py-4 inline-block"
                activeProps={{ className: "text-mustard font-semibold" }}
              >
                {t('nav.collection')}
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
                    search={{ category: "homme" }}
                    className="py-3 px-4 hover:bg-black/5 hover:text-mustard text-gray-800 transition-colors relative group"
                  >
                    <span className="relative inline-block">
                      {t('nav.homme')}
                      <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-mustard transition-all duration-300 group-hover:w-full"></span>
                    </span>
                  </Link>
                  <Link
                    to="/collection"
                    search={{ category: "femme" }}
                    className="py-3 px-4 hover:bg-black/5 hover:text-mustard text-gray-800 transition-colors relative group"
                  >
                    <span className="relative inline-block">
                      {t('nav.femme')}
                      <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-mustard transition-all duration-300 group-hover:w-full"></span>
                    </span>
                  </Link>
                  <Link
                    to="/promotions"
                    className="py-3 px-4 hover:bg-black/5 hover:text-mustard text-gray-800 transition-colors relative group"
                  >
                    <span className="relative inline-block">
                      {t('nav.promotion')}
                      <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-mustard transition-all duration-300 group-hover:w-full"></span>
                    </span>
                  </Link>
                </div>
              </div>
            </div>

            <Link
              to="/la-marque"
              className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-mustard transition-colors py-4"
              activeProps={{ className: "text-mustard font-semibold" }}
            >
              {t('nav.la_marque')}
            </Link>
            <Link
              to="/partenaires"
              className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-mustard transition-colors py-4"
              activeProps={{ className: "text-mustard font-semibold" }}
            >
              {t('nav.partenaires', 'PARTENAIRES')}
            </Link>
            <Link
              to="/contact"
              className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-mustard transition-colors py-4"
              activeProps={{ className: "text-mustard font-semibold" }}
            >
              {t('nav.contact', 'CONTACT')}
            </Link>
          </nav>

          <div className="flex items-center gap-6">
            <div className="hidden md:flex items-center gap-3 mr-4">
              <DropdownMenu>
                <DropdownMenuTrigger className="bg-[#D4AF37] text-white hover:bg-[#b5952f] transition-colors px-3 py-1.5 rounded-sm text-[10px] font-semibold tracking-widest uppercase outline-none">
                  {language}
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end" className="min-w-[80px]">
                  <DropdownMenuItem onClick={() => setLanguage('fr')} className="text-xs uppercase tracking-widest cursor-pointer">
                    FR
                  </DropdownMenuItem>
                  <DropdownMenuItem onClick={() => setLanguage('en')} className="text-xs uppercase tracking-widest cursor-pointer">
                    EN
                  </DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenu>

              <DropdownMenu>
                <DropdownMenuTrigger className="bg-[#D4AF37] text-white hover:bg-[#b5952f] transition-colors px-3 py-1.5 rounded-sm text-[10px] font-semibold tracking-widest uppercase outline-none">
                  {currency}
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end" className="min-w-[80px]">
                  <DropdownMenuItem onClick={() => setCurrency('FCFA')} className="text-xs uppercase tracking-widest cursor-pointer">
                    FCFA
                  </DropdownMenuItem>
                  <DropdownMenuItem onClick={() => setCurrency('EUR')} className="text-xs uppercase tracking-widest cursor-pointer">
                    EUR
                  </DropdownMenuItem>
                  <DropdownMenuItem onClick={() => setCurrency('USD')} className="text-xs uppercase tracking-widest cursor-pointer">
                    USD
                  </DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenu>
            </div>
            <button onClick={() => setSearchOpen(true)} className="hover:text-black transition-colors" aria-label="Recherche">
              <Search strokeWidth={1} size={20} className="text-gray-900" />
            </button>

            {user ? (
              <div className="relative group cursor-pointer hidden sm:block">
                <User strokeWidth={1} size={20} className="text-gray-900" />
                <div className="absolute top-full right-0 mt-2 w-40 bg-background shadow-lg border border-border/20 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 flex flex-col py-2">
                  <span className="text-xs text-center text-gray-800 mb-2 truncate px-2">{user.firstname}</span>
                  <Link
                    to="/profile"
                    className="text-xs text-center uppercase tracking-[0.1em] text-gray-800 hover:text-black py-2 hover:bg-gray-50"
                  >
                    {t('common.profile', 'Mon Compte')}
                  </Link>
                  <Link
                    to="/profile/orders"
                    className="text-xs text-center uppercase tracking-[0.1em] text-gray-800 hover:text-black py-2 hover:bg-gray-50"
                  >
                    {t('common.my_orders')}
                  </Link>
                  <button
                    onClick={logout}
                    className="text-xs uppercase tracking-[0.1em] text-gray-800 hover:text-black py-2 hover:bg-gray-50"
                  >
                    {t('common.logout', 'Déconnexion')}
                  </button>
                </div>
              </div>
            ) : (
              <Link to="/login" className="hover:text-black transition-colors hidden sm:block" aria-label="Connexion">
                <User strokeWidth={1} size={20} className="text-gray-900" />
              </Link>
            )}

            <button onClick={toggleCart} className="hover:text-mustard transition-colors flex items-center gap-2" aria-label="Panier">
              <ShoppingBag strokeWidth={1} size={20} className="text-gray-900 hover:text-mustard transition-colors" />
              <span className="text-xs tracking-widest text-gray-900">({totalItems()})</span>
            </button>
          </div>
        </div>
      </header>

      {/* Mobile Navigation Overlay */}
      <div
        id="mobile-menu"
        className={`fixed inset-0 z-[60] bg-background transform transition-transform duration-300 ease-in-out flex flex-col md:hidden ${
          mobileMenuOpen ? "translate-x-0" : "-translate-x-full"
        }`}
        aria-hidden={!mobileMenuOpen}
        role="dialog"
        aria-label="Menu principal"
      >
        <div className="flex items-center justify-between px-6 py-5 border-b border-border/40">
          <Link
            to="/"
            className="font-serif text-2xl tracking-widest text-foreground"
            onClick={() => setMobileMenuOpen(false)}
          >
            ASTRANI
          </Link>
          <button
            onClick={() => setMobileMenuOpen(false)}
            aria-label="Fermer le menu"
            className="hover:text-black transition-colors"
          >
            <X strokeWidth={1.5} size={24} className="text-gray-900" />
          </button>
        </div>

        <div className="flex flex-col px-6 py-8 gap-8 overflow-y-auto">
          <div className="flex flex-col gap-4">
            <span className="text-sm tracking-[0.15em] uppercase text-gray-500 font-semibold">{t('nav.collection')}</span>
            <div className="flex flex-col gap-4 pl-4 border-l border-border/40">
              <Link
                to="/collection"
                search={{ category: "homme" }}
                onClick={() => setMobileMenuOpen(false)}
                className="text-lg tracking-widest uppercase text-gray-800 hover:text-mustard"
                activeProps={{ className: "text-mustard font-semibold" }}
              >
                {t('nav.homme')}
              </Link>
              <Link
                to="/collection"
                search={{ category: "femme" }}
                onClick={() => setMobileMenuOpen(false)}
                className="text-lg tracking-widest uppercase text-gray-800 hover:text-mustard"
                activeProps={{ className: "text-mustard font-semibold" }}
              >
                {t('nav.femme')}
              </Link>
              <Link
                to="/promotions"
                onClick={() => setMobileMenuOpen(false)}
                className="text-lg tracking-widest uppercase text-gray-800 hover:text-mustard"
                activeProps={{ className: "text-mustard font-semibold" }}
              >
                {t('nav.promotion')}
              </Link>
            </div>
          </div>

          <Link
            to="/la-marque"
            onClick={() => setMobileMenuOpen(false)}
            className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-mustard font-semibold"
            activeProps={{ className: "text-mustard" }}
          >
            {t('nav.la_marque')}
          </Link>
          <Link
            to="/partenaires"
            onClick={() => setMobileMenuOpen(false)}
            className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-mustard font-semibold"
            activeProps={{ className: "text-mustard" }}
          >
            {t('nav.partenaires', 'PARTENAIRES')}
          </Link>
          <Link
            to="/contact"
            onClick={() => setMobileMenuOpen(false)}
            className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-mustard font-semibold"
            activeProps={{ className: "text-mustard" }}
          >
            {t('nav.contact', 'CONTACT')}
          </Link>
          
          <div className="h-px bg-border/40 my-2"></div>
          
          {user ? (
            <div className="flex flex-col gap-4">
              <span className="text-sm tracking-[0.15em] uppercase text-gray-500 font-semibold">{t('common.my_account')}</span>
              <div className="flex flex-col gap-4 pl-4 border-l border-border/40">
                <Link
                  to="/profile"
                  onClick={() => setMobileMenuOpen(false)}
                  className="text-lg tracking-widest uppercase text-gray-800 hover:text-black"
                >
                  {t('common.profile_of')} {user.firstname}
                </Link>
                <Link
                  to="/profile/orders"
                  onClick={() => setMobileMenuOpen(false)}
                  className="text-lg tracking-widest uppercase text-gray-800 hover:text-black"
                >
                  {t('common.my_orders')}
                </Link>
                <button
                  onClick={() => {
                    logout();
                    setMobileMenuOpen(false);
                  }}
                  className="text-left text-lg tracking-widest uppercase text-gray-800 hover:text-black"
                >
                  {t('common.logout', 'Déconnexion')}
                </button>
              </div>
            </div>
          ) : (
            <Link
              to="/login"
              onClick={() => setMobileMenuOpen(false)}
              className="text-sm tracking-[0.15em] uppercase text-gray-800 hover:text-black font-semibold"
            >
              {t('common.login')} / {t('common.register')}
            </Link>
          )}

          <div className="mt-4 flex gap-4 pt-8 border-t border-border/40">
            <DropdownMenu>
              <DropdownMenuTrigger className="bg-[#D4AF37] text-white hover:bg-[#b5952f] transition-colors px-4 py-2 rounded-sm text-xs font-semibold tracking-widest uppercase outline-none flex-1 text-center">
                {t('common.language')} : {language}
              </DropdownMenuTrigger>
              <DropdownMenuContent align="center" className="min-w-[120px]">
                <DropdownMenuItem onClick={() => setLanguage('fr')} className="text-xs uppercase tracking-widest cursor-pointer justify-center">
                  FR
                </DropdownMenuItem>
                <DropdownMenuItem onClick={() => setLanguage('en')} className="text-xs uppercase tracking-widest cursor-pointer justify-center">
                  EN
                </DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>

            <DropdownMenu>
              <DropdownMenuTrigger className="bg-[#D4AF37] text-white hover:bg-[#b5952f] transition-colors px-4 py-2 rounded-sm text-xs font-semibold tracking-widest uppercase outline-none flex-1 text-center">
                {t('common.currency')} : {currency}
              </DropdownMenuTrigger>
              <DropdownMenuContent align="center" className="min-w-[120px]">
                <DropdownMenuItem onClick={() => setCurrency('FCFA')} className="text-xs uppercase tracking-widest cursor-pointer justify-center">
                  FCFA
                </DropdownMenuItem>
                <DropdownMenuItem onClick={() => setCurrency('EUR')} className="text-xs uppercase tracking-widest cursor-pointer justify-center">
                  EUR
                </DropdownMenuItem>
                <DropdownMenuItem onClick={() => setCurrency('USD')} className="text-xs uppercase tracking-widest cursor-pointer justify-center">
                  USD
                </DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </div>
        </div>
      </div>

      <SearchModal isOpen={searchOpen} onClose={() => setSearchOpen(false)} />
    </>
  );
}