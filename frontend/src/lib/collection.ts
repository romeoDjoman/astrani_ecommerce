export interface Product {
  id: string | number;
  slug: string;
  name: string;
  price: number;
  description: string;
  category_id?: number | null;
  packshot_url: string;
  lifestyle_url: string;
  // Fallbacks for older components
  tagline?: string;
  story?: string;
  tailles?: string[];
  couleurs?: string[];
  category?: string; // used for filtering mock
}

const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";

const FALLBACK_PRODUCTS: Product[] = [
  {
    id: "mocassin-signature",
    slug: "mocassin-signature",
    name: "Le Mocassin Signature",
    price: 65000,
    category: "Mocassins",
    description: "Un classique intemporel pour toutes les occasions.",
    packshot_url: "https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?q=80&w=800&auto=format&fit=crop",
    lifestyle_url: "https://images.unsplash.com/photo-1614252209844-780c73a0c644?q=80&w=800&auto=format&fit=crop",
    tailles: ["40", "41", "42", "43", "44"],
    couleurs: ["Noir", "Marron"]
  },
  {
    id: "oxford-noir",
    slug: "oxford-noir",
    name: "L'Oxford Noir",
    price: 85000,
    category: "Richelieus",
    description: "Élégance et raffinement pour vos soirées de gala.",
    packshot_url: "https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?q=80&w=800&auto=format&fit=crop",
    lifestyle_url: "https://images.unsplash.com/photo-1614252209844-780c73a0c644?q=80&w=800&auto=format&fit=crop",
    tailles: ["41", "42", "43"],
    couleurs: ["Noir"]
  },
  {
    id: "botte-cavaliere",
    slug: "botte-cavaliere",
    name: "La Botte Cavalière",
    price: 115000,
    category: "Bottes",
    description: "Pour une prestance inégalée en hiver.",
    packshot_url: "https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?q=80&w=800&auto=format&fit=crop",
    lifestyle_url: "https://images.unsplash.com/photo-1614252209844-780c73a0c644?q=80&w=800&auto=format&fit=crop",
    tailles: ["41", "42", "43", "44", "45"],
    couleurs: ["Noir", "Cognac"]
  },
  {
    id: "mocassin-velours",
    slug: "mocassin-velours",
    name: "Mocassin Velours Nuit",
    price: 68000,
    category: "Mocassins",
    description: "La subtilité du velours pour un style distingué.",
    packshot_url: "https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?q=80&w=800&auto=format&fit=crop",
    lifestyle_url: "https://images.unsplash.com/photo-1614252209844-780c73a0c644?q=80&w=800&auto=format&fit=crop",
    tailles: ["40", "41", "42"],
    couleurs: ["Bleu Nuit", "Noir"]
  }
];

export async function getProducts(): Promise<Product[]> {
  try {
    const res = await fetch(`${API_URL}/products`);
    if (!res.ok) throw new Error("Erreur de requête API");
    const data = await res.json();
    const items = Array.isArray(data) ? data : (data.data || []);
    if (items.length === 0) return FALLBACK_PRODUCTS;
    return items.map(formatProduct);
  } catch (err) {
    console.warn("L'API Laravel est inaccessible. Mode dev : données locales (Mock) utilisées.");
    return FALLBACK_PRODUCTS;
  }
}

export async function getProductBySlug(slug: string): Promise<Product> {
  try {
    const res = await fetch(`${API_URL}/products/${slug}`);
    if (!res.ok) throw new Error("Produit non trouvé via API");
    const data = await res.json();
    return formatProduct(data.data || data);
  } catch (err) {
    console.warn("L'API Laravel est inaccessible. Mode dev : données locales (Mock) utilisées.");
    const fallback = FALLBACK_PRODUCTS.find(p => p.slug === slug);
    if (!fallback) throw new Error("Produit non trouvé localement");
    return fallback;
  }
}

function formatProduct(p: any): Product {
  return {
    ...p,
    price: Number(p.price) || 0,
    packshot_url: p.packshot_url || p.imagePackshot || p.mainImage || "https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?q=80&w=800&auto=format&fit=crop",
    lifestyle_url: p.lifestyle_url || p.imageLifestyle || "https://images.unsplash.com/photo-1614252209844-780c73a0c644?q=80&w=800&auto=format&fit=crop",
    description: p.description || p.desc || "Description introuvable.",
    tailles: p.tailles || ["40", "41", "42", "43", "44"],
    couleurs: p.couleurs || ["Noir", "Marron"],
  };
}
