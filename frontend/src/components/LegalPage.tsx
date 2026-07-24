import { useEffect, useState, useRef } from 'react';
import { apiFetch } from '@/lib/api';
import { sanitizeHtml } from '@/lib/sanitize';

interface PageData {
  title: string;
  content: Array<{ type: string; data: any }>;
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

        // Build TOC from rich_text block
        const richBlock = data.content?.find(b => b.type === 'rich_text' || b.type === 'text_media_split');
        if (richBlock) {
          const rawHtml = richBlock.data?.content || '';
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
  const richBlock = page.content?.find(b => b.type === 'rich_text' || b.type === 'text_media_split');
  const rawHtml = richBlock?.data?.content || '';
  const processedHtml = addIdsToHeadings(rawHtml);

  return (
    <div className="legal-page">
      {/* Hero Header */}
      <header className="legal-hero">
        <div className="legal-hero-inner">
          <p className="legal-hero-eyebrow">Documents légaux</p>
          <h1 className="legal-hero-title">{page.title}</h1>
          <div className="legal-hero-divider" />
        </div>
      </header>

      {/* Content Area */}
      <div className="legal-layout">
        {/* Sticky Sidebar TOC */}
        {toc.length > 0 && (
          <aside className="legal-sidebar">
            <TableOfContents items={toc} activeId={activeId} />
          </aside>
        )}

        {/* Main Content */}
        <main className="legal-content" ref={contentRef}>
          {rawHtml ? (
            <div
              className="legal-prose"
              dangerouslySetInnerHTML={{ __html: sanitizeHtml(processedHtml) }}
            />
          ) : (
            <p className="legal-empty">Ce contenu est en cours de rédaction.</p>
          )}
          <div className="legal-back">
            <button onClick={() => window.history.back()}>← Retour</button>
          </div>
        </main>
      </div>
    </div>
  );
}
