import { createFileRoute, Link, notFound } from "@tanstack/react-router";
import { useState } from "react";
import { SiteNav } from "@/components/site-nav";
import { getProduct, products, type Product } from "@/lib/collection";

export const Route = createFileRoute("/collection/$slug")({
  loader: ({ params }) => {
    const product = getProduct(params.slug);
    if (!product) throw notFound();
    return { product };
  },
  head: ({ loaderData }) => {
    if (!loaderData) {
      return { meta: [{ title: "Modèle introuvable — Maison Vallée" }, { name: "robots", content: "noindex" }] };
    }
    const p = loaderData.product;
    return {
      meta: [
        { title: `${p.name} — Mocassin ${p.price} · Maison Vallée` },
        { name: "description", content: p.desc },
        { property: "og:title", content: `${p.name} — Maison Vallée` },
        { property: "og:description", content: p.desc },
        { property: "og:image", content: p.variants[0].img },
        { name: "twitter:image", content: p.variants[0].img },
      ],
    };
  },
  component: ProductPage,
  notFoundComponent: ProductNotFound,
});

function ProductNotFound() {
  return (
    <div className="min-h-screen bg-background text-foreground">
      <SiteNav />
      <div className="pt-40 px-6 md:px-10 mx-auto max-w-2xl text-center">
        <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">Introuvable</p>
        <h1 className="font-serif text-5xl mb-6">Ce modèle n'existe pas.</h1>
        <Link to="/collection" className="text-xs uppercase tracking-[0.25em] border-b border-foreground/40 pb-1 hover:text-accent">
          Retour à la collection →
        </Link>
      </div>
    </div>
  );
}

const sizes = ["39", "40", "41", "42", "43", "44", "45", "46"];

function ProductPage() {
  const { product } = Route.useLoaderData() as { product: Product };
  const [variantId, setVariantId] = useState(product.variants[0].id);
  const [size, setSize] = useState<string | null>(null);
  const variant = product.variants.find((v) => v.id === variantId) ?? product.variants[0];

  const others = products.filter((p) => p.slug !== product.slug).slice(0, 3);

  return (
    <div className="min-h-screen bg-background text-foreground">
      <SiteNav />

      <section className="pt-32 pb-20 px-6 md:px-10">
        <div className="mx-auto max-w-[1400px]">
          <nav className="mb-10 text-[11px] uppercase tracking-[0.3em] text-muted-foreground">
            <Link to="/" className="hover:text-accent">Maison</Link>
            <span className="mx-2">/</span>
            <Link to="/collection" className="hover:text-accent">Collection</Link>
            <span className="mx-2">/</span>
            <span className="text-foreground">{product.name}</span>
          </nav>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">
            {/* Image */}
            <div className="relative">
              <div className="sticky top-28">
                <div className="relative bg-secondary aspect-[4/5] overflow-hidden">
                  <img
                    key={variant.id}
                    src={variant.img}
                    alt={`${product.name} — ${variant.name}`}
                    width={1200}
                    height={1500}
                    className="h-full w-full object-cover animate-in fade-in duration-700"
                  />
                  <span className="absolute top-4 left-4 text-[10px] uppercase tracking-[0.3em] bg-background/80 backdrop-blur px-3 py-1.5">
                    {variant.leather}
                  </span>
                </div>
                <div className="mt-4 grid grid-cols-3 gap-3">
                  {product.variants.map((v) => (
                    <button
                      key={v.id}
                      onClick={() => setVariantId(v.id)}
                      className={`relative aspect-square overflow-hidden border transition-all ${
                        v.id === variant.id ? "border-accent" : "border-border/40 opacity-70 hover:opacity-100"
                      }`}
                      aria-label={`Voir ${v.name}`}
                    >
                      <img src={v.img} alt={v.name} className="h-full w-full object-cover" />
                    </button>
                  ))}
                </div>
              </div>
            </div>

            {/* Info */}
            <div>
              <p className="text-xs uppercase tracking-[0.35em] text-accent mb-4">{product.tagline}</p>
              <h1 className="font-serif text-5xl md:text-6xl leading-[1] mb-6">{product.name}</h1>
              <p className="font-serif text-3xl mb-8">{product.price}</p>
              <p className="text-base text-muted-foreground leading-relaxed max-w-md">
                {product.story}
              </p>

              {/* Color / leather selector */}
              <div className="mt-12">
                <div className="flex items-baseline justify-between mb-5">
                  <p className="text-[11px] uppercase tracking-[0.3em] text-muted-foreground">Cuir & couleur</p>
                  <p className="text-sm font-serif italic">{variant.name} · {variant.leather}</p>
                </div>
                <div className="flex flex-wrap gap-3">
                  {product.variants.map((v) => {
                    const active = v.id === variant.id;
                    return (
                      <button
                        key={v.id}
                        onClick={() => setVariantId(v.id)}
                        aria-label={`${v.name} — ${v.leather}`}
                        className={`group relative flex flex-col items-center gap-2 ${active ? "" : ""}`}
                      >
                        <span
                          className={`h-12 w-12 rounded-full border transition-all ${
                            active ? "ring-2 ring-offset-2 ring-offset-background ring-accent border-transparent" : "border-border hover:scale-105"
                          }`}
                          style={{ backgroundColor: v.swatch }}
                        />
                        <span className={`text-[10px] uppercase tracking-[0.2em] ${active ? "text-foreground" : "text-muted-foreground"}`}>
                          {v.name}
                        </span>
                      </button>
                    );
                  })}
                </div>
              </div>

              {/* Size */}
              <div className="mt-12">
                <div className="flex items-baseline justify-between mb-5">
                  <p className="text-[11px] uppercase tracking-[0.3em] text-muted-foreground">Pointure (EU)</p>
                  <a href="#" className="text-[11px] uppercase tracking-[0.25em] text-accent hover:underline">Guide des tailles →</a>
                </div>
                <div className="grid grid-cols-4 md:grid-cols-8 gap-2">
                  {sizes.map((s) => (
                    <button
                      key={s}
                      onClick={() => setSize(s)}
                      className={`py-3 text-sm font-serif border transition-colors ${
                        s === size
                          ? "bg-primary text-primary-foreground border-primary"
                          : "border-border hover:border-foreground"
                      }`}
                    >
                      {s}
                    </button>
                  ))}
                </div>
              </div>

              {/* Actions */}
              <div className="mt-12 flex flex-col gap-3">
                <button
                  disabled={!size}
                  className="w-full py-4 bg-primary text-primary-foreground text-xs uppercase tracking-[0.3em] transition-opacity disabled:opacity-40 hover:bg-primary/90"
                >
                  {size ? `Ajouter au panier — ${product.price}` : "Choisir une pointure"}
                </button>
                <button className="w-full py-4 border border-foreground/60 text-xs uppercase tracking-[0.3em] hover:bg-secondary transition-colors">
                  Prendre rendez-vous en atelier
                </button>
              </div>

              {/* Specs */}
              <div className="mt-16 border-t border-border pt-10 space-y-6">
                <Spec label="Construction" value={product.construction} />
                <Spec label="Semelle" value={product.sole} />
                <Spec label="Origine" value={product.origin} />
              </div>

              <div className="mt-12">
                <p className="text-[11px] uppercase tracking-[0.3em] text-accent mb-5">Le détail</p>
                <ul className="space-y-3">
                  {product.details.map((d) => (
                    <li key={d} className="flex gap-4 text-sm text-muted-foreground">
                      <span className="text-accent">✦</span>
                      <span>{d}</span>
                    </li>
                  ))}
                </ul>
              </div>

              <div className="mt-12 grid grid-cols-3 gap-6 border-t border-border pt-10 text-[11px] uppercase tracking-[0.2em] text-muted-foreground">
                <div>Livraison offerte<br/><span className="text-foreground">dès €500</span></div>
                <div>Retours étendus<br/><span className="text-foreground">60 jours</span></div>
                <div>Ressemelage<br/><span className="text-foreground">à vie</span></div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section className="border-t border-border py-24 px-6 md:px-10">
        <div className="mx-auto max-w-[1400px]">
          <div className="flex items-end justify-between mb-12">
            <h2 className="font-serif text-3xl md:text-5xl">Autres silhouettes</h2>
            <Link to="/collection" className="text-xs uppercase tracking-[0.25em] border-b border-foreground/40 pb-1 hover:text-accent">Toute la collection →</Link>
          </div>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            {others.map((o) => (
              <Link key={o.slug} to="/collection/$slug" params={{ slug: o.slug }} className="group">
                <div className="aspect-[4/5] bg-secondary overflow-hidden mb-4">
                  <img src={o.variants[0].img} alt={o.name} className="h-full w-full object-cover transition-transform duration-1000 group-hover:scale-105" />
                </div>
                <div className="flex items-baseline justify-between">
                  <h3 className="font-serif text-2xl group-hover:text-accent transition-colors">{o.name}</h3>
                  <p className="font-serif text-lg">{o.price}</p>
                </div>
              </Link>
            ))}
          </div>
        </div>
      </section>
    </div>
  );
}

function Spec({ label, value }: { label: string; value: string }) {
  return (
    <div className="flex justify-between items-baseline gap-6">
      <span className="text-[11px] uppercase tracking-[0.25em] text-muted-foreground">{label}</span>
      <span className="text-sm text-right">{value}</span>
    </div>
  );
}