import { Link } from "@tanstack/react-router";
import { useCartStore } from "@/store/cart";
import { useState } from "react";
import { useQuery } from "@tanstack/react-query";

const Linkedin = (props: React.SVGProps<SVGSVGElement>) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" {...props}>
    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
    <rect width="4" height="12" x="2" y="9" />
    <circle cx="4" cy="4" r="2" />
  </svg>
);

const Facebook = (props: React.SVGProps<SVGSVGElement>) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" {...props}>
    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
  </svg>
);

const Instagram = (props: React.SVGProps<SVGSVGElement>) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" {...props}>
    <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
  </svg>
);

import { apiFetch } from "@/lib/api";

const fetchFooterSettings = async () => {
  const response = await apiFetch(`/settings/footer`);
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
};

import { useTranslation } from "react-i18next";

export function Footer() {
  const { toggleCart } = useCartStore();
  const [email, setEmail] = useState('');
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [status, setStatus] = useState<{ type: 'success' | 'error', message: string } | null>(null);
  const { t, i18n } = useTranslation();

  const { data: settings, isLoading, isError } = useQuery({
    queryKey: ['footerSettings', i18n.language],
    queryFn: fetchFooterSettings,
  });

  const handleNewsletterSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    if (!email) return;

    setIsSubmitting(true);
    setStatus(null);

    try {
      const response = await apiFetch(`/newsletter`, {
        method: 'POST',
        body: JSON.stringify({ email })
      });

      const data = await response.json();

      if (response.ok) {
        setStatus({ type: 'success', message: data.message || t('footer.subscribe_success') });
        setEmail('');
      } else {
        setStatus({ type: 'error', message: data.message || t('footer.subscribe_error') });
      }
    } catch (error) {
      setStatus({ type: 'error', message: t('footer.network_error') });
    } finally {
      setIsSubmitting(false);
    }
  };

  const defaultDescription = i18n.language === 'en'
    ? "The embodiment of Black Excellence. Exceptional footwear house: handmade leather loafers, sneakers, and shoes crafted in Côte d'Ivoire."
    : "L'incarnation de la Black Excellence. Maison de souliers d'exception : mocassins, tennis et souliers en cuir façonnés artisanalement en Côte d'Ivoire.";
  const defaultCopyright = i18n.language === 'en'
    ? `© ${new Date().getFullYear()} Astrani LLC. All rights reserved.`
    : `© ${new Date().getFullYear()} Astrani SARL. Tous droits réservés.`;

  const defaultColumns = i18n.language === 'en' ? [
    {
      title: "Boutique", links: [
        { label: t('footer.all_collection', 'All Collection'), url: "/collection" },
        { label: t('footer.men_loafers', 'Men Loafers'), url: "/collection?category=homme" },
        { label: t('footer.my_cart', 'My Cart'), action: toggleCart },
      ]
    },
    {
      title: "The House", links: [
        { label: t('footer.our_story', 'Our Story'), url: "/la-marque" },
        { label: t('footer.craftsmanship', 'Craftsmanship'), url: "/la-marque" },
        { label: t('footer.contact_us', 'Contact Us'), url: "/contact" }
      ]
    },
    {
      title: "Help & Services", links: [
        { label: t('footer.suivi_commande', 'Order Tracking'), url: "/suivi-commande" },
        { label: t('footer.size_guide', 'Size Guide'), url: "/guide-des-tailles" },
        { label: t('footer.shipping_returns', 'Shipping & Returns'), url: "/cgv" },
      ]
    },
  ] : [
    {
      title: "Boutique", links: [
        { label: t('footer.all_collection', 'Toute la collection'), url: "/collection" },
        { label: t('footer.men_loafers', 'Mocassins Homme'), url: "/collection?category=homme" },
        { label: t('footer.my_cart', 'Suivre mon panier'), action: toggleCart },
      ]
    },
    {
      title: "La Maison", links: [
        { label: t('footer.our_story', 'Notre histoire'), url: "/la-marque" },
        { label: t('footer.craftsmanship', 'Le Savoir-Faire'), url: "/la-marque" },
        { label: t('footer.contact_us', 'Nous contacter'), url: "/contact" }
      ]
    },
    {
      title: "Aide & Services", links: [
        { label: t('footer.suivi_commande', 'Suivi de commande'), url: "/suivi-commande" },
        { label: t('footer.size_guide', 'Guide des tailles'), url: "/guide-des-tailles" },
        { label: t('footer.shipping_returns', 'Livraison & Retours'), url: "/cgv" },
      ]
    },
  ];

  const defaultSocials = [
    { platform: "Instagram", url: "https://www.instagram.com/astranishoes?igsh=MTFlczdpZ2hoeTdzZA==" },
    { platform: "Facebook", url: "https://www.facebook.com/share/1GQ6yhrtCD/?mibextid=wwXIfr" },
    { platform: "Linkedin", url: "https://www.linkedin.com/company/astranigroup/" },
  ];

  const defaultBottomLinks = i18n.language === 'en' ? [
    { label: t('footer.legal_notice', 'Legal Notice'), url: "/mentions-legales" },
    { label: t('footer.privacy_policy', 'Privacy Policy'), url: "/politique-confidentialite" },
    { label: t('footer.cookie_management', 'Cookie Management'), url: "/cookies" },
    { label: t('footer.terms', 'Terms & Conditions'), url: "/cgv" },
  ] : [
    { label: t('footer.legal_notice', 'Mentions légales'), url: "/mentions-legales" },
    { label: t('footer.privacy_policy', 'Politique de confidentialité'), url: "/politique-confidentialite" },
    { label: t('footer.cookie_management', 'Gestion des cookies'), url: "/cookies" },
    { label: t('footer.terms', 'Conditions Générales de Vente'), url: "/cgv" },
  ];

  // Detect if remote API returned the obsolete 2024 initial mockup seed (Pages utiles / 2024)
  const isLegacyColumns = settings?.columns_data?.some((col: any) =>
    col.title === 'Pages utiles' || col.title === 'Maison' || col.title === 'Service'
  );
  const isLegacyCopyright = settings?.copyright_text?.includes('2024');
  const isLegacyDescription = settings?.brand_description?.includes('du Black Excellence');
  const isLegacyBottomLinks = settings?.bottom_links?.some((bl: any) =>
    bl.label === 'Confidentialité' || bl.label === 'Cookies' || bl.label === 'CGV'
  );

  const description = (!isLegacyDescription && settings?.brand_description) ? settings.brand_description : defaultDescription;
  const copyright = (!isLegacyCopyright && settings?.copyright_text) ? settings.copyright_text : defaultCopyright;
  const columns = (!isLegacyColumns && settings?.columns_data && settings.columns_data.length > 0) ? settings.columns_data : defaultColumns;
  const socials = (settings?.social_links && settings.social_links.length > 0) ? settings.social_links : defaultSocials;
  const bottomLinks = (!isLegacyBottomLinks && settings?.bottom_links && settings.bottom_links.length > 0) ? settings.bottom_links : defaultBottomLinks;

  const getSocialIcon = (platform: string) => {
    const name = platform.toLowerCase();
    if (name.includes('linkedin')) return <Linkedin width={16} height={16} />;
    if (name.includes('facebook')) return <Facebook width={16} height={16} />;
    if (name.includes('instagram')) return <Instagram width={16} height={16} />;
    return <span className="text-[10px]">{platform}</span>;
  };

  return (
    <footer className="w-full bg-espresso text-cream px-6 md:px-12 pt-32 pb-12">
      <div className="mx-auto max-w-[1400px]">
        <div className="grid md:grid-cols-5 gap-16 pb-20 border-b border-cream/10">
          <div className="md:col-span-2">
            <Link to="/" className="inline-block mb-6 hover:opacity-80 transition-opacity">
              <span translate="no" className="notranslate font-serif text-3xl md:text-4xl tracking-[0.25em] text-cream uppercase block">
                ASTRANI
              </span>
              <span className="text-[9px] uppercase tracking-[0.35em] text-[#d4af37] font-medium block mt-1">
                {t('footer.subtitle', "Maison de Souliers d'Exception")}
              </span>
            </Link>
            <p className="text-sm text-cream/70 max-w-sm leading-relaxed font-light mb-8">
              {description}
            </p>

            <div className="max-w-md border-t border-cream/15 pt-6">
              <p className="text-[10px] uppercase tracking-[0.25em] text-[#d4af37] font-medium mb-1">{t('footer.privilege', 'Privilège Client')}</p>
              <p className="font-serif text-base text-cream mb-1">{t('footer.discount_title', 'Recevez -10 % sur votre première commande')}</p>
              <p className="text-xs text-cream/60 font-light mb-4 leading-relaxed">
                {t('footer.discount_desc', 'Inscrivez-vous pour découvrir en avant-première nos créations artisanales et éditions limitées.')}
              </p>
              <form onSubmit={handleNewsletterSubmit} className="flex border-b border-cream/30 relative transition-colors focus-within:border-cognac">
                <input
                  type="email"
                  placeholder={t('footer.newsletter_placeholder')}
                  required
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                  className="flex-1 bg-transparent py-3 text-sm placeholder:text-cream/40 focus:outline-none text-cream"
                />
                <button
                  type="submit"
                  disabled={isSubmitting}
                  className="text-xs uppercase tracking-[0.2em] px-4 hover:text-[#d4af37] transition-colors disabled:opacity-50 font-medium"
                >
                  {isSubmitting ? '...' : t('footer.subscribe')}
                </button>
              </form>
              <p className="text-[10px] text-cream/40 mt-2 font-light leading-normal">
                {t('footer.consent', 'En vous abonnant, vous acceptez de recevoir nos communications. Désinscription possible à tout moment.')}
              </p>
              {status && (
                <p className={`mt-3 text-xs tracking-wide ${status.type === 'success' ? 'text-green-400' : 'text-red-400'}`}>
                  {status.message}
                </p>
              )}
            </div>
          </div>
          {columns.map((c: any) => (
            <div key={c.title}>
              <p className="text-xs uppercase tracking-[0.25em] mb-6 text-cream/90 font-medium">{c.title}</p>
              <ul className="space-y-3.5 text-sm font-light text-cream/75">
                {c.links.map((x: any) => (
                  <li key={x.label}>
                    {x.url && x.url !== '#panier' ? (
                      <Link to={x.url} className="hover:text-cognac transition-colors">{x.label}</Link>
                    ) : (
                      <button onClick={toggleCart} className="hover:text-cognac transition-colors">{x.label}</button>
                    )}
                  </li>
                ))}
              </ul>
            </div>
          ))}
        </div>
        <div className="flex flex-col md:flex-row justify-between items-center gap-8 pt-10 text-[10px] uppercase tracking-[0.3em] text-cream/50">
          <p>{copyright}</p>
          <div className="flex gap-8 items-center">
            {socials.map((s: any) => (
              <a key={s.platform} href={s.url} className="hover:text-cognac transition-colors" target="_blank" rel="noopener noreferrer">
                {getSocialIcon(s.platform)}
              </a>
            ))}
          </div>
          <div className="flex flex-col items-center md:items-end gap-2">
            <div className="flex flex-wrap justify-center gap-6">
              {bottomLinks.map((bl: any) => (
                <Link key={bl.label} to={bl.url} className="hover:text-cognac transition-colors">
                  {bl.label}
                </Link>
              ))}
            </div>
            <a href="https://api.group-astrani.com/admin" target="_blank" rel="noopener noreferrer" className="hover:text-cognac transition-colors opacity-60 text-[9px]">
              {t('footer.admin', 'Administration')}
            </a>
          </div>
        </div>
      </div>
    </footer>
  );
}
