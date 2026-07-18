import { useState, useEffect } from 'react';
import { Search, X, Loader2 } from 'lucide-react';
import { useNavigate } from '@tanstack/react-router';

export function SearchModal({ isOpen, onClose }: { isOpen: boolean, onClose: () => void }) {
  const [query, setQuery] = useState('');
  const [results, setResults] = useState<any[]>([]);
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  useEffect(() => {
    if (!isOpen) {
      setQuery('');
      setResults([]);
    }
  }, [isOpen]);

  useEffect(() => {
    if (query.trim().length < 2) {
      setResults([]);
      return;
    }

    const timer = setTimeout(async () => {
      setLoading(true);
      try {
        const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
        const res = await fetch(`${API_URL}/products?q=${encodeURIComponent(query)}`);
        const data = await res.json();
        setResults(data);
      } catch (err) {
        console.error(err);
      } finally {
        setLoading(false);
      }
    }, 500);

    return () => clearTimeout(timer);
  }, [query]);

  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-[100] flex flex-col bg-background/95 backdrop-blur-sm animate-in fade-in duration-200">
      <div className="flex items-center justify-between px-6 py-6 border-b border-border/40">
        <div className="flex items-center w-full max-w-3xl mx-auto gap-4">
          <Search className="text-muted-foreground w-6 h-6" />
          <input
            type="text"
            autoFocus
            placeholder="Rechercher un produit, une catégorie..."
            className="w-full bg-transparent border-none outline-none text-2xl font-serif placeholder:text-muted-foreground/50"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
          />
          {loading && <Loader2 className="w-6 h-6 animate-spin text-muted-foreground" />}
          <button onClick={onClose} className="p-2 hover:bg-muted rounded-full transition-colors ml-auto">
            <X className="w-6 h-6 text-foreground" />
          </button>
        </div>
      </div>

      <div className="flex-1 overflow-y-auto py-8 px-6">
        <div className="max-w-3xl mx-auto">
          {query.trim().length >= 2 && !loading && results.length === 0 && (
            <div className="text-center py-20">
              <p className="text-xl text-muted-foreground">Aucun résultat trouvé pour "{query}"</p>
              <p className="mt-2 text-sm text-muted-foreground">Essayez d'autres mots-clés ou naviguez dans nos collections.</p>
            </div>
          )}

          {results.length > 0 && (
            <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
              {results.map((product) => (
                <div 
                  key={product.id} 
                  className="group cursor-pointer"
                  onClick={() => {
                    navigate({ to: `/collection/${product.slug}` });
                    onClose();
                  }}
                >
                  <div className="aspect-[3/4] overflow-hidden bg-muted mb-4 rounded-md">
                    <img
                      src={product.mainImage}
                      alt={product.name}
                      className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />
                  </div>
                  <h3 className="text-sm font-medium uppercase tracking-widest truncate">{product.name}</h3>
                  <p className="text-sm text-muted-foreground mt-1">{product.price.toLocaleString('fr-FR')} FCFA</p>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
