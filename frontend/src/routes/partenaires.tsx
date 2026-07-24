import { createFileRoute } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { useEffect } from "react";
import { FadeIn } from "@/components/FadeIn";
import { sanitizeHtml } from "@/lib/sanitize";
import { API_URL } from '../lib/api';


export const Route = createFileRoute("/partenaires")({
  component: Partenaires,
});

const fetchPartnerSettings = async () => {
  const response = await fetch(`${API_URL}/settings/partners`);
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
};

function Partenaires() {
  useEffect(() => {
    document.title = "Astrani | Partenaires";
    window.scrollTo(0, 0);
  }, []);

  const { data: settings, isLoading } = useQuery({
    queryKey: ["partnerSettings"],
    queryFn: fetchPartnerSettings,
  });

  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-background">
        <p className="text-xs uppercase tracking-[0.3em] text-foreground/50">Chargement...</p>
      </div>
    );
  }

  return (
    <div className="bg-background text-foreground min-h-screen pt-40 pb-32 px-6 md:px-10">
      <div className="mx-auto max-w-4xl">
        <FadeIn>
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6 text-center">Réseau & Collaborations</p>
          <h1 className="font-serif text-5xl md:text-7xl leading-[1.05] mb-24 text-center">
            {settings?.page_title || "L'histoire de nos partenariats"}
          </h1>
        </FadeIn>

        {settings?.page_content && (
          <FadeIn delay={200} direction="up">
            <div 
              className="prose prose-lg md:prose-xl prose-stone max-w-none mx-auto
                         prose-headings:font-serif prose-headings:font-normal prose-headings:mb-6
                         prose-p:leading-relaxed prose-p:mb-8 prose-p:text-foreground/80
                         prose-a:text-accent prose-a:no-underline hover:prose-a:underline
                         prose-strong:font-medium prose-strong:text-foreground
                         prose-ul:list-disc prose-ul:pl-6 prose-ul:mb-8
                         prose-ol:list-decimal prose-ol:pl-6 prose-ol:mb-8
                         prose-blockquote:border-l-accent prose-blockquote:italic prose-blockquote:pl-6 prose-blockquote:font-serif prose-blockquote:text-2xl"
              dangerouslySetInnerHTML={{ __html: sanitizeHtml(settings.page_content) }}
            />
          </FadeIn>
        )}

        {settings?.partners_list && settings.partners_list.length > 0 && (
          <FadeIn delay={400} direction="up" className="mt-32 border-t border-border/40 pt-20">
            <h3 className="text-xs uppercase tracking-[0.3em] text-center mb-16">Ils nous font confiance</h3>
            <div className="flex flex-wrap justify-center items-center gap-12 md:gap-24">
              {settings.partners_list.map((partner: any, i: number) => (
                <div key={i} className="flex flex-col items-center">
                  <img 
                    src={`${import.meta.env.VITE_STORAGE_URL || 'http://localhost:8000/storage'}/${partner.logo}`} 
                    alt={partner.name} 
                    className="h-16 md:h-24 w-auto object-contain grayscale opacity-80" 
                  />
                </div>
              ))}
            </div>
          </FadeIn>
        )}
      </div>
    </div>
  );
}
