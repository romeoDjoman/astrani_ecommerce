import { createFileRoute, Link, notFound } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { MessageCircle } from "lucide-react";
import * as Icons from "lucide-react";
import { SiteNav } from "@/components/site-nav";
import { ProductReviews } from "@/components/ProductReviews";
import { SizeGuideModal } from "@/components/SizeGuideModal";
import { Helmet } from "react-helmet-async";
import { getProductBySlug, getProducts, type Product } from "@/lib/collection";
import { useQuery } from "@tanstack/react-query";
import { useConfigStore } from "@/store/config";
import { useCartStore } from "@/store/cart";
import { useTranslation } from "react-i18next";

export const Route = createFileRoute("/collection/$slug")({
  loader: async ({ params }) => {
    try {
      const product = await getProductBySlug(params.slug);
      return { product };
    } catch {
      throw notFound();
    }
  },
  head: ({ loaderData }) => {
    if (!loaderData) {
      return { meta: [{ title: "Modèle introuvable — ASTRANI" }, { name: "robots", content: "noindex" }] };
    }
    const p = loaderData.product;
    return {
      meta: [
        { title: `${p.name} — Mocassin · ASTRANI` },
        { name: "description", content: p.description },
        { property: "og:title", content: `${p.name} — ASTRANI` },
        { property: "og:description", content: p.description },
        { property: "og:image", content: p.packshot_url ?? "" },
        { name: "twitter:image", content: p.packshot_url ?? "" },
      ],
    };
  },
  component: ProductPage,
  notFoundComponent: ProductNotFound,
});

function ProductNotFound() {
  const { t } = useTranslation();
  return (
    <div className="min-h-screen bg-background text-foreground">
      <SiteNav />
      <div className="pt-40 px-6 md:px-10 mx-auto max-w-2xl text-center">
        <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">{t('product.not_found')}</p>
        <h1 className="font-serif text-5xl mb-6">{t('product.not_exist')}</h1>
        <Link to="/collection" className="text-xs uppercase tracking-[0.25em] border-b border-foreground/40 pb-1 hover:text-accent">
          {t('product.back_collection')}
        </Link>
      </div>
    </div>
  );
}

function ProductPage() {
  const { t } = useTranslation();
  const { product } = Route.useLoaderData() as { product: Product };
  
  const title = `${product.name} — Mocassin · ASTRANI`;
  const description = product.description;

  const { formatPrice } = useConfigStore();
  
  const [selectedColor, setSelectedColor] = useState(product.couleurs?.[0] ?? null);
  const [size, setSize] = useState<string | null>(null);
  const [showSizeGuide, setShowSizeGuide] = useState(false);
  const [activeImage, setActiveImage] = useState(product.packshot_url);
  const { addItem } = useCartStore();

  const handleColorSelect = (color: string) => {
    setSelectedColor(color);
    if (product.pictures) {
      const match = product.pictures.find(
        (pic) => pic.color?.toLowerCase().trim() === color.toLowerCase().trim()
      );
      if (match && match.url) {
        setActiveImage(match.url);
      }
    }
  };

  const perks = product.perks_data && product.perks_data.length > 0 ? product.perks_data : [
    { title: "Livraison offerte", description: "dès €500", icon: "truck" },
    { title: "Retours étendus", description: "60 jours", icon: "rotate-ccw" },
    { title: "Ressemelage", description: "à vie", icon: "hammer" }
  ];

  const handleAddToCart = () => {
    if (product.stock === 0) return;
    if (!size) {
      alert(t('product.select_size_warning'));
      return;
    }
    addItem({
      product_id: product.id as string,
      name: product.name,
      price: Number(product.price), // Raw base price
      image: product.packshot_url || undefined,
      size,
      color: selectedColor || undefined,
      quantity: 1
    });
  };

  // Fetch all products to show "Autres silhouettes"
  const { data: allProducts } = useQuery({
    queryKey: ["products"],
    queryFn: getProducts,
  });

  const others = allProducts ? allProducts.filter((p) => p.slug !== product.slug).slice(0, 3) : [];

  return (
    <div className="min-h-screen bg-background text-foreground">
      <Helmet>
        <title>{title}</title>
        <meta name="description" content={description} />
        <meta property="og:title" content={`${product.name} — ASTRANI`} />
        <meta property="og:description" content={description} />
        {product.packshot_url && <meta property="og:image" content={product.packshot_url} />}
        {product.packshot_url && <meta name="twitter:image" content={product.packshot_url} />}
      </Helmet>
      
      <SiteNav />

      <section className="pt-32 pb-24 lg:pb-32 px-6 md:px-10">
        <div className="mx-auto max-w-[1400px]">
          <nav className="mb-10 text-[11px] uppercase tracking-[0.3em] text-muted-foreground">
            <Link to="/" className="hover:text-accent">{t('product.home')}</Link>
            <span className="mx-2">/</span>
            <Link to="/collection" className="hover:text-accent">{t('product.collection')}</Link>
            <span className="mx-2">/</span>
            <span className="text-foreground">{product.name}</span>
          </nav>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">
            {/* Image */}
            <div className="relative">
              <div className="sticky top-28">
                <div className="relative w-full aspect-[4/5] bg-gray-100 overflow-hidden mb-4">
                  <img
                    key={activeImage}
                    src={activeImage}
                    alt={`${product.name}`}
                    className="w-full h-full object-cover animate-in fade-in duration-700"
                  />
                  {product.tagline && (
                    <span className="absolute top-4 left-4 text-[10px] uppercase tracking-[0.3em] bg-background/80 backdrop-blur px-3 py-1.5">
                      {product.tagline}
                    </span>
                  )}
                </div>
                <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
                  {[product.packshot_url, product.lifestyle_url].filter(Boolean).map((img, idx) => (
                    <button
                      key={idx}
                      onClick={() => setActiveImage(img)}
                      className={`relative aspect-square bg-gray-100 overflow-hidden transition-all ${
                        img === activeImage ? "ring-1 ring-accent" : "opacity-70 hover:opacity-100"
                      }`}
                    >
                      <img src={img} alt="" className="w-full h-full object-cover" />
                    </button>
                  ))}
                </div>
              </div>
            </div>

            {/* Info */}
            <div>
              <p className="text-xs uppercase tracking-[0.35em] text-accent mb-4">{product.tagline}</p>
              <h1 className="font-serif text-5xl md:text-6xl leading-[1] mb-6">{product.name}</h1>
              <p className="font-serif text-3xl mb-8">{formatPrice(product.price)}</p>
              {/* Stock indicator */}
              {product.stock !== null && product.stock !== undefined && (
                <p className={`text-xs uppercase tracking-[0.25em] mt-2 ${
                  product.stock > 5 ? 'text-green-700' : product.stock > 0 ? 'text-amber-600' : 'text-red-600'
                }`}>
                  {product.stock > 5
                    ? t('product.in_stock')
                    : product.stock > 0
                      ? t('product.low_stock', { count: product.stock })
                      : t('product.out_of_stock')}
                </p>
              )}
              <p className="text-base text-muted-foreground leading-relaxed max-w-md whitespace-pre-line">
                {product.description}
              </p>
              
              <p className="text-sm text-foreground/80 leading-relaxed mt-4">
                {product.story}
              </p>

              {/* Color selector */}
              {product.couleurs && product.couleurs.length > 0 && (
                <div className="mt-12">
                  <div className="flex items-baseline justify-between mb-5">
                    <p className="text-[11px] uppercase tracking-[0.3em] text-muted-foreground">{t('product.color')}</p>
                    {selectedColor && <p className="text-sm font-serif italic">{selectedColor}</p>}
                  </div>
                  <div className="flex flex-wrap gap-3">
                    {product.couleurs.map((color) => {
                      const active = color === selectedColor;
                      return (
                        <button
                          key={color}
                          onClick={() => handleColorSelect(color)}
                          className={`h-12 px-6 rounded-full border transition-all text-xs tracking-widest ${
                            active ? "ring-2 ring-offset-2 ring-offset-background ring-accent border-transparent bg-foreground text-background" : "border-border hover:border-foreground"
                          }`}
                        >
                          {color}
                        </button>
                      );
                    })}
                  </div>
                </div>
              )}

              {/* Size */}
              {product.tailles && product.tailles.length > 0 && (
                <div className="mt-12">
                  <div className="flex items-baseline justify-between mb-5">
                    <p className="text-[11px] uppercase tracking-[0.3em] text-muted-foreground">{t('product.size')}</p>
                    <button 
                      onClick={(e) => { e.preventDefault(); setShowSizeGuide(true); }}
                      className="text-[11px] uppercase tracking-[0.25em] text-accent hover:underline"
                    >
                      {t('product.size_guide')}
                    </button>
                  </div>
                  <div className="grid grid-cols-4 md:grid-cols-6 gap-2">
                    {product.tailles.map((s) => (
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
              )}

              {/* Actions */}
              <div className="mt-12 flex flex-col gap-3">
                <button
                  onClick={handleAddToCart}
                  disabled={product.stock === 0}
                  className={`w-full py-4 text-xs uppercase tracking-[0.3em] transition-colors ${
                    product.stock === 0
                      ? 'bg-muted text-muted-foreground cursor-not-allowed'
                      : 'bg-primary text-primary-foreground hover:bg-[#4A3320]'
                  }`}
                >
                  {product.stock === 0
                    ? t('product.out_of_stock')
                    : size
                      ? t('product.add_to_cart_price', { price: formatPrice(product.price) })
                      : t('product.add_to_cart_no_size')}
                </button>
                <a
                  href={`https://wa.me/22500000000?text=${encodeURIComponent(
                    t('product.whatsapp_message', { name: product.name, size: size || t('product.size_unspecified'), price: formatPrice(product.price) })
                  )}`}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="w-full py-4 border border-gray-400 text-gray-800 text-xs uppercase tracking-[0.3em] flex items-center justify-center gap-3 hover:bg-gray-50 transition-colors"
                >
                  <MessageCircle size={16} strokeWidth={1} />
                  {t('product.order_whatsapp')}
                </a>
              </div>

              <div className="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 border-t border-border pt-10 text-[11px] uppercase tracking-[0.2em] text-muted-foreground">
                {perks.map((perk, i) => {
                  const pascalName = perk.icon ? perk.icon.split('-').map((p: string) => p.charAt(0).toUpperCase() + p.slice(1)).join('') : '';
                  const IconComponent = (Icons as any)[pascalName] || Icons.CheckCircle;
                  return (
                    <div key={i} className="flex flex-col items-start">
                      <IconComponent size={20} className="mb-3 text-foreground/70" strokeWidth={1} />
                      <div>{perk.title}<br/><span className="text-foreground">{perk.description}</span></div>
                    </div>
                  );
                })}
              </div>
            </div>
          </div>

          <div className="mt-24">
            <ProductReviews articleId={product.id} />
          </div>
        </div>
      </section>

      {others.length > 0 && (
        <section className="border-t border-border py-24 px-6 md:px-10">
          <div className="mx-auto max-w-[1400px]">
            <div className="flex items-end justify-between mb-12">
              <h2 className="font-serif text-3xl md:text-5xl">{t('product.other_silhouettes')}</h2>
              <Link to="/collection" className="text-xs uppercase tracking-[0.25em] border-b border-foreground/40 pb-1 hover:text-accent">{t('product.all_collection')}</Link>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              {others.map((o) => (
                <Link key={o.slug} to="/collection/$slug" params={{ slug: o.slug }} className="group">
                  <div className="aspect-[4/5] bg-secondary overflow-hidden mb-4">
                    {o.packshot_url ? (
                      <img src={o.packshot_url} alt={o.name} className="h-full w-full object-cover transition-transform duration-1000 group-hover:scale-105" />
                    ) : (
                      <div className="h-full w-full bg-muted" />
                    )}
                  </div>
                  <div className="flex items-baseline justify-between">
                    <h3 className="font-serif text-2xl group-hover:text-accent transition-colors">{o.name}</h3>
                    <p className="font-serif text-lg">{formatPrice(o.price)}</p>
                  </div>
                </Link>
              ))}
            </div>
          </div>
        </section>
      )}
      
      <SizeGuideModal 
        categoryId={product.category_id} 
        isOpen={showSizeGuide} 
        onClose={() => setShowSizeGuide(false)} 
      />
    </div>
  );
}