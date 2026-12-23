export interface Product {
  id: string | number;
  slug: string;
  name: string;
  reference?: string;
  price: number;
  description: string;
  category_id?: number | null;
  packshot_url: string;
  lifestyle_url: string;
  // Fallbacks for older components
  tagline?: string;
  story?: string;
  tailles?: string[];
  stock?: number | null;
  couleurs?: string[];
  category?: string; // fallback / backward compatibility
  parent_category?: string | null;
  sub_category?: string | null;
  pictures?: { url: string; color?: string | null }[];
  perks_data?: { title: string; description: string; icon: string }[];
  whatsapp_link?: string;
}

import { apiFetch } from "./api";

export async function getProducts(): Promise<Product[]> {
  const res = await apiFetch(`/products`);
  if (!res.ok) throw new Error("Erreur de requête API");
  const data = await res.json();
  const items = Array.isArray(data) ? data : (data.data || []);
  if (items.length === 0) throw new Error("Aucun produit trouvé.");
  return items.map(formatProduct);
}

export async function getProductBySlug(slug: string): Promise<Product> {
  const res = await apiFetch(`/products/${slug}`);
  if (!res.ok) throw new Error("Produit non trouvé via API");
  const data = await res.json();
  return formatProduct(data.data || data);
}

function formatProduct(p: any): Product {
  return {
    ...p,
    price: Number(p.price) || 0,
    packshot_url: p.packshot_url || p.imagePackshot || p.mainImage || "",
    lifestyle_url: p.lifestyle_url || p.imageLifestyle || "",
    description: p.description || p.desc || "",
    tailles: typeof p.tailles === "string" ? p.tailles.split(",").map((s: string) => s.trim()) : (p.tailles || []),
    couleurs: typeof p.couleurs === "string" ? p.couleurs.split(",").map((s: string) => s.trim()) : (p.couleurs || []),
    parent_category: p.parent_category || null,
    sub_category: p.sub_category || null,
    pictures: p.pictures || [],
    stock: p.stock ?? null,
    perks_data: p.perks_data || [],
    whatsapp_link: p.whatsapp_link || "",
  };
}
