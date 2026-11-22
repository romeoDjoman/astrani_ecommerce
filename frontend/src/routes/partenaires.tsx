import { createFileRoute } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { useEffect } from "react";
import { apiFetch } from "@/lib/api";
import { PageBuilder } from "@/components/PageBuilder";
import { SiteNav } from "@/components/site-nav";
import { useConfigStore } from "@/store/config";

export const Route = createFileRoute("/partenaires")({
  component: Partenaires,
});

const fetchPartenairesPage = async () => {
  const res = await apiFetch("/pages/partenaires");
  if (!res.ok) {
    throw new Error("Impossible de charger la page partenaires");
  }
  return res.json();
};

function Partenaires() {
  const { language } = useConfigStore();

  const { data: page, isLoading, error } = useQuery({
    queryKey: ["page", "partenaires", language],
    queryFn: fetchPartenairesPage,
  });

  useEffect(() => {
    if (page?.title) {
      document.title = `Astrani | ${page.title}`;
    } else {
      document.title = "Astrani | Partenaires";
    }
    window.scrollTo(0, 0);
  }, [page?.title]);

  if (isLoading) {
    return (
      <div className="min-h-screen bg-cream flex flex-col justify-center items-center">
        <SiteNav />
        <p className="text-[10px] uppercase tracking-[0.3em] text-espresso/50">Chargement...</p>
      </div>
    );
  }

  if (error || !page) {
    return (
      <div className="min-h-screen bg-cream flex flex-col justify-center items-center pt-32 px-6">
        <SiteNav />
        <h1 className="font-serif text-3xl mb-4 text-espresso">Partenaires</h1>
        <p className="text-sm text-espresso/50">La page partenaires est actuellement indisponible.</p>
      </div>
    );
  }

  return (
    <div className="min-h-screen bg-cream text-espresso flex flex-col">
      <SiteNav />
      <main className="flex-grow pt-24">
        <PageBuilder content={page.content} />
      </main>
    </div>
  );
}
