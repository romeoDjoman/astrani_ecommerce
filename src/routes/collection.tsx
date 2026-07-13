import { createFileRoute, Link } from "@tanstack/react-router";
import { SiteNav } from "@/components/site-nav";
import { products } from "@/lib/collection";

export const Route = createFileRoute("/collection")({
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
          {products.map((p, i) => (
            <Link
              key={p.slug}
              to="/collection/$slug"
              params={{ slug: p.slug }}
              className={`group block ${i % 2 === 1 ? "md:mt-24" : ""}`}
            >
              <div className="relative overflow-hidden bg-secondary aspect-[4/5] mb-6">
                <img
                  src={p.variants[0].img}
                  alt={p.name}
                  width={1000}
                  height={1200}
                  loading="lazy"
                  className="h-full w-full object-cover transition-transform duration-[1200ms] group-hover:scale-105"
                />
                <span className="absolute top-4 left-4 text-[10px] uppercase tracking-[0.3em] bg-background/80 backdrop-blur px-3 py-1.5">
                  Nº 0{i + 1}
                </span>
              </div>
              <div className="flex items-baseline justify-between">
                <div>
                  <h2 className="font-serif text-3xl md:text-4xl group-hover:text-accent transition-colors">{p.name}</h2>
                  <p className="text-sm text-muted-foreground mt-1">{p.desc}</p>
                  <div className="mt-3 flex items-center gap-2">
                    {p.variants.map((v) => (
                      <span
                        key={v.id}
                        className="h-4 w-4 rounded-full border border-border/60"
                        style={{ backgroundColor: v.swatch }}
                        title={v.name}
                      />
                    ))}
                    <span className="ml-2 text-[11px] uppercase tracking-[0.25em] text-muted-foreground">
                      {p.variants.length} cuirs
                    </span>
                  </div>
                </div>
                <p className="font-serif text-2xl">{p.price}</p>
              </div>
            </Link>
          ))}
        </div>
      </section>
    </div>
  );
}