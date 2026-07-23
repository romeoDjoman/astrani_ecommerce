import { useConfigStore } from "../store/config";

// The base API URL is expected to be defined either via Vite env or directly.
// Let's fallback to http://localhost:8000/api for now, matching other fetches.
export const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";

export async function apiFetch(endpoint: string, options: RequestInit = {}) {
  const language = useConfigStore.getState().language;
  const token = localStorage.getItem('auth-storage') ? JSON.parse(localStorage.getItem('auth-storage') as string)?.state?.token : null;

  const headers = new Headers(options.headers || {});
  headers.set('Accept-Language', language);
  headers.set('Accept', 'application/json');

  if (token && !headers.has('Authorization')) {
    headers.set('Authorization', `Bearer ${token}`);
  }

  // Ensure Content-Type is application/json for POST/PUT if body is stringified json
  if (options.body && typeof options.body === 'string' && !headers.has('Content-Type')) {
     headers.set('Content-Type', 'application/json');
  }

  // endpoint might already start with API_URL or just be a path
  const url = endpoint.startsWith("http") ? endpoint : `${API_URL}${endpoint.startsWith('/') ? '' : '/'}${endpoint}`;

  return fetch(url, {
    ...options,
    headers,
  });
}
