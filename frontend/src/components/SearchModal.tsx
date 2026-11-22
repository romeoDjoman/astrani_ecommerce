import { useState, useEffect, useMemo } from 'react';
import { Search, X, Loader2, SlidersHorizontal } from 'lucide-react';
import { useNavigate } from '@tanstack/react-router';
import { apiFetch } from '../lib/api';
import { useTranslation } from 'react-i18next';
import { useConfigStore } from '@/store/config';

export function SearchModal({ isOpen, onClose }: { isOpen: boolean, onClose: () => void }) {
  const { t } = useTranslation();
  const { formatPrice, language, currency, rates } = useConfigStore();
  const [query, setQuery] = useState('');
  const [results, setResults] = useState<any[]>([]);
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const currentRate = useMemo(() => {
    if (currency === 'FCFA') return 1;
    const foundRate = rates.find(r => r.code === currency);
    if (foundRate) return foundRate.rate;
    if (currency === 'EUR') return 1 / 655.957;
    if (currency === 'USD') return 1 / 600;
    return 1;
  }, [currency, rates]);

  const [showFilters, setShowFilters] = useState(false);
  const [minPrice, setMinPrice] = useState<string>("");
  const [maxPrice, setMaxPrice] = useState<string>("");
  const [selectedSize, setSelectedSize] = useState<string>("");
  const [selectedColor, setSelectedColor] = useState<string>("");
  const [selectedCategory, setSelectedCategory] = useState<string>("");

  useEffect(() => {
    if (!isOpen) {
      setQuery('');
      setResults([]);
      setShowFilters(false);
      setMinPrice("");
      setMaxPrice("");
      setSelectedSize("");
      setSelectedColor("");
      setSelectedCategory("");
    }
  }, [isOpen]);

  useEffect(() => {
    if (query.trim().length < 2 && !showFilters) {
      setResults([]);
      return;
    }

    const timer = setTimeout(async () => {
      setLoading(true);
      try {
        let url = `/products`;
        if (query.trim().length >= 2) {
          url += `?q=${encodeURIComponent(query)}`;
        }
        const res = await apiFetch(url);
        let data = await res.json();
        // Fallback for wrapped data
        if (!Array.isArray(data) && data.data) {
           data = data.data;
        }
        
        // Ensure data is array
        if (Array.isArray(data)) {
            setResults(data);
        } else {
            setResults([]);
        }
      } catch (err) {
        console.error(err);
        setResults([]);
      } finally {
        setLoading(false);
      }
    }, 500);

    return () => clearTimeout(timer);
  }, [query, showFilters, language]);

  const filteredResults = useMemo(() => {
    return results.filter((p) => {
      const convertedPrice = Number(p.price) * currentRate;
      if (minPrice && convertedPrice < Number(minPrice)) return false;
      if (maxPrice && convertedPrice > Number(maxPrice)) return false;
      if (selectedSize && p.tailles) {
        const t = typeof p.tailles === "string" ? p.tailles.split(",").map((s:string)=>s.trim()) : p.tailles;
        if (!t.includes(selectedSize)) return false;
      }
      if (selectedColor && p.couleurs) {
        const c = typeof p.couleurs === "string" ? p.couleurs.split(",").map((s:string)=>s.trim()) : p.couleurs;
        if (!c.includes(selectedColor)) return false;
      }
      if (selectedCategory) {
        const cat = (p.parent_category || p.category || p.sub_category || "").toLowerCase();
        if (cat !== selectedCategory.toLowerCase()) return false;
      }
      return true;
    });
  }, [results, minPrice, maxPrice, selectedSize, selectedColor, selectedCategory, currentRate]);

  const allSizes = useMemo(() => {
    const sizes = new Set<string>();
    results.forEach(p => {
      const t = typeof p.tailles === "string" ? p.tailles.split(",").map((s:string)=>s.trim()) : (p.tailles || []);
      t.forEach((s:string) => sizes.add(s));
    });
    return Array.from(sizes).sort((a, b) => a.localeCompare(b));
  }, [results]);

  const allColors = useMemo(() => {
    const colors = new Set<string>();
    results.forEach(p => {
      const c = typeof p.couleurs === "string" ? p.couleurs.split(",").map((s:string)=>s.trim()) : (p.couleurs || []);
      c.forEach((s:string) => colors.add(s));
    });
    return Array.from(colors).sort();
  }, [results]);

  const allCategories = useMemo(() => {
    const cats = new Set<string>();
    results.forEach(p => {
      if (p.parent_category) cats.add(p.parent_category);
    });
    return Array.from(cats);
  }, [results]);


  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-[100] flex flex-col bg-cream/95 backdrop-blur-sm animate-in fade-in duration-200">
      <div className="flex flex-col px-6 py-6 border-b border-espresso/10">
        <div className="flex items-center w-full max-w-4xl mx-auto gap-4 mb-4">
          <Search className="text-espresso/40 w-6 h-6" />
          <input
            type="text"
            autoFocus
            placeholder={t('search_modal.placeholder', 'Rechercher un produit, une catégorie...')}
            className="w-full bg-transparent border-none outline-none text-2xl font-serif text-espresso placeholder:text-espresso/30"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
          />
          {loading && <Loader2 className="w-6 h-6 animate-spin text-espresso/40" />}
          <button 
            onClick={() => setShowFilters(!showFilters)}
            className={`px-4 py-2 rounded-none transition-colors flex items-center gap-2 text-[10px] uppercase tracking-widest ${showFilters ? 'bg-espresso text-cream' : 'border border-espresso/20 hover:border-cognac text-espresso'}`}
          >
            <SlidersHorizontal className="w-4 h-4" />
            <span className="hidden md:inline">{t('search_modal.filters', 'Filtres')}</span>
          </button>
          <button onClick={onClose} className="p-2 hover:bg-espresso/5 rounded-none transition-colors ml-2">
            <X className="w-6 h-6 text-espresso" />
          </button>
        </div>

        {showFilters && (
          <div className="max-w-4xl mx-auto w-full grid grid-cols-2 md:grid-cols-5 gap-4 pt-4 border-t border-espresso/10">
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-2 text-espresso/60">{t('search_modal.category', 'Catégorie')}</label>
              <select 
                value={selectedCategory}
                onChange={(e) => setSelectedCategory(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-1 outline-none text-[10px] uppercase tracking-widest text-espresso focus:border-cognac rounded-none"
              >
                <option value="">{t('search_modal.all', 'Toutes')}</option>
                {allCategories.map(c => <option key={c} value={c}>{c}</option>)}
              </select>
            </div>
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-2 text-espresso/60">
                {t('search_modal.min_price', 'Prix Min')} ({currency})
              </label>
              <input 
                type="number" 
                placeholder="0"
                value={minPrice}
                onChange={(e) => setMinPrice(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-1 outline-none text-[10px] tracking-widest text-espresso focus:border-cognac rounded-none"
              />
            </div>
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-2 text-espresso/60">
                {t('search_modal.max_price', 'Prix Max')} ({currency})
              </label>
              <input 
                type="number" 
                placeholder={currency === 'FCFA' ? '1000000' : '1500'}
                value={maxPrice}
                onChange={(e) => setMaxPrice(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-1 outline-none text-[10px] tracking-widest text-espresso focus:border-cognac rounded-none"
              />
            </div>
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-2 text-espresso/60">{t('search_modal.size', 'Pointure')}</label>
              <select 
                value={selectedSize}
                onChange={(e) => setSelectedSize(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-1 outline-none text-[10px] uppercase tracking-widest text-espresso focus:border-cognac rounded-none"
              >
                <option value="">{t('search_modal.all', 'Toutes')}</option>
                {allSizes.map(s => <option key={s} value={s}>{s}</option>)}
              </select>
            </div>
            <div>
              <label className="block text-[10px] uppercase tracking-[0.2em] mb-2 text-espresso/60">{t('search_modal.color', 'Couleur')}</label>
              <select 
                value={selectedColor}
                onChange={(e) => setSelectedColor(e.target.value)}
                className="w-full bg-transparent border-b border-espresso/20 pb-1 outline-none text-[10px] uppercase tracking-widest text-espresso focus:border-cognac rounded-none"
              >
                <option value="">{t('search_modal.all', 'Toutes')}</option>
                {allColors.map(c => <option key={c} value={c}>{c}</option>)}
              </select>
            </div>
          </div>
        )}
      </div>

      <div className="flex-1 overflow-y-auto py-8 px-6">
        <div className="max-w-4xl mx-auto">
          {((query.trim().length >= 2) || showFilters) && !loading && filteredResults.length === 0 && (
            <div className="text-center py-20">
              <p className="font-serif text-2xl text-espresso">{t('search_modal.no_results', 'Aucun résultat trouvé.')}</p>
              <p className="mt-4 text-[10px] uppercase tracking-widest text-espresso/60">{t('search_modal.no_results_sub', "Essayez d'autres mots-clés ou modifiez vos filtres.")}</p>
            </div>
          )}

          {filteredResults.length > 0 && (
            <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
              {filteredResults.map((product) => (
                <div 
                  key={product.id} 
                  className="group cursor-pointer"
                  onClick={() => {
                    navigate({ to: `/collection/${product.slug}` });
                    onClose();
                  }}
                >
                  <div className="aspect-[3/4] overflow-hidden bg-cream mb-4 rounded-none">
                    <img
                      src={product.mainImage || product.packshot_url}
                      alt={product.name}
                      className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                    />
                  </div>
                  <h3 className="text-sm font-medium uppercase tracking-widest truncate text-espresso">{product.name}</h3>
                  <p className="text-[10px] tracking-widest text-espresso/70 mt-1">{formatPrice(product.price)}</p>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>
    </div>
  );
}
