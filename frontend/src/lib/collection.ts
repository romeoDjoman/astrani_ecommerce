export interface Product {
  id: string;
  slug: string;
  name: string;
  tagline: string;
  desc: string;
  story: string;
  price: string;
  mainImage: string | null;
  pictures: string[];
  tailles: string[];
  couleurs: string[];
}

const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";

export async function fetchProducts(): Promise<Product[]> {
  const res = await fetch(`${API_URL}/products`);
  if (!res.ok) throw new Error("Failed to fetch products");
  const data = await res.json();
  return data.map(formatProduct);
}

export async function fetchProduct(slug: string): Promise<Product> {
  const res = await fetch(`${API_URL}/products/${slug}`);
  if (!res.ok) throw new Error("Failed to fetch product");
  const data = await res.json();
  return formatProduct(data);
}

function formatProduct(p: any): Product {
  return {
    ...p,
    tailles: typeof p.tailles === 'string' ? p.tailles.split(',').map((s: string) => s.trim()).filter(Boolean) : (p.tailles || []),
    couleurs: typeof p.couleurs === 'string' ? p.couleurs.split(',').map((s: string) => s.trim()).filter(Boolean) : (p.couleurs || []),
    pictures: Array.isArray(p.pictures) ? p.pictures : (typeof p.pictures === 'string' ? JSON.parse(p.pictures) : []),
  };
}
