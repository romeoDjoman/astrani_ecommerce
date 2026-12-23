import { createFileRoute, Link, useNavigate } from "@tanstack/react-router";
import { useState, useEffect, useMemo } from "react";
import { Helmet } from "react-helmet-async";
import { useConfigStore } from "@/store/config";
import { getProducts, type Product } from "@/lib/collection";
import { FadeIn } from "@/components/FadeIn";
import { SlidersHorizontal, X } from "lucide-react";
import { useTranslation } from "react-i18next";

type CollectionSearch = {
  category?: string;
};

export const Route = createFileRoute("/collection/")({
  validateSearch: (search: Record<string, unknown>): CollectionSearch => {
    return {
      category: search.category as string | undefined,
    };
  },
  loader: async () => {
    const products = await getProducts();
    return { products };
  },
  component: CollectionPage,
});

const isSameGender = (productCategory: string | null | undefined, targetGender: string) => {
  if (!targetGender || targetGender === "Tous") return true;
  if (!productCategory) return false;
  
  const p = productCategory.toLowerCase().trim();
  const t = targetGender.toLowerCase().trim();

  const isTargetMen = t === "homme" || t === "men" || t === "man";
  const isTargetWomen = t === "femme" || t === "women" || t === "woman";

  if (isTargetMen) {
    return p === "homme" || p === "men" || p === "man";
  }
  if (isTargetWomen) {
    return p === "femme" || p === "women" || p === "woman";
  }
  return p === t;
};

const resolveGenderFromCategory = (cat?: string): string => {
  if (!cat) return "Tous";
  const lower = cat.toLowerCase().trim();
  if (lower === "homme" || lower === "men" || lower === "man") return "Homme";
  if (lower === "femme" || lower === "women" || lower === "woman") return "Femme";
  if (lower === "mixte" || lower === "unisex") return "Mixte";
  return "Tous";
};

function CollectionPage() {
  const { t } = useTranslation();
  const navigate = useNavigate();
  const { category: navCategory } = Route.useSearch();
  
  const title = navCategory ? `Astrani | Collection ${navCategory}` : "Astrani | La Collection";
  const description = `Découvrez notre collection ${navCategory ? navCategory : ''} de mocassins, tennis et souliers en cuir artisanal Astrani, façonnés en Côte d'Ivoire.`;

  const { products } = Route.useLoaderData();
  const { formatPrice, currency, rates } = useConfigStore();

  const currentRate = useMemo(() => {
    if (currency === 'FCFA') return 1;
    const foundRate = rates.find(r => r.code === currency);
    if (foundRate) return foundRate.rate;
    if (currency === 'EUR') return 1 / 655.957;
    if (currency === 'USD') return 1 / 600;
    return 1;
  }, [currency, rates]);

  const [activeGender, setActiveGender] = useState<string>(resolveGenderFromCategory(navCategory));
  const [activeType, setActiveType] = useState<string>("Tous");
  
  const [showFilters, setShowFilters] = useState(false);
  const [minPrice, setMinPrice] = useState<string>("");
  const [maxPrice, setMaxPrice] = useState<string>("");
  const [selectedSize, setSelectedSize] = useState<string>("");
  const [selectedColor, setSelectedColor] = useState<string>("");

  // Keep activeGender in sync whenever route search param changes
  useEffect(() => {
    setActiveGender(resolveGenderFromCategory(navCategory));
  }, [navCategory]);

  const availableTypes = useMemo(() => {
    let subset = products;
    if (activeGender !== "Tous") {
      subset = products.filter(p => isSameGender(p.parent_category, activeGender));
    }
    const types = new Set<string>();
    subset.forEach(p => {
      const t = p.sub_category || p.category;
      if (t) types.add(t);
    });
    return ["Tous", ...Array.from(types)];
  }, [products, activeGender]);

  const allSizes = useMemo(() => {
    const sizes = new Set<string>();
    products.forEach(p => {
      if (p.tailles) p.tailles.forEach((s: string) => sizes.add(s));
    });
    return Array.from(sizes).sort((a, b) => a.localeCompare(b));
  }, [products]);

  const allColors = useMemo(() => {
    const colors = new Set<string>();
    products.forEach(p => {
      if (p.couleurs) p.couleurs.forEach((c: string) => colors.add(c));
    });
    return Array.from(colors).sort();
  }, [products]);

  useEffect(() => {
    if (!availableTypes.includes(activeType)) {
      setActiveType("Tous");
    }
  }, [availableTypes, activeType]);

  const filteredProducts = useMemo(() => {
    return products.filter(p => {
      if (activeGender !== "Tous" && !isSameGender(p.parent_category, activeGender)) {
        return false;
      }
      if (activeType !== "Tous") {
        const pType = p.sub_category || p.category;
        if (pType !== activeType) return false;
      }
      const convertedPrice = Number(p.price) * currentRate;
      if (minPrice && convertedPrice < Number(minPrice)) return false;
      if (maxPrice && convertedPrice > Number(maxPrice)) return false;
      if (selectedSize && p.tailles && !p.tailles.includes(selectedSize)) return false;
      if (selectedColor && p.couleurs && !p.couleurs.includes(selectedColor)) return false;
      return true;
    });
  }, [products, activeGender, activeType, minPrice, maxPrice, selectedSize, selectedColor, currentRate]);

  const resetFilters = () => {
    setActiveGender("Tous");
    setActiveType("Tous");
    setMinPrice("");
    setMaxPrice("");
    setSelectedSize("");
    setSelectedColor("");
    navigate({
      search: {},
      replace: true,
    });
  };

  return (
    <div className="min-h-screen bg-cream text-espresso pt-32 pb-24">
      <Helmet>
        <title>{title}</title>
        <meta name="description" content={description} />
      </Helmet>
      <section className="px-6 text-center max-w-4xl mx-auto mb-10">
        <FadeIn direction="up">
          <p className="text-[10px] uppercase tracking-[0.35em] text-cognac mb-6 font-medium">{t('collection_index.explore')}</p>
          <h1 className="font-serif text-4xl md:text-6xl uppercase tracking-widest mb-12 text-espresso">
            {t('collection_index.title')}
          </h1>
          
          <div className="flex flex-col items-center gap-8">
            <div className="flex bg-cream/50 p-1 rounded-none border border-espresso/10">
              {[
                { key: "Tous", label: t('collection_index.all') },
                { key: "Femme", label: t('collection_index.women') },
                { key: "Homme", label: t('collection_index.men') },
                { key: "Mixte", label: "Mixte" },
              ].map((gender) => (
                <button
                  key={gender.key}
                  onClick={() => {
                    setActiveGender(gender.key);
                    navigate({
                      search: (prev: any) => ({
                        ...prev,
                        category: gender.key === "Tous" ? undefined : gender.key.toLowerCase(),
                      }),
                      replace: true,
                    });
                  }}
                  className={`px-8 py-2.5 rounded-none text-[10px] uppercase tracking-[0.2em] transition-all duration-300 ${
                    activeGender === gender.key 
                      ? "bg-espresso text-cream shadow-md" 
                      : "text-espresso/50 hover:text-espresso"
                  }`}
                >
                  {gender.label}
                </button>
              ))}
            </div>

            {availableTypes.length > 1 && (
              <div className="flex flex-wrap justify-center gap-8 md:gap-12 mt-4">
                {availableTypes.map((type) => (
                  <button
                    key={type}
                    onClick={() => setActiveType(type)}
                    className={`text-[10px] uppercase tracking-[0.2em] pb-1 border-b transition-colors ${
                      activeType === type 
                        ? "border-espresso text-espresso font-medium" 
                        : "border-transparent text-espresso/40 hover:text-espresso"
                    }`}
                  >
                    {type}
                  </button>
                ))}
              </div>
            )}
          </div>
        </FadeIn>
      </section>

      {/* FILTERS TOGGLE */}
      <section className="px-6 max-w-[1400px] mx-auto mb-10">
        <div className="flex justify-between items-center border-b border-espresso/20 pb-4">
          <span className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">{filteredProducts.length === 1 ? t('collection_index.model_count', { count: filteredProducts.length }) : t('collection_index.models_count', { count: filteredProducts.length })}</span>
          <button 
            onClick={() => setShowFilters(!showFilters)}
            className="flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] hover:text-cognac transition-colors"
          >
            <SlidersHorizontal size={14} />
            {t('collection_index.filters')}
          </button>
        </div>

        {/* ADVANCED FILTERS PANEL */}
        {showFilters && (
          <FadeIn className="py-8 grid grid-cols-1 md:grid-cols-4 gap-8 border-b border-espresso/20 bg-cream/30 p-6 mt-4 rounded-none">
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-4 text-espresso/50">
                {t('collection_index.min_price')} ({currency})
              </label>
              <input 
                type="number" 
                placeholder="0"
                value={minPrice}
                onChange={(e) => setMinPrice(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-2 outline-none text-sm focus:border-espresso transition-colors rounded-none"
              />
            </div>
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-4 text-espresso/50">
                {t('collection_index.max_price')} ({currency})
              </label>
              <input 
                type="number" 
                placeholder={currency === 'FCFA' ? '1000000' : '1500'}
                value={maxPrice}
                onChange={(e) => setMaxPrice(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-2 outline-none text-sm focus:border-espresso transition-colors rounded-none"
              />
            </div>
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-4 text-espresso/50">{t('collection_index.size')}</label>
              <select 
                value={selectedSize}
                onChange={(e) => setSelectedSize(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-2 outline-none text-sm focus:border-espresso transition-colors appearance-none cursor-pointer rounded-none"
              >
                <option value="">{t('collection_index.all_feminine')}</option>
                {allSizes.map(s => <option key={s} value={s}>{s}</option>)}
              </select>
            </div>
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-4 text-espresso/50">{t('collection_index.color')}</label>
              <select 
                value={selectedColor}
                onChange={(e) => setSelectedColor(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-2 outline-none text-sm focus:border-espresso transition-colors appearance-none cursor-pointer rounded-none"
              >
                <option value="">{t('collection_index.all_feminine')}</option>
                {allColors.map(c => <option key={c} value={c}>{c}</option>)}
              </select>
            </div>
            <div className="md:col-span-4 flex justify-end">
              {(minPrice || maxPrice || selectedSize || selectedColor) && (
                <button 
                  onClick={resetFilters}
                  className="text-[10px] uppercase tracking-[0.2em] flex items-center gap-2 hover:text-cognac transition-colors"
                >
                  <X size={14} />
                  {t('collection_index.clear_filters')}
                </button>
              )}
            </div>
          </FadeIn>
        )}
      </section>

      {/* LUXURY GRID */}
      <section className="w-full px-6 md:px-10 max-w-[1400px] mx-auto">
        {filteredProducts.length === 0 ? (
          <div className="text-center py-20">
            <p className="text-[10px] text-espresso/50 uppercase tracking-widest">{t('collection_index.no_results')}</p>
            <button 
              onClick={resetFilters}
              className="mt-6 border-b border-espresso pb-1 text-[10px] uppercase tracking-widest hover:text-cognac hover:border-cognac transition-colors"
            >
              {t('collection_index.reset_filters')}
            </button>
          </div>
        ) : (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-16">
            {filteredProducts.map((product, index) => (
              <FadeIn key={product.id} delay={index * 100} direction="up" className="group">
                <Link 
                  to="/collection/$slug" 
                  params={{ slug: product.slug }}
                  className="block h-full"
                >
                  <div className="relative aspect-[4/5] overflow-hidden bg-bone mb-8 group-hover:shadow-2xl transition-all duration-700">
                    <img 
                      src={product.packshot_url} 
                      alt={product.name} 
                      loading={index < 3 ? "eager" : "lazy"}
                      decoding="async"
                      className="absolute inset-0 w-full h-full object-cover z-10 transition-all duration-700 ease-out group-hover:scale-105 group-hover:opacity-0"
                    />
                    {product.lifestyle_url && (
                      <img 
                        src={product.lifestyle_url} 
                        alt={`${product.name} porté`} 
                        loading="lazy"
                        decoding="async"
                        className="absolute inset-0 w-full h-full object-cover z-0 transition-transform duration-700 ease-out group-hover:scale-105"
                      />
                    )}
                    <div className="absolute inset-0 bg-espresso/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-20 flex items-center justify-center">
                      <span className="bg-cream/95 backdrop-blur-sm text-espresso border border-espresso/10 px-8 py-3 text-[10px] font-medium uppercase tracking-[0.2em] transform translate-y-4 group-hover:translate-y-0 transition-all duration-500 hover:bg-cognac hover:text-white">
                        {t('collection_index.discover')}
                      </span>
                    </div>
                  </div>

                  <div className="text-center px-4">
                    <div className="flex items-center justify-center gap-2 mb-2 flex-wrap">
                      {product.couleurs && product.couleurs.length > 0 ? (
                        <span className="text-[10px] uppercase tracking-[0.2em] text-cognac font-medium">
                          {product.couleurs.slice(0, 3).join(' • ')}
                        </span>
                      ) : (
                        <span className="text-[10px] uppercase tracking-[0.2em] text-cognac font-medium">
                          Cuir d'exception • Fait main
                        </span>
                      )}
                    </div>
                    <h2 className="font-serif text-2xl md:text-3xl text-espresso mb-2 group-hover:text-cognac transition-colors">
                      {product.name}
                    </h2>
                    {product.tailles && product.tailles.length > 0 && (
                      <p className="text-[11px] tracking-wider text-espresso/60 mb-2 font-mono">
                        Pointures : {product.tailles.slice(0, 5).join(' · ')}{product.tailles.length > 5 ? ' +' : ''}
                      </p>
                    )}
                    <p className="font-serif text-xl text-espresso font-medium tracking-wide">
                      {formatPrice(product.price)}
                    </p>
                  </div>
                </Link>
              </FadeIn>
            ))}
          </div>
        )}
      </section>
      
    </div>
  );
}
