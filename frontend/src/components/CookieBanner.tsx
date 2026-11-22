import { useState, useEffect } from 'react';
import { Link } from '@tanstack/react-router';
import { ShieldCheck, X } from 'lucide-react';
import { useTranslation } from 'react-i18next';

export function CookieBanner() {
  const { t } = useTranslation();
  const [isOpen, setIsOpen] = useState(false);

  useEffect(() => {
    const consent = localStorage.getItem('astrani_cookie_consent');
    if (!consent) {
      // Show banner after brief delay
      const timer = setTimeout(() => setIsOpen(true), 1000);
      return () => clearTimeout(timer);
    }
  }, []);

  const handleAccept = () => {
    localStorage.setItem('astrani_cookie_consent', 'accepted');
    setIsOpen(false);
  };

  const handleDecline = () => {
    localStorage.setItem('astrani_cookie_consent', 'declined');
    setIsOpen(false);
  };

  if (!isOpen) return null;

  return (
    <div 
      role="dialog"
      aria-live="polite"
      aria-label={t('cookie_banner.aria_label', 'Gestion des cookies et confidentialité')}
      className="fixed bottom-4 left-4 right-4 md:left-8 md:right-auto md:max-w-md z-50 bg-espresso text-cream p-6 shadow-2xl border border-cream/15 backdrop-blur-md rounded-none"
    >
      <div className="flex items-start justify-between gap-4 mb-3">
        <div className="flex items-center gap-2">
          <ShieldCheck className="w-5 h-5 text-accent shrink-0" />
          <h3 className="font-serif text-lg tracking-wide text-cream">{t('cookie_banner.title', 'Respect de votre vie privée')}</h3>
        </div>
        <button 
          onClick={handleDecline}
          aria-label={t('cookie_banner.decline', 'Refuser')}
          className="text-cream/50 hover:text-cream transition-colors"
        >
          <X className="w-4 h-4" />
        </button>
      </div>

      <p className="text-xs text-cream/75 leading-relaxed font-light mb-6">
        {t('cookie_banner.desc', "La Maison ASTRANI utilise des cookies indispensables au fonctionnement de la boutique (panier, sécurité) et des traceurs anonymisés de mesure d'audience pour parfaire votre expérience. Vous pouvez accepter ou refuser les cookies facultatifs.")}
      </p>

      <div className="flex flex-col sm:flex-row gap-3">
        <button
          onClick={handleAccept}
          className="flex-1 bg-cream text-espresso hover:bg-white px-4 py-2.5 text-[11px] font-medium tracking-[0.15em] uppercase transition-colors text-center shadow-sm"
        >
          {t('cookie_banner.accept_all', 'Tout accepter')}
        </button>
        <button
          onClick={handleDecline}
          className="flex-1 border border-cream/30 text-cream hover:bg-cream/10 px-4 py-2.5 text-[11px] font-medium tracking-[0.15em] uppercase transition-colors text-center"
        >
          {t('cookie_banner.decline', 'Refuser')}
        </button>
      </div>

      <div className="mt-4 pt-3 border-t border-cream/10 text-center sm:text-left">
        <Link 
          to="/cookies" 
          onClick={() => setIsOpen(false)}
          className="text-[10px] text-cream/60 hover:text-accent underline transition-colors"
        >
          {t('cookie_banner.learn_more', 'Consulter notre politique des cookies')}
        </Link>
      </div>
    </div>
  );
}
