import { createFileRoute, Link } from "@tanstack/react-router";
import { SiteNav } from "@/components/site-nav";
import { fetchProducts } from "@/lib/collection";
import { useQuery } from "@tanstack/react-query";
import { useCurrency } from "@/components/CurrencyProvider";

export const Route = createFileRoute("/collection/")({
  head: () => ({
    meta: [
      { title: "La Collection — Maison Vallée" },
      { name: "description", content: "Quatre mocassins d'exception, façonnés main en Italie. Découvrez cuirs, coupes et coloris de la collection Maison Vallée." },
      { property: "og:title", content: "La Collection — Maison Vallée" },
      { property: "og:description", content: "Quatre mocassins d'exception, façonnés main en Italie." },
    ],
  }),
  component: CollectionPage,
});

function CollectionPage() {
  const { data: products, isLoading, isError } = useQuery({
    queryKey: ["products"],
    queryFn: fetchProducts,
  });
  const { formatPrice } = useCurrency();

  return (
    <div className="min-h-screen bg-background text-foreground">
      <SiteNav />
      <section className="pt-40 pb-20 px-6 md:px-10">
        <div className="mx-auto max-w-[1400px]">
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">La Collection · Automne MMXXVI</p>
          <h1 className="font-serif text-5xl md:text-7xl leading-[1] max-w-4xl">
            Quatre silhouettes,<br/>une seule <em className="text-accent">obsession</em>.
          </h1>
          <p className="mt-8 max-w-xl text-base text-muted-foreground leading-relaxed">
            Chaque modèle se décline en plusieurs cuirs, sélectionnés dans les tanneries de Toscane
            et de Vénétie. Choisissez votre coloris — chaque paire est ensuite montée à la commande.
          </p>
        </div>
      </section>

      <section className="pb-32 px-6 md:px-10">
        <div className="mx-auto max-w-[1400px] grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-20">
          {isLoading && <p>Chargement de la collection...</p>}
          {isError && <p>Erreur lors du chargement de la collection.</p>}
          {products && products.map((p, i) => (
            <Link
              key={p.slug}
              to="/collection/$slug"
              params={{ slug: p.slug }}
              className={`group block ${i % 2 === 1 ? "md:mt-24" : ""}`}
            >
              <div className="relative overflow-hidden bg-secondary aspect-[4/5] mb-6">
                {p.mainImage ? (
                  <img
                    src={p.mainImage}
                    alt={p.name}
                    width={1000}
                    height={1200}
                    loading="lazy"
                    className="h-full w-full object-cover transition-transform duration-[1200ms] group-hover:scale-105"
                  />
                ) : (
                  <div className="h-full w-full bg-muted flex items-center justify-center">Sans image</div>
                )}
                <span className="absolute top-4 left-4 text-[10px] uppercase tracking-[0.3em] bg-background/80 backdrop-blur px-3 py-1.5">
                  Nº 0{i + 1}
                </span>
              </div>
              <div className="flex flex-col">
                <div className="flex items-baseline justify-between">
                  <div>
                    <h2 className="font-serif text-3xl md:text-4xl group-hover:text-accent transition-colors">{p.name}</h2>
                    <p className="text-sm text-muted-foreground mt-1 line-clamp-2">{p.desc}</p>
                    <div className="mt-3 flex items-center gap-2">
                      <span className="text-[11px] uppercase tracking-[0.25em] text-muted-foreground">
                        {p.couleurs?.length ?? 0} couleurs
                      </span>
                    </div>
                  </div>
                </div>
                <div className="mt-6 flex items-center justify-between border-t border-border/40 pt-4">
                  <p className="font-serif text-2xl">{formatPrice(p.price)}</p>
                  <span className="border border-border px-4 py-2 text-[10px] uppercase tracking-[0.2em] group-hover:bg-foreground group-hover:text-background transition-colors">
                    Voir le produit
                  </span>
                </div>
              </div>
            </Link>
          ))}
        </div>
      </section>
    </div>
  );
}