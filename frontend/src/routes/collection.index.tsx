import { createFileRoute, Link } from "@tanstack/react-router";
import { useState } from "react";
import { useCurrency } from "@/components/CurrencyProvider";
import { getProducts, type Product } from "@/lib/collection";

export const Route = createFileRoute("/collection/")({
  loader: async () => {
    const products = await getProducts();
    return { products };
  },
  component: CollectionPage,
});

function CollectionPage() {
  const { products } = Route.useLoaderData();
  const [activeFilter, setActiveFilter] = useState("Tous");
  const filters = ["Tous", "Mocassins", "Richelieus", "Bottes"];
  const { formatPrice } = useCurrency();

  const filteredProducts = activeFilter === "Tous" 
    ? products 
    : products.filter(p => p.category === activeFilter);

  return (
    <div className="min-h-screen bg-background text-foreground pt-24">

      {/* EN-TÊTE : TITRE ET FILTRES */}
      <section className="pt-12 pb-16 px-6 text-center">
        <h1 className="font-serif text-3xl md:text-5xl uppercase tracking-widest mb-10">
          Toute la collection
        </h1>
        
        <div className="flex flex-wrap justify-center gap-8 md:gap-12">
          {filters.map((filter) => (
            <button
              key={filter}
              onClick={() => setActiveFilter(filter)}
              className={`text-xs uppercase tracking-[0.2em] pb-2 border-b transition-colors ${
                activeFilter === filter 
                  ? "border-foreground text-foreground font-medium" 
                  : "border-transparent text-muted-foreground hover:text-foreground"
              }`}
            >
              {filter}
            </button>
          ))}
        </div>
      </section>

      {/* GRILLE BORD À BORD */}
      <section className="w-full bg-gray-200">
        <div className="grid grid-cols-2 md:grid-cols-4 gap-[1px]">
          {filteredProducts.map((product) => (
            <Link 
              key={product.id} 
              to="/collection/$slug" 
              params={{ slug: product.slug }}
              className="group block bg-background overflow-hidden flex flex-col"
            >
              <div className="relative aspect-[4/5] overflow-hidden">
                {/* Image Lifestyle (en dessous) */}
                <img 
                  src={product.lifestyle_url} 
                  alt={`${product.name} porté`} 
                  className="absolute inset-0 w-full h-full object-cover z-0"
                />
                
                {/* Image Packshot (au dessus) */}
                <img 
                  src={product.packshot_url} 
                  alt={product.name} 
                  className="absolute inset-0 w-full h-full object-cover z-10 transition-opacity duration-700 ease-in-out md:group-hover:opacity-0"
                />
              </div>

              {/* Infos Produit */}
              <div className="p-4 md:p-6 text-center bg-background z-10 flex flex-col justify-end">
                <h2 className="font-serif text-lg md:text-xl text-foreground">
                  {product.name}
                </h2>
                <p className="text-[10px] md:text-xs uppercase tracking-[0.2em] text-muted-foreground mt-2">
                  {formatPrice(product.price)}
                </p>
              </div>
            </Link>
          ))}
        </div>
      </section>
      
    </div>
  );
}