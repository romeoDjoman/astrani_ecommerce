import { useEffect, useState } from 'react';

const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";

export function DynamicPage({ slug }: { slug: string }) {
  const [page, setPage] = useState<{title: string, content: string} | null>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetch(`${API_URL}/pages/${slug}`)
      .then(res => {
        if (!res.ok) throw new Error('Page not found');
        return res.json();
      })
      .then(data => {
        setPage(data);
        document.title = `Astrani | ${data.title}`;
        setLoading(false);
      })
      .catch(err => {
        console.error(err);
        setLoading(false);
      });
  }, [slug]);

  return (
    <div className="min-h-screen bg-background text-foreground pt-32">
      <main className="max-w-[1000px] mx-auto px-6 md:px-10 py-12 md:py-24">
        {loading ? (
           <div className="animate-pulse flex space-x-4">
             <div className="flex-1 space-y-6 py-1">
               <div className="h-10 bg-muted rounded w-3/4 mb-12"></div>
               <div className="space-y-4">
                 <div className="h-4 bg-muted rounded"></div>
                 <div className="h-4 bg-muted rounded"></div>
                 <div className="h-4 bg-muted rounded"></div>
                 <div className="h-4 bg-muted rounded w-5/6"></div>
               </div>
             </div>
           </div>
        ) : page ? (
          <>
            <h1 className="font-serif text-4xl md:text-5xl mb-12 leading-tight">{page.title}</h1>
            <div 
              className="prose prose-sm md:prose-base text-foreground/80 leading-loose space-y-6" 
              dangerouslySetInnerHTML={{ __html: page.content }}
            />
          </>
        ) : (
          <h1 className="font-serif text-3xl">Page introuvable.</h1>
        )}
      </main>
    </div>
  );
}
