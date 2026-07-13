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

const API_URL = "http://localhost/api";

export async function fetchProducts(): Promise<Product[]> {
  const res = await fetch(`${API_URL}/products`);
  if (!res.ok) throw new Error("Failed to fetch products");
  return res.json();
}

export async function fetchProduct(slug: string): Promise<Product> {
  const res = await fetch(`${API_URL}/products/${slug}`);
  if (!res.ok) throw new Error("Failed to fetch product");
  return res.json();
}
