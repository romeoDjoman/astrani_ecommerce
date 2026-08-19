import { createFileRoute } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { apiFetch } from "@/lib/api";
import { PageBuilder } from "@/components/PageBuilder";
import { useEffect } from "react";
import { useConfigStore } from "@/store/config";

export const Route = createFileRoute("/pages/$slug")({
  component: DynamicPage,
});

function DynamicPage() {
  const { slug } = Route.useParams();

  const language = useConfigStore((state) => state.language);

  const { data: page, isLoading, error } = useQuery({
    queryKey: ["page", slug, language],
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
      <div className="min-h-screen flex items-center justify-center bg-cream text-espresso">
        <p className="text-[10px] uppercase tracking-[0.3em] font-medium animate-pulse">Chargement...</p>
      </div>
    );
  }

  if (error || !page) {
    return (
      <div className="min-h-screen flex flex-col items-center justify-center bg-cream px-6 text-espresso">
        <h1 className="font-serif text-4xl mb-4 text-center">Page introuvable</h1>
        <p className="text-espresso/60 text-xs tracking-widest leading-relaxed text-center">La page "{slug}" n'existe pas ou a été supprimée.</p>
        <button onClick={() => window.history.back()} className="mt-8 bg-espresso text-cream px-8 py-4 text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-cognac transition-colors rounded-none">
          Retour
        </button>
      </div>
    );
  }

  return (
    <div className="bg-cream text-espresso min-h-screen pt-24">
      <PageBuilder content={page.content} />
    </div>
  );
}
