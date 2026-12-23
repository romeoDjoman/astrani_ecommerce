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
  const { t, i18n } = useTranslation();

  const handleSetLanguage = (lang: "fr" | "en") => {
    setLanguage(lang);
    i18n.changeLanguage(lang);
  };

  const toggleLanguage = () => {
    handleSetLanguage(language === "fr" ? "en" : "fr");
  };

  const toggleCurrency = () => {
    if (currency === "FCFA") setCurrency("EUR");
    else if (currency === "EUR") setCurrency("USD");
    else setCurrency("FCFA");
  };
  const [collectionOpen, setCollectionOpen] = useState(false);
  const [searchOpen, setSearchOpen] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [navVisible, setNavVisible] = useState(true);
  const [lastScrollY, setLastScrollY] = useState(0);

  // Smart mobile scroll: hide on scroll down, reveal on scroll up
  useEffect(() => {
    let ticking = false;

    const handleScroll = () => {
      if (!ticking) {
        window.requestAnimationFrame(() => {
          const currentScrollY = window.scrollY;

          // Always visible near top of page (or iOS rubber-band)
          if (currentScrollY <= 50) {
            setNavVisible(true);
          } else if (currentScrollY > lastScrollY && currentScrollY - lastScrollY > 6) {
            // Scrolling down -> hide navbar on mobile
            setNavVisible(false);
          } else if (currentScrollY < lastScrollY && lastScrollY - currentScrollY > 6) {
            // Scrolling up -> reveal navbar on mobile
            setNavVisible(true);
          }

          setLastScrollY(currentScrollY);
          ticking = false;
        });
        ticking = true;
      }
    };

    window.addEventListener("scroll", handleScroll, { passive: true });
    return () => window.removeEventListener("scroll", handleScroll);
  }, [lastScrollY]);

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

  const isVisibleOnMobile = navVisible || mobileMenuOpen;

  return (
    <>
      <header className={`fixed top-0 z-50 w-full backdrop-blur-xl bg-cream/80 border-b border-espresso/10 transition-transform duration-300 ease-in-out ${
        isVisibleOnMobile ? "translate-y-0" : "-translate-y-full md:translate-y-0"
      }`}>
        <div className="mx-auto flex max-w-[1400px] items-center justify-between px-6 md:px-12 py-3.5 md:py-4">
          <div className="flex items-center gap-6">
            <button
              className="md:hidden text-espresso hover:text-cognac transition-colors"
              onClick={() => setMobileMenuOpen(true)}
              aria-expanded={mobileMenuOpen}
              aria-controls="mobile-menu"
              aria-label="Ouvrir le menu de navigation"
            >
              <Menu strokeWidth={1.5} size={24} />
            </button>
            <Link to="/" className="flex flex-col items-start md:items-center group hover:opacity-80 transition-opacity">
              <span translate="no" className="notranslate font-serif text-2xl md:text-3xl font-medium tracking-[0.2em] text-espresso">
                ASTRANI
              </span>
            </Link>
          </div>

          <nav className="hidden md:flex items-center gap-8 lg:gap-12">
            <Link
              to="/"
              className="text-[13px] font-medium tracking-[0.12em] uppercase text-espresso hover:text-cognac transition-colors py-2"
              activeProps={{ className: "text-cognac font-semibold" }}
              activeOptions={{ exact: true }}
            >
              {t('nav.home', 'ACCUEIL')}
            </Link>

            {/* COLLECTION DROPDOWN */}
            <div
              className="relative"
              onMouseEnter={() => setCollectionOpen(true)}
              onMouseLeave={() => setCollectionOpen(false)}
            >
              <Link
                to="/collection"
                className="text-[13px] font-medium tracking-[0.12em] uppercase text-espresso hover:text-cognac transition-colors py-2 inline-block"
                activeProps={{ className: "text-cognac font-semibold" }}
              >
                {t('nav.collection')}
              </Link>

              {/* Mega-menu / Dropdown */}
              <div
                className={`absolute top-full left-1/2 -translate-x-1/2 mt-0 w-56 bg-cream shadow-2xl border border-espresso/10 transition-all duration-300 ease-out ${
                  collectionOpen ? "opacity-100 visible translate-y-0" : "opacity-0 invisible -translate-y-4"
                }`}
              >
                <div className="flex flex-col py-6 text-center text-xs tracking-[0.2em] uppercase space-y-4">
                  <Link
                    to="/collection"
                    search={{ category: "homme" }}
                    onClick={() => setCollectionOpen(false)}
                    className="py-3 px-4 hover:bg-bone hover:text-cognac text-espresso transition-colors relative group"
                  >
                    <span className="relative inline-block">
                      {t('nav.homme')}
                      <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-cognac transition-all duration-300 group-hover:w-full"></span>
                    </span>
                  </Link>
                  <Link
                    to="/collection"
                    search={{ category: "femme" }}
                    onClick={() => setCollectionOpen(false)}
                    className="py-3 px-4 hover:bg-bone hover:text-cognac text-espresso transition-colors relative group"
                  >
                    <span className="relative inline-block">
                      {t('nav.femme')}
                      <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-cognac transition-all duration-300 group-hover:w-full"></span>
                    </span>
                  </Link>
                  <Link
                    to="/collection"
                    search={{ category: "mixte" }}
                    onClick={() => setCollectionOpen(false)}
                    className="py-3 px-4 hover:bg-bone hover:text-cognac text-espresso transition-colors relative group"
                  >
                    <span className="relative inline-block">Mixte<span className="absolute bottom-0 left-0 w-0 h-[1px] bg-cognac transition-all duration-300 group-hover:w-full"></span></span>
                  </Link>
                  <Link
                    to="/promotions"
                    onClick={() => setCollectionOpen(false)}
                    className="py-3 px-4 hover:bg-bone hover:text-cognac text-espresso transition-colors relative group"
                  >
                    <span className="relative inline-block">
                      {t('nav.promotion')}
                      <span className="absolute bottom-0 left-0 w-0 h-[1px] bg-cognac transition-all duration-300 group-hover:w-full"></span>
                    </span>
                  </Link>
                </div>
              </div>
            </div>

            <Link
              to="/la-marque"
              className="text-[13px] font-medium tracking-[0.12em] uppercase text-espresso hover:text-cognac transition-colors py-2"
              activeProps={{ className: "text-cognac font-semibold" }}
            >
              {t('nav.la_marque')}
            </Link>

            <Link
              to="/contact"
              className="text-[13px] font-medium tracking-[0.12em] uppercase text-espresso hover:text-cognac transition-colors py-2"
              activeProps={{ className: "text-cognac font-semibold" }}
            >
              {t('nav.contact', 'CONTACT')}
            </Link>
          </nav>

          <div className="flex items-center gap-4 lg:gap-6">
            <div className="hidden md:flex items-center gap-2 lg:gap-3 mr-2">
              <DropdownMenu>
                <DropdownMenuTrigger className="bg-transparent border border-espresso/20 text-espresso hover:border-cognac hover:text-cognac transition-colors px-2.5 py-1 rounded-none text-[10px] font-medium tracking-[0.15em] uppercase outline-none">
                  {language}
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end" className="min-w-[80px] rounded-none border-espresso/20 shadow-xl bg-cream">
                  <DropdownMenuItem onClick={() => handleSetLanguage('fr')} className="text-xs uppercase tracking-widest cursor-pointer focus:bg-bone focus:text-espresso">
                    FR
                  </DropdownMenuItem>
                  <DropdownMenuItem onClick={() => handleSetLanguage('en')} className="text-xs uppercase tracking-widest cursor-pointer focus:bg-bone focus:text-espresso">
                    EN
                  </DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenu>

              <DropdownMenu>
                <DropdownMenuTrigger className="bg-transparent border border-espresso/20 text-espresso hover:border-cognac hover:text-cognac transition-colors px-2.5 py-1 rounded-none text-[10px] font-medium tracking-[0.15em] uppercase outline-none">
                  {currency}
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end" className="min-w-[80px] rounded-none border-espresso/20 shadow-xl bg-cream">
                  <DropdownMenuItem onClick={() => setCurrency('FCFA')} className="text-xs uppercase tracking-widest cursor-pointer focus:bg-bone focus:text-espresso">
                    FCFA
                  </DropdownMenuItem>
                  <DropdownMenuItem onClick={() => setCurrency('EUR')} className="text-xs uppercase tracking-widest cursor-pointer focus:bg-bone focus:text-espresso">
                    EUR
                  </DropdownMenuItem>
                  <DropdownMenuItem onClick={() => setCurrency('USD')} className="text-xs uppercase tracking-widest cursor-pointer focus:bg-bone focus:text-espresso">
                    USD
                  </DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenu>
            </div>
            
            <button 
              onClick={() => setSearchOpen(true)} 
              className="text-espresso hover:text-cognac transition-colors flex items-center gap-1.5 p-1" 
              aria-label={t('nav.search', 'Recherche')}
            >
              <Search strokeWidth={1.5} size={20} />
              <span className="hidden xl:inline text-[11px] font-medium tracking-[0.1em] uppercase">{t('nav.search', 'Recherche')}</span>
            </button>

            {user ? (
              <div className="relative group cursor-pointer hidden sm:block">
                <div className="flex items-center gap-1.5 p-1">
                  <User strokeWidth={1.5} size={20} className="text-espresso group-hover:text-cognac transition-colors" />
                  <span className="hidden xl:inline text-[11px] font-medium tracking-[0.1em] uppercase">{t('nav.account', 'Compte')}</span>
                </div>
                <div className="absolute top-full right-0 mt-2 w-48 bg-cream shadow-2xl border border-espresso/10 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 flex flex-col py-4 z-50">
                  <span className="text-xs text-center text-espresso font-medium tracking-wide mb-3 truncate px-4">{user.firstname}</span>
                  <Link
                    to="/profile"
                    className="text-[10px] text-center uppercase tracking-[0.2em] text-espresso hover:text-cognac py-3 hover:bg-bone transition-colors"
                  >
                    {t('common.profile', 'Mon Compte')}
                  </Link>
                  <Link
                    to="/profile/orders"
                    className="text-[10px] text-center uppercase tracking-[0.2em] text-espresso hover:text-cognac py-3 hover:bg-bone transition-colors"
                  >
                    {t('common.my_orders')}
                  </Link>
                  <button
                    onClick={logout}
                    className="text-[10px] text-center uppercase tracking-[0.2em] text-espresso hover:text-cognac py-3 hover:bg-bone transition-colors"
                  >
                    {t('common.logout', 'Déconnexion')}
                  </button>
                </div>
              </div>
            ) : (
              <Link 
                to="/login" 
                className="text-espresso hover:text-cognac transition-colors hidden sm:flex items-center gap-1.5 p-1" 
                aria-label={t('common.login', 'Connexion')}
              >
                <User strokeWidth={1.5} size={20} />
                <span className="hidden xl:inline text-[11px] font-medium tracking-[0.1em] uppercase">{t('nav.account', 'Compte')}</span>
              </Link>
            )}

            <button 
              onClick={toggleCart} 
              className="text-espresso hover:text-cognac transition-colors flex items-center gap-1.5 p-1 group" 
              aria-label={t('nav.cart', 'Panier')}
            >
              <ShoppingBag strokeWidth={1.5} size={20} className="group-hover:text-cognac transition-colors" />
              <span className="hidden xl:inline text-[11px] font-medium tracking-[0.1em] uppercase">{t('nav.cart', 'Panier')}</span>
              <span className="text-[11px] tracking-wider font-semibold">({totalItems()})</span>
            </button>
          </div>
        </div>
      </header>

      {/* Mobile Navigation Overlay */}
      <div
        id="mobile-menu"
        className={`fixed inset-0 z-[60] bg-cream transform transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] flex flex-col md:hidden ${
          mobileMenuOpen ? "translate-x-0" : "-translate-x-full"
        }`}
        aria-hidden={!mobileMenuOpen}
        role="dialog"
        aria-label="Menu principal"
      >
        <div className="flex items-center justify-between px-6 py-5 border-b border-espresso/10">
          <Link
            to="/"
            className="flex flex-col items-start group hover:opacity-80 transition-opacity"
            onClick={() => setMobileMenuOpen(false)}
          >
            <span className="font-serif text-3xl tracking-[0.2em] text-espresso">
              ASTRANI
            </span>
          </Link>
          <button
            onClick={() => setMobileMenuOpen(false)}
            aria-label="Fermer le menu"
            className="text-espresso hover:text-cognac transition-colors"
          >
            <X strokeWidth={1.5} size={24} />
          </button>
        </div>

        <div className="flex flex-col px-6 py-8 gap-8 overflow-y-auto">
          <Link
            to="/"
            onClick={() => setMobileMenuOpen(false)}
            className="text-xs tracking-[0.2em] uppercase text-espresso hover:text-cognac font-medium transition-colors"
            activeProps={{ className: "text-cognac" }}
            activeOptions={{ exact: true }}
          >
            {t('nav.home', 'ACCUEIL')}
          </Link>

          <div className="flex flex-col gap-4">
            <span className="text-xs tracking-[0.2em] uppercase text-espresso/50 font-medium">{t('nav.collection')}</span>
            <div className="flex flex-col gap-6 pl-4 border-l border-espresso/10">
              <Link
                to="/collection"
                search={{ category: "homme" }}
                onClick={() => setMobileMenuOpen(false)}
                className="text-lg font-serif tracking-widest text-espresso hover:text-cognac transition-colors"
                activeProps={{ className: "text-cognac" }}
              >
                {t('nav.homme')}
              </Link>
              <Link
                to="/collection"
                search={{ category: "femme" }}
                onClick={() => setMobileMenuOpen(false)}
                className="text-lg font-serif tracking-widest text-espresso hover:text-cognac transition-colors"
                activeProps={{ className: "text-cognac" }}
              >
                {t('nav.femme')}
              </Link>
              <Link
                to="/collection"
                search={{ category: "mixte" }}
                onClick={() => setMobileMenuOpen(false)}
                className="text-lg font-serif tracking-widest text-espresso hover:text-cognac transition-colors"
              >
                Mixte
              </Link>
              <Link
                to="/promotions"
                onClick={() => setMobileMenuOpen(false)}
                className="text-lg font-serif tracking-widest text-espresso hover:text-cognac transition-colors"
                activeProps={{ className: "text-cognac" }}
              >
                {t('nav.promotion')}
              </Link>
            </div>
          </div>

          <Link
            to="/la-marque"
            onClick={() => setMobileMenuOpen(false)}
            className="text-xs tracking-[0.2em] uppercase text-espresso hover:text-cognac font-medium transition-colors"
            activeProps={{ className: "text-cognac" }}
          >
            {t('nav.la_marque')}
          </Link>

          <Link
            to="/contact"
            onClick={() => setMobileMenuOpen(false)}
            className="text-xs tracking-[0.2em] uppercase text-espresso hover:text-cognac font-medium transition-colors"
            activeProps={{ className: "text-cognac" }}
          >
            {t('nav.contact', 'CONTACT')}
          </Link>
          
          <div className="h-px bg-espresso/10 my-2"></div>
          
          {user ? (
            <div className="flex flex-col gap-4">
              <span className="text-xs tracking-[0.2em] uppercase text-espresso/50 font-medium">{t('common.my_account')}</span>
              <div className="flex flex-col gap-6 pl-4 border-l border-espresso/10">
                <Link
                  to="/profile"
                  onClick={() => setMobileMenuOpen(false)}
                  className="text-lg font-serif tracking-widest text-espresso hover:text-cognac transition-colors"
                >
                  {t('common.profile_of')} {user.firstname}
                </Link>
                <Link
                  to="/profile/orders"
                  onClick={() => setMobileMenuOpen(false)}
                  className="text-lg font-serif tracking-widest text-espresso hover:text-cognac transition-colors"
                >
                  {t('common.my_orders')}
                </Link>
                <button
                  onClick={() => {
                    logout();
                    setMobileMenuOpen(false);
                  }}
                  className="text-left text-lg font-serif tracking-widest text-espresso hover:text-cognac transition-colors"
                >
                  {t('common.logout', 'Déconnexion')}
                </button>
              </div>
            </div>
          ) : (
            <Link
              to="/login"
              onClick={() => setMobileMenuOpen(false)}
              className="text-xs tracking-[0.2em] uppercase text-espresso hover:text-cognac font-medium transition-colors"
            >
              {t('common.login')} / {t('common.register')}
            </Link>
          )}

          <div className="mt-4 flex gap-4 pt-8 border-t border-espresso/10">
            <DropdownMenu>
              <DropdownMenuTrigger className="bg-transparent border border-espresso/20 text-espresso hover:text-cognac hover:border-cognac transition-colors px-4 py-3 rounded-none text-xs font-medium tracking-[0.2em] uppercase outline-none flex-1 text-center">
                {t('common.language')} : {language}
              </DropdownMenuTrigger>
              <DropdownMenuContent align="center" className="min-w-[120px] rounded-none border-espresso/20 shadow-xl bg-cream">
                <DropdownMenuItem onClick={() => handleSetLanguage('fr')} className="text-xs uppercase tracking-widest cursor-pointer justify-center focus:bg-bone focus:text-espresso">
                  FR
                </DropdownMenuItem>
                <DropdownMenuItem onClick={() => handleSetLanguage('en')} className="text-xs uppercase tracking-widest cursor-pointer justify-center focus:bg-bone focus:text-espresso">
                  EN
                </DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>

            <DropdownMenu>
              <DropdownMenuTrigger className="bg-transparent border border-espresso/20 text-espresso hover:text-cognac hover:border-cognac transition-colors px-4 py-3 rounded-none text-xs font-medium tracking-[0.2em] uppercase outline-none flex-1 text-center">
                {t('common.currency')} : {currency}
              </DropdownMenuTrigger>
              <DropdownMenuContent align="center" className="min-w-[120px] rounded-none border-espresso/20 shadow-xl bg-cream">
                <DropdownMenuItem onClick={() => setCurrency('FCFA')} className="text-xs uppercase tracking-widest cursor-pointer justify-center focus:bg-bone focus:text-espresso">
                  FCFA
                </DropdownMenuItem>
                <DropdownMenuItem onClick={() => setCurrency('EUR')} className="text-xs uppercase tracking-widest cursor-pointer justify-center focus:bg-bone focus:text-espresso">
                  EUR
                </DropdownMenuItem>
                <DropdownMenuItem onClick={() => setCurrency('USD')} className="text-xs uppercase tracking-widest cursor-pointer justify-center focus:bg-bone focus:text-espresso">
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
