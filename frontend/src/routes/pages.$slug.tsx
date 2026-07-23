import { createFileRoute } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { apiFetch } from "@/lib/api";
import { PageBuilder } from "@/components/PageBuilder";
import { useEffect } from "react";

export const Route = createFileRoute("/pages/$slug")({
  component: DynamicPage,
});

function DynamicPage() {
  const { slug } = Route.useParams();

  const { data: page, isLoading, error } = useQuery({
    queryKey: ["page", slug],
    queryFn: async () => {
      const res = await apiFetch(`/pages/${slug}`);
      if (!res.ok) {
        if (res.status === 404) {
          throw new Error("Page introuvable");
        }
        throw new Error("Erreur de chargement");
      }
      return res.json();
    },
  });

  useEffect(() => {
    if (page?.title) {
      document.title = `Astrani | ${page.title}`;
    }
  }, [page]);

  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center bg-background">
        <p className="text-sm uppercase tracking-widest text-muted-foreground animate-pulse">Chargement...</p>
      </div>
    );
  }

  if (error || !page) {
    return (
      <div className="min-h-screen flex flex-col items-center justify-center bg-background px-6">
        <h1 className="font-serif text-4xl mb-4 text-center">Page introuvable</h1>
        <p className="text-muted-foreground text-center">La page "{slug}" n'existe pas ou a été supprimée.</p>
        <button onClick={() => window.history.back()} className="mt-8 border-b border-foreground/50 pb-1 text-xs uppercase tracking-widest hover:text-accent hover:border-accent transition-colors">
          Retour
        </button>
      </div>
    );
  }

  return (
    <div className="bg-background text-foreground min-h-screen pt-24">
      <PageBuilder content={page.content} />
    </div>
  );
}
