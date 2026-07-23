import { createFileRoute, Link } from "@tanstack/react-router";
import { useState, useEffect, useMemo } from "react";
import { useConfigStore } from "@/store/config";
import { getProducts, type Product } from "@/lib/collection";
import { FadeIn } from "@/components/FadeIn";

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

function CollectionPage() {
  const { category: navCategory } = Route.useSearch();
  
  useEffect(() => {
    document.title = "Astrani | Collection";
  }, []);

  const { products } = Route.useLoaderData();
  const { formatPrice } = useConfigStore();

  // "Homme" | "Femme" | "Tous"
  const initialGender = navCategory 
    ? (navCategory.toLowerCase() === "homme" ? "Homme" : navCategory.toLowerCase() === "femme" ? "Femme" : "Tous")
    : "Tous";

  const [activeGender, setActiveGender] = useState<string>(initialGender);
  const [activeType, setActiveType] = useState<string>("Tous");

  // Dynamic types based on selected gender
  const availableTypes = useMemo(() => {
    let subset = products;
    if (activeGender !== "Tous") {
      subset = products.filter(p => p.parent_category?.toLowerCase() === activeGender.toLowerCase());
    }
    const types = new Set<string>();
    subset.forEach(p => {
      const t = p.sub_category || p.category;
      if (t) types.add(t);
    });
    return ["Tous", ...Array.from(types)];
  }, [products, activeGender]);

  // Ensure activeType is valid when gender changes
  useEffect(() => {
    if (!availableTypes.includes(activeType)) {
      setActiveType("Tous");
    }
  }, [availableTypes, activeType]);

  const filteredProducts = useMemo(() => {
    return products.filter(p => {
      // Filter Gender
      if (activeGender !== "Tous" && p.parent_category?.toLowerCase() !== activeGender.toLowerCase()) {
        return false;
      }
      // Filter Type
      if (activeType !== "Tous") {
        const pType = p.sub_category || p.category;
        if (pType !== activeType) return false;
      }
      return true;
    });
  }, [products, activeGender, activeType]);

  return (
    <div className="min-h-screen bg-[#F9F8F6] text-foreground pt-32 pb-24">

      {/* HEADER & FILTERS */}
      <section className="px-6 text-center max-w-4xl mx-auto mb-20">
        <FadeIn direction="up">
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">Explorez la collection</p>
          <h1 className="font-serif text-4xl md:text-6xl uppercase tracking-widest mb-12 text-[#2A221C]">
            Sélection Exclusives
          </h1>
          
          <div className="flex flex-col items-center gap-8">
            {/* Main Gender Filter */}
            <div className="flex bg-white/50 p-1 rounded-full border border-gray-200">
              {["Tous", "Femme", "Homme"].map((gender) => (
                <button
                  key={gender}
                  onClick={() => setActiveGender(gender)}
                  className={`px-8 py-2.5 rounded-full text-xs uppercase tracking-[0.2em] transition-all duration-300 ${
                    activeGender === gender 
                      ? "bg-[#2A221C] text-white shadow-md" 
                      : "text-gray-500 hover:text-gray-900"
                  }`}
                >
                  {gender}
                </button>
              ))}
            </div>

            {/* Type Sub Filter */}
            {availableTypes.length > 1 && (
              <div className="flex flex-wrap justify-center gap-8 md:gap-12 mt-4">
                {availableTypes.map((type) => (
                  <button
                    key={type}
                    onClick={() => setActiveType(type)}
                    className={`text-[11px] uppercase tracking-[0.2em] pb-1 border-b transition-colors ${
                      activeType === type 
                        ? "border-[#2A221C] text-[#2A221C] font-semibold" 
                        : "border-transparent text-gray-400 hover:text-gray-900"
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

      {/* LUXURY GRID */}
      <section className="w-full px-6 md:px-10 max-w-[1400px] mx-auto">
        {filteredProducts.length === 0 ? (
          <div className="text-center py-20">
            <p className="text-sm text-gray-500 uppercase tracking-widest">Aucun modèle ne correspond à vos critères.</p>
            <button 
              onClick={() => { setActiveGender("Tous"); setActiveType("Tous"); }}
              className="mt-6 border-b border-black pb-1 text-xs uppercase tracking-widest"
            >
              Réinitialiser les filtres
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
                  {/* Image Container with subtle zoom & secondary image reveal */}
                  <div className="relative aspect-[4/5] overflow-hidden bg-white mb-6">
                    <img 
                      src={product.packshot_url} 
                      alt={product.name} 
                      className="absolute inset-0 w-full h-full object-cover z-10 transition-all duration-700 ease-out group-hover:scale-105 group-hover:opacity-0"
                    />
                    {product.lifestyle_url && (
                      <img 
                        src={product.lifestyle_url} 
                        alt={`${product.name} porté`} 
                        className="absolute inset-0 w-full h-full object-cover z-0 transition-transform duration-700 ease-out group-hover:scale-105"
                      />
                    )}
                    {/* Hover Overlay Button */}
                    <div className="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-20 flex items-center justify-center">
                      <span className="bg-white/90 backdrop-blur-sm text-black px-6 py-3 text-[10px] uppercase tracking-[0.2em] transform translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                        Découvrir
                      </span>
                    </div>
                  </div>

                  {/* Info */}
                  <div className="text-center">
                    <p className="text-[10px] uppercase tracking-[0.3em] text-gray-500 mb-2">
                      {product.sub_category || product.category || product.parent_category}
                    </p>
                    <h2 className="font-serif text-2xl text-[#2A221C] mb-3 group-hover:text-accent transition-colors">
                      {product.name}
                    </h2>
                    <p className="text-sm font-medium tracking-wide text-gray-900">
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