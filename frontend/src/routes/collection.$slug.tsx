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
import { sanitizeHtml } from "@/lib/sanitize";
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
      return { meta: [{ title: "Modèle introuvable | Astrani" }, { name: "robots", content: "noindex" }] };
    }
    const p = loaderData.product;
    return {
      meta: [
        { title: `${p.name} | Astrani` },
        { name: "description", content: p.description },
        { property: "og:title", content: `${p.name} | Astrani` },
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
    <div className="min-h-screen bg-cream text-espresso">
      <div className="pt-24 px-6 md:px-10 mx-auto max-w-2xl text-center">
        <p className="text-[10px] uppercase tracking-[0.35em] text-cognac mb-6 font-medium">{t('product.not_found')}</p>
        <h1 className="font-serif text-5xl mb-6">{t('product.not_exist')}</h1>
        <Link to="/collection" className="text-[10px] uppercase tracking-[0.25em] border-b border-espresso/40 pb-1 hover:text-cognac transition-colors">
          {t('product.back_collection')}
        </Link>
      </div>
    </div>
  );
}

function ProductPage() {
  const { t } = useTranslation();
  const { product } = Route.useLoaderData() as { product: Product };
  
  const title = `${product.name} | Astrani`;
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

  const { language } = useConfigStore();
  const { data: siteSettings } = useQuery({
    queryKey: ["siteSettings"],
    queryFn: async () => {
      const { apiFetch } = await import("@/lib/api");
      const response = await apiFetch("/settings/site");
      if (!response.ok) throw new Error("Unable to load site settings");
      return response.json();
    },
    staleTime: 5 * 60 * 1000,
  });
  const productSettings = siteSettings?.product;

  const perks = product.perks_data && product.perks_data.length > 0 ? product.perks_data : [
    { title: language === 'en' ? "Complimentary Delivery" : "Livraison offerte", description: language === 'en' ? "On all orders" : "Dès 300 000 FCFA", icon: "truck" },
    { title: language === 'en' ? "Extended Returns" : "Retours étendus", description: language === 'en' ? "14 days" : "14 jours", icon: "rotate-ccw" },
    { title: language === 'en' ? "Master Craftsmanship" : "Savoir-Faire d'Art", description: language === 'en' ? "Hand-stitched in leather" : "Cousu main en atelier", icon: "hammer" }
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
    queryKey: ["products", language],
    queryFn: getProducts,
  });

  const others = allProducts ? allProducts.filter((p) => p.slug !== product.slug).slice(0, 3) : [];

  return (
    <div className="min-h-screen bg-cream text-espresso">
      <Helmet>
        <title>{title}</title>
        <meta name="description" content={description} />
        <meta property="og:title" content={`${product.name} | Astrani`} />
        <meta property="og:description" content={description} />
        {product.packshot_url && <meta property="og:image" content={product.packshot_url} />}
        {product.packshot_url && <meta name="twitter:image" content={product.packshot_url} />}
        {activeImage && <link rel="preload" as="image" href={activeImage} />}
      </Helmet>

      <section className="pt-8 md:pt-12 pb-24 lg:pb-32 px-6 md:px-10">
        <div className="mx-auto max-w-[1400px]">
          <nav className="mb-10 text-[10px] uppercase tracking-[0.3em] text-espresso/50">
            <Link to="/" className="hover:text-cognac transition-colors">{t('product.home')}</Link>
            <span className="mx-2">/</span>
            <Link to="/collection" className="hover:text-cognac transition-colors">{t('product.collection')}</Link>
            <span className="mx-2">/</span>
            <span className="text-espresso font-medium">{product.name}</span>
          </nav>

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20">
            {/* Image */}
            <div className="relative">
              <div className="sticky top-28">
                <div className="relative w-full aspect-[4/5] bg-bone overflow-hidden mb-4">
                  <img
                    key={activeImage}
                    src={activeImage}
                    alt={`${product.name}`}
                    fetchPriority="high"
                    decoding="async"
                    className="w-full h-full object-cover animate-in fade-in duration-500"
                  />
                  {product.tagline && (
                    <span className="absolute top-4 left-4 text-[10px] uppercase tracking-[0.3em] bg-cream/95 text-espresso border border-espresso/10 backdrop-blur px-4 py-2 font-medium">
                      {product.tagline}
                    </span>
                  )}
                </div>
                <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
                  {[
                    product.packshot_url, 
                    product.lifestyle_url, 
                    ...(product.pictures?.map(p => p.url) || [])
                  ].filter(Boolean).map((img, idx) => (
                    <button
                      key={idx}
                      onClick={() => setActiveImage(img)}
                      className={`relative aspect-square bg-bone overflow-hidden transition-all ${
                        img === activeImage ? "ring-1 ring-cognac" : "opacity-70 hover:opacity-100"
                      }`}
                    >
                      <img 
                        src={img} 
                        alt={`${product.name} miniature ${idx + 1}`} 
                        loading="lazy" 
                        decoding="async" 
                        className="w-full h-full object-cover" 
                      />
                    </button>
                  ))}
                </div>
              </div>
            </div>

            {/* Info */}
            <div>
              <p className="text-[10px] uppercase tracking-[0.35em] text-cognac mb-4 font-medium">{product.tagline}</p>
              <h1 className="font-serif text-5xl md:text-6xl leading-[1] mb-6 text-espresso">{product.name}</h1>
              <p className="font-serif text-3xl mb-8 text-espresso/90">{formatPrice(product.price)}</p>
              {/* Stock indicator */}
              {product.stock !== null && product.stock !== undefined && (
                <p className={`text-[10px] uppercase tracking-[0.25em] mt-2 ${
                  product.stock > 5 ? 'text-green-700' : product.stock > 0 ? 'text-cognac' : 'text-red-700'
                }`}>
                  {product.stock > 5
                    ? t('product.in_stock')
                    : product.stock > 0
                      ? t('product.low_stock', { count: product.stock })
                      : t('product.out_of_stock')}
                </p>
              )}
              <div 
                className="text-sm text-espresso/80 leading-relaxed max-w-md prose prose-sm prose-espresso"
                dangerouslySetInnerHTML={{ __html: sanitizeHtml(product.description) }} 
              />
              
              {/* Color selector */}
              {product.couleurs && product.couleurs.length > 0 && (
                <div className="mt-12">
                  <div className="flex items-baseline justify-between mb-5">
                    <p className="text-[10px] uppercase tracking-[0.3em] text-espresso/50 font-medium">{t('product.color')}</p>
                    {selectedColor && <p className="text-sm font-serif italic text-espresso/90">{selectedColor}</p>}
                  </div>
                  <div className="flex flex-wrap gap-3">
                    {product.couleurs.map((color) => {
                      const active = color === selectedColor;
                      return (
                        <button
                          key={color}
                          onClick={() => handleColorSelect(color)}
                          className={`h-12 px-6 rounded-none border transition-all text-xs tracking-[0.2em] uppercase ${
                            active ? "ring-1 ring-offset-2 ring-offset-cream ring-cognac border-cognac bg-espresso text-cream" : "border-espresso/20 text-espresso hover:border-espresso hover:bg-espresso/5"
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
                    <p className="text-[10px] uppercase tracking-[0.3em] text-espresso/50 font-medium">{t('product.size')}</p>
                    {productSettings?.show_size_guide && <button
                      onClick={(e) => { e.preventDefault(); setShowSizeGuide(true); }}
                      className="text-[10px] uppercase tracking-[0.25em] text-cognac hover:text-espresso transition-colors"
                    >
                      {t('product.size_guide')}
                    </button>}
                  </div>
                  <div className="grid grid-cols-4 md:grid-cols-6 gap-2">
                    {product.tailles.map((s) => (
                      <button
                        key={s}
                        onClick={() => setSize(s)}
                        className={`py-4 text-sm font-serif border rounded-none transition-colors ${
                          s === size
                            ? "bg-espresso text-cream border-espresso"
                            : "border-espresso/20 text-espresso hover:border-espresso hover:bg-espresso/5"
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
                  className={`w-full py-4 text-xs font-medium uppercase tracking-[0.3em] transition-colors rounded-none ${
                    product.stock === 0
                      ? 'bg-espresso/20 text-espresso/50 cursor-not-allowed'
                      : 'bg-espresso text-cream hover:bg-cognac'
                  }`}
                >
                  {product.stock === 0
                    ? t('product.out_of_stock')
                    : size
                      ? t('product.add_to_cart_price', { price: formatPrice(product.price) })
                      : t('product.add_to_cart_no_size')}
                </button>
                {productSettings?.whatsapp_enabled !== false && <a
                  href={(() => {
                    const template = productSettings?.whatsapp_message || 'Bonjour ASTRANI, je souhaite commander le produit suivant : {product}, référence {reference}, taille {size}, couleur {color}, au prix de {price}. Pourriez-vous me renseigner sur sa disponibilité ? {url}';
                    const message = template.replaceAll('{product}', product.name).replaceAll('{reference}', product.reference || String(product.id)).replaceAll('{size}', size || t('product.size_unspecified')).replaceAll('{color}', selectedColor || '—').replaceAll('{price}', formatPrice(product.price)).replaceAll('{url}', window.location.href);
                    const number = String(productSettings?.whatsapp_number || '+33627048985').replace(/\D/g, '');
                    return product.whatsapp_link || `https://wa.me/${number}?text=${encodeURIComponent(message)}`;
                  })()}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="w-full py-4 border border-espresso/20 text-espresso text-xs font-medium uppercase tracking-[0.3em] flex items-center justify-center gap-3 hover:bg-espresso/5 transition-colors rounded-none"
                >
                  <MessageCircle size={16} strokeWidth={1} />
                  {t('product.order_whatsapp')}
                </a>}
              </div>

              <div className="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 border-t border-espresso/10 pt-10 text-[10px] uppercase tracking-[0.2em] text-espresso/50">
                {productSettings?.show_free_delivery && <div className="flex flex-col items-start">
                  <Icons.Truck size={20} className="mb-3 text-espresso/70" strokeWidth={1} />
                  <div>{productSettings?.free_delivery_text || t('product.free_delivery', 'Livraison offerte')}</div>
                </div>}
                {perks.map((perk, i) => {
                  const pascalName = perk.icon ? perk.icon.split('-').map((p: string) => p.charAt(0).toUpperCase() + p.slice(1)).join('') : '';
                  const IconComponent = (Icons as any)[pascalName] || Icons.CheckCircle;
                  return (
                    <div key={i} className="flex flex-col items-start">
                      <IconComponent size={20} className="mb-3 text-espresso/70" strokeWidth={1} />
                      <div>{perk.title}<br/><span className="text-espresso font-medium">{perk.description}</span></div>
                    </div>
                  );
                })}
              </div>
            </div>
          </div>

          <div className="mt-24 border-t border-espresso/10 pt-16">
            <ProductReviews articleId={product.id} />
          </div>
        </div>
      </section>

      {others.length > 0 && (
        <section className="border-t border-espresso/10 py-24 px-6 md:px-10">
          <div className="mx-auto max-w-[1400px]">
            <div className="flex items-end justify-between mb-12">
              <h2 className="font-serif text-3xl md:text-5xl text-espresso">{t('product.other_silhouettes')}</h2>
              <Link to="/collection" className="text-[10px] uppercase tracking-[0.25em] border-b border-espresso/40 pb-1 hover:text-cognac transition-colors">{t('product.all_collection')}</Link>
            </div>
            <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
              {others.map((o) => (
                <Link key={o.slug} to="/collection/$slug" params={{ slug: o.slug }} className="group block">
                  <div className="aspect-[4/5] bg-bone overflow-hidden mb-4 relative">
                    {o.packshot_url ? (
                      <img src={o.packshot_url} alt={o.name} className="absolute inset-0 h-full w-full object-cover transition-all duration-700 group-hover:scale-105" />
                    ) : (
                      <div className="h-full w-full bg-bone" />
                    )}
                    <div className="absolute inset-0 bg-espresso/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-20 flex items-center justify-center">
                      <span className="bg-cream/95 backdrop-blur-sm text-espresso border border-espresso/10 px-8 py-3 text-[10px] font-medium uppercase tracking-[0.2em] transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 hover:bg-cognac hover:text-white">
                        {t('collection_index.discover')}
                      </span>
                    </div>
                  </div>
                  <div className="text-center px-4">
                    <p className="text-[10px] uppercase tracking-[0.3em] text-espresso/50 mb-3 font-medium">
                      {o.sub_category || o.category || o.parent_category}
                    </p>
                    <h3 className="font-serif text-2xl text-espresso group-hover:text-cognac transition-colors">{o.name}</h3>
                    <p className="font-serif text-lg text-espresso/80 mt-2">{formatPrice(o.price)}</p>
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
