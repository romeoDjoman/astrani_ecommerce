import { useEffect, useState, useRef } from 'react';
import { Link } from '@tanstack/react-router';
import { apiFetch } from '@/lib/api';
import { sanitizeHtml } from '@/lib/sanitize';
import { useTranslation } from 'react-i18next';
import { useConfigStore } from '@/store/config';

interface PageData {
  title: string;
  content: Array<{ type: string; data: any }> | string;
}

interface TocItem {
  id: string;
  text: string;
  level: number;
}

function buildToc(html: string): TocItem[] {
  const parser = new DOMParser();
  const doc = parser.parseFromString(html, 'text/html');
  const headings = Array.from(doc.querySelectorAll('h2, h3'));
  return headings.map((el, i) => ({
    id: `heading-${i}`,
    text: el.textContent?.replace(/^\d+\.?\d*\.?\s*/, '').trim() || '',
    level: el.tagName === 'H2' ? 2 : 3,
  }));
}

function addIdsToHeadings(html: string): string {
  let index = 0;
  return html.replace(/<h([23])[^>]*>/g, (match) => {
    const tag = `<h${match[2]}`;
    const rest = match.slice(tag.length);
    const result = `${tag} id="heading-${index}"${rest}`;
    index++;
    return result;
  });
}

export function LegalPage({ slug }: { slug: string }) {
  const { t } = useTranslation();
  const { language } = useConfigStore();
  const [page, setPage] = useState<PageData | null>(null);
  const [loading, setLoading] = useState(true);
  const [toc, setToc] = useState<TocItem[]>([]);
  const [activeId, setActiveId] = useState('');
  const contentRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    setLoading(true);
    apiFetch(`/pages/${slug}`)
      .then(res => {
        if (!res.ok) throw new Error('Page not found');
        return res.json();
      })
      .then((data: PageData) => {
        setPage(data);
        document.title = `Astrani | ${data.title}`;

        let rawHtml = '';
        if (typeof data.content === 'string') {
          rawHtml = data.content;
        } else if (Array.isArray(data.content)) {
          const richBlock = data.content.find(b => b.type === 'rich_text' || b.type === 'text_media_split');
          rawHtml = richBlock?.data?.content || '';
        }
        
        if (rawHtml) {
          const items = buildToc(rawHtml);
          setToc(items);
        }
        setLoading(false);
      })
      .catch(() => {
        if (slug === 'guide-des-tailles') {
          const isEn = language === 'en';
          const defaultData: PageData = {
            title: isEn ? 'Size & Fit Guide' : 'Guide des Tailles',
            content: isEn 
              ? "<h1>Size &amp; Fit Guide</h1><p><em>Maison ASTRANI • Master Craftsmanship</em></p><div style=\"background: rgba(228, 222, 213, 0.45); padding: 1.5rem; border-left: 3px solid #8B5A2B; margin: 2rem 0;\"><p style=\"font-size: 1.1rem; font-style: italic; margin: 0; line-height: 1.8;\"><strong>Important Notice:</strong> Our official interactive Size and Measurement Guide is currently being prepared and will be available very soon to assist you with the highest precision in selecting your exceptional footwear.</p></div><h2>European Sizing Standard</h2><p>All ASTRANI shoes and loafers are crafted in accordance with standard European sizing (EU). We recommend selecting your customary European shoe size for all silhouettes.</p><h2>How to Measure Your Foot</h2><p>While our interactive tool is being finalized, our master artisans recommend the following method:</p><ol><li>Place a sheet of blank paper on a hard floor against a straight wall.</li><li>Stand upright with your bare foot flat and your heel touching the wall.</li><li>Mark the longest point of your foot with a pencil.</li><li>Measure the distance from the wall to the mark in centimeters.</li></ol><h2>Personalized Advice &amp; Concierge</h2><p>Should you hesitate between two sizes or wish for tailored guidance regarding a specific silhouette, our concierge service is at your complete disposal:</p><ul><li>Via WhatsApp: direct assistance from our advisors.</li><li>Via email: <strong>contact@group-astrani.com</strong></li></ul>"
              : "<h1>Guide des Tailles &amp; Pointures</h1><p><em>Maison ASTRANI • Savoir-Faire d'Artisanat</em></p><div style=\"background: rgba(228, 222, 213, 0.45); padding: 1.5rem; border-left: 3px solid #8B5A2B; margin: 2rem 0;\"><p style=\"font-size: 1.1rem; font-style: italic; margin: 0; line-height: 1.8;\"><strong>Information importante :</strong> Notre guide interactif officiel des pointures et des mesures d'atelier est actuellement en cours d'élaboration et sera disponible très prochainement afin de vous accompagner avec la plus grande précision dans le choix de vos souliers.</p></div><h2>Chaussant &amp; Pointures Européennes</h2><p>Tous les souliers et mocassins ASTRANI sont façonnés dans le respect des pointures standard européennes (EU). Nous vous recommandons de choisir votre pointure habituelle pour l'ensemble de nos silhouettes.</p><h2>Comment mesurer votre pied</h2><p>En attendant la mise en ligne complète de notre guide interactif, nos maîtres artisans vous conseillent la méthode suivante :</p><ol><li>Placez une feuille de papier blanc au sol contre un mur droit.</li><li>Posez votre pied nu bien à plat sur la feuille, le talon appuyé contre le mur.</li><li>Tracez un repère précis à l'aide d'un crayon devant l'extrémité de votre orteil le plus long.</li><li>Mesurez avec précision la distance en centimètres entre le bord de la feuille et votre tracé.</li></ol><h2>Conseil personnalisé &amp; Conciergerie</h2><p>Si vous hésitez entre deux pointures ou désirez une recommandation sur mesure selon le cou-de-pied de votre modèle préféré, notre service conciergerie est à votre entière écoute :</p><ul><li>Par WhatsApp : assistance directe et conseils de nos conseillers.</li><li>Par email : <strong>contact@group-astrani.com</strong></li></ul>"
          };
          setPage(defaultData);
          document.title = `Astrani | ${defaultData.title}`;
          setToc(buildToc(defaultData.content as string));
        }
        setLoading(false);
      });
  }, [slug, language]);

  // Intersection observer for active TOC highlight
  useEffect(() => {
    if (!contentRef.current) return;
    const headings = contentRef.current.querySelectorAll('h2[id], h3[id]');
    if (!headings.length) return;

    const observer = new IntersectionObserver(
      (entries) => {
        const visible = entries.filter(e => e.isIntersecting);
        if (visible.length > 0) {
          setActiveId(visible[0].target.id);
        }
      },
      { rootMargin: '-10% 0px -80% 0px' }
    );

    headings.forEach(h => observer.observe(h));
    return () => observer.disconnect();
  }, [page]);

  if (loading) {
    return (
      <div className="legal-loading">
        <div className="legal-skeleton-title" />
        <div className="legal-skeleton-line" />
        <div className="legal-skeleton-line" style={{ width: '80%' }} />
        <div className="legal-skeleton-line" style={{ width: '90%' }} />
      </div>
    );
  }

  if (!page) {
    return (
      <div className="legal-not-found">
        <h1>{t('legal.not_found_title', 'Page introuvable')}</h1>
        <p>{t('legal.not_found_desc', "La page « {{slug}} » n'existe pas ou a été supprimée.", { slug })}</p>
        <button onClick={() => window.history.back()}>{t('legal.back', '← Retour')}</button>
      </div>
    );
  }

  // Get the raw HTML content and remove duplicate top h1 if already present
  let rawHtml = '';
  if (typeof page.content === 'string') {
    rawHtml = page.content;
  } else if (Array.isArray(page.content)) {
    const richBlock = page.content.find(b => b.type === 'rich_text' || b.type === 'text_media_split');
    rawHtml = richBlock?.data?.content || '';
  }
  // Strip duplicate <h1> from content since the header already displays page.title
  const cleanedHtml = rawHtml.replace(/<h1[^>]*>[\s\S]*?<\/h1>/gi, '');
  const processedHtml = addIdsToHeadings(cleanedHtml);

  return (
    <div className="min-h-screen bg-cream text-espresso">
      {/* Refined Luxury Header with proper top spacing */}
      <header className="pt-14 pb-12 px-6 md:px-12 text-center border-b border-espresso/10 bg-bone/40">
        <div className="mx-auto max-w-3xl">
          <p className="text-[11px] uppercase tracking-[0.3em] text-cognac mb-3 font-medium">{t('legal.badge', 'Maison Astrani • Information légale')}</p>
          <h1 className="font-serif text-3xl md:text-5xl text-espresso tracking-tight">{page.title}</h1>
          <div className="w-12 h-px bg-cognac mx-auto mt-6" />
        </div>
      </header>

      {/* Content Area */}
      <div className="mx-auto max-w-[1200px] px-6 md:px-12 py-12 md:py-20 flex flex-col md:flex-row gap-12 lg:gap-20 items-start">
        {/* Sticky Sidebar TOC */}
        {toc.length > 0 && (
          <aside className="md:w-72 shrink-0 md:sticky md:top-28 hidden md:block border-l border-espresso/15 pl-6">
            <nav aria-label="Sommaire du document">
              <p className="text-[11px] uppercase tracking-[0.25em] font-medium text-cognac mb-5">{t('legal.toc', 'Sommaire')}</p>
              <ul className="space-y-3">
                {toc.map((item) => (
                  <li key={item.id} className={item.level === 3 ? 'ml-3' : ''}>
                    <a
                      href={`#${item.id}`}
                      className={`text-[13px] leading-snug transition-all block ${
                        activeId === item.id 
                          ? 'text-cognac font-medium translate-x-1' 
                          : 'text-espresso/70 hover:text-espresso font-light'
                      }`}
                      onClick={(e) => {
                        e.preventDefault();
                        document.getElementById(item.id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                      }}
                    >
                      {item.text}
                    </a>
                  </li>
                ))}
              </ul>
            </nav>
          </aside>
        )}

        {/* Main Content */}
        <main className="flex-1 min-w-0" ref={contentRef}>
          {rawHtml ? (
            <div
              className="prose max-w-none [&>*:first-child]:mt-0 [&>*:first-child]:pt-0 [&>*:first-child]:border-t-0"
              dangerouslySetInnerHTML={{ __html: sanitizeHtml(processedHtml) }}
            />
          ) : (
            <p className="text-sm text-espresso/60 tracking-wide">{t('legal.updating', 'Ce document est en cours de mise à jour.')}</p>
          )}
          <div className="mt-16 pt-8 border-t border-espresso/10 flex items-center justify-between">
            <Link 
              to="/" 
              className="text-[11px] uppercase tracking-[0.2em] text-espresso hover:text-cognac transition-colors inline-flex items-center gap-2 font-medium"
            >
              {t('legal.back_home', "← Retour à l'accueil")}
            </Link>
            <Link 
              to="/collection" 
              className="text-[11px] uppercase tracking-[0.2em] text-cognac hover:text-espresso transition-colors inline-flex items-center gap-2 font-medium"
            >
              {t('legal.discover_shoes', 'Découvrir nos souliers →')}
            </Link>
          </div>
        </main>
      </div>
    </div>
  );
}
