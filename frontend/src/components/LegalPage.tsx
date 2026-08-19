import { useEffect, useState, useRef } from 'react';
import { apiFetch } from '@/lib/api';
import { sanitizeHtml } from '@/lib/sanitize';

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

function TableOfContents({ items, activeId }: { items: TocItem[]; activeId: string }) {
  if (items.length === 0) return null;

  return (
    <nav className="legal-toc">
      <p className="legal-toc-title">Sommaire</p>
      <ul>
        {items.map((item) => (
          <li key={item.id} className={item.level === 3 ? 'legal-toc-sub' : ''}>
            <a
              href={`#${item.id}`}
              className={activeId === item.id ? 'active' : ''}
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
  );
}

export function LegalPage({ slug }: { slug: string }) {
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
      .catch(() => setLoading(false));
  }, [slug]);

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
        <h1>Page introuvable</h1>
        <p>La page « {slug} » n'existe pas ou a été supprimée.</p>
        <button onClick={() => window.history.back()}>← Retour</button>
      </div>
    );
  }

  // Get the raw HTML content
  let rawHtml = '';
  if (typeof page.content === 'string') {
    rawHtml = page.content;
  } else if (Array.isArray(page.content)) {
    const richBlock = page.content.find(b => b.type === 'rich_text' || b.type === 'text_media_split');
    rawHtml = richBlock?.data?.content || '';
  }
  const processedHtml = addIdsToHeadings(rawHtml);

  return (
    <div className="min-h-screen bg-cream">
      {/* Hero Header */}
      <header className="pt-32 pb-16 px-6 md:px-12 bg-espresso text-cream text-center">
        <div className="mx-auto max-w-3xl">
          <p className="text-[10px] uppercase tracking-[0.3em] text-cognac mb-4 font-medium">Documents légaux</p>
          <h1 className="font-serif text-4xl md:text-5xl">{page.title}</h1>
          <div className="w-16 h-px bg-cognac mx-auto mt-8 opacity-60" />
        </div>
      </header>

      {/* Content Area */}
      <div className="mx-auto max-w-[1200px] px-6 md:px-12 py-16 md:py-24 flex flex-col md:flex-row gap-12 lg:gap-24 items-start">
        {/* Sticky Sidebar TOC */}
        {toc.length > 0 && (
          <aside className="md:w-64 shrink-0 md:sticky md:top-32 hidden md:block border-l border-espresso/10 pl-6">
            <nav>
              <p className="text-[10px] uppercase tracking-[0.3em] font-medium text-espresso mb-6">Sommaire</p>
              <ul className="space-y-4">
                {toc.map((item) => (
                  <li key={item.id} className={item.level === 3 ? 'ml-4' : ''}>
                    <a
                      href={`#${item.id}`}
                      className={`text-xs uppercase tracking-widest transition-colors ${activeId === item.id ? 'text-cognac font-medium' : 'text-espresso/60 hover:text-espresso'}`}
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
              className="prose prose-neutral max-w-none text-sm text-espresso/80 leading-relaxed font-sans
                prose-headings:font-serif prose-headings:text-espresso prose-headings:font-normal
                prose-h2:text-3xl prose-h2:mt-16 prose-h2:mb-6
                prose-h3:text-xl prose-h3:mt-10 prose-h3:mb-4
                prose-p:mb-6 prose-a:text-cognac hover:prose-a:text-espresso prose-a:transition-colors
                prose-strong:text-espresso prose-strong:font-medium
                prose-ul:list-disc prose-ul:pl-6 prose-li:mb-2
                [&>*:first-child]:mt-0"
              dangerouslySetInnerHTML={{ __html: sanitizeHtml(processedHtml) }}
            />
          ) : (
            <p className="text-sm text-espresso/60 tracking-wide">Ce contenu est en cours de rédaction.</p>
          )}
          <div className="mt-16 pt-8 border-t border-espresso/10">
            <button onClick={() => window.history.back()} className="text-[10px] uppercase tracking-[0.25em] text-espresso hover:text-cognac transition-colors flex items-center gap-2">
              <span className="transition-transform group-hover:-translate-x-1">←</span> Retour
            </button>
          </div>
        </main>
      </div>
    </div>
  );
}
