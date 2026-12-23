import { QueryClient, QueryClientProvider } from "@tanstack/react-query";
import {
  Outlet,
  Link,
  createRootRouteWithContext,
  useRouter,
  HeadContent,
  Scripts,
} from "@tanstack/react-router";
import { useEffect, type ReactNode } from "react";

import appCss from "../styles.css?url";
import { reportLovableError } from "../lib/lovable-error-reporting";

function NotFoundComponent() {
  return (
    <div className="flex min-h-screen items-center justify-center bg-background px-4">
      <div className="max-w-md text-center">
        <h1 className="text-7xl font-bold text-foreground">404</h1>
        <h2 className="mt-4 text-xl font-semibold text-foreground">Page not found</h2>
        <p className="mt-2 text-sm text-muted-foreground">
          The page you're looking for doesn't exist or has been moved.
        </p>
        <div className="mt-6">
          <Link
            to="/"
            className="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
          >
            Go home
          </Link>
        </div>
      </div>
    </div>
  );
}

function ErrorComponent({ error, reset }: { error: Error; reset: () => void }) {
  console.error(error);
  const router = useRouter();
  useEffect(() => {
    reportLovableError(error, { boundary: "tanstack_root_error_component" });
  }, [error]);

  return (
    <div className="flex min-h-screen items-center justify-center bg-background px-4">
      <div className="max-w-md text-center">
        <h1 className="text-xl font-semibold tracking-tight text-foreground">
          This page didn't load
        </h1>
        <p className="mt-2 text-sm text-muted-foreground">
          Something went wrong on our end. You can try refreshing or head back home.
        </p>
        <div className="mt-6 flex flex-wrap justify-center gap-2">
          <button
            onClick={() => {
              router.invalidate();
              reset();
            }}
            className="inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
          >
            Try again
          </button>
          <Link
            to="/"
            className="inline-flex items-center justify-center rounded-md border border-input bg-background px-4 py-2 text-sm font-medium text-foreground transition-colors hover:bg-accent"
          >
            Go home
          </Link>
        </div>
      </div>
    </div>
  );
}

export const Route = createRootRouteWithContext<{ queryClient: QueryClient }>()({
  head: () => ({
    meta: [
      { charSet: "utf-8" },
      { name: "viewport", content: "width=device-width, initial-scale=1" },
      { title: "Astrani | Chaussures & Mocassins en Cuir Artisanal de Côte d'Ivoire" },
      { name: "description", content: "Découvrez Astrani : mocassins, tennis et souliers d'exception en cuir véritable, fabriqués artisanalement en Côte d'Ivoire." },
      { name: "author", content: "Astrani" },
      { property: "og:title", content: "Astrani | Chaussures & Mocassins en Cuir Artisanal de Côte d'Ivoire" },
      { property: "og:description", content: "Découvrez Astrani : mocassins, tennis et souliers d'exception en cuir véritable, fabriqués artisanalement en Côte d'Ivoire." },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary_large_image" },
    ],
    links: [
      {
        rel: "stylesheet",
        href: appCss,
      },
      { rel: "preconnect", href: "https://fonts.googleapis.com" },
      { rel: "preconnect", href: "https://fonts.gstatic.com", crossOrigin: "anonymous" },
      { rel: "stylesheet", href: "https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500;1,600&family=Karla:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,500&display=swap" },
      { rel: "icon", href: "/favicon.svg?v=2", type: "image/svg+xml" },
      { rel: "alternate icon", href: "/favicon.ico?v=2", type: "image/x-icon" },
      { rel: "apple-touch-icon", href: "/favicon.svg?v=2" },
    ],
  }),
  shellComponent: RootShell,
  component: RootComponent,
  notFoundComponent: NotFoundComponent,
  errorComponent: ErrorComponent,
});

function RootShell({ children }: { children: ReactNode }) {
  return (
    <>
      <HeadContent />
      {children}
      <Scripts />
    </>
  );
}


import { CartDrawer } from "../components/CartDrawer";
import { SiteNav } from "../components/site-nav";
import { Footer } from "../components/Footer";
import { CookieBanner } from "../components/CookieBanner";
import { Toaster } from "@/components/ui/sonner";

import { useConfigStore } from "@/store/config";
import { apiFetch } from "@/lib/api";
import { useAuthStore } from "@/store/auth";

function RootComponent() {
  const { queryClient } = Route.useRouteContext();
  const router = useRouter();
  const setRates = useConfigStore(state => state.setRates);
  const { autoDetected, setCurrency, setAutoDetected, language } = useConfigStore();
  const { token, setUser, logout } = useAuthStore();

  useEffect(() => {
    if (!token) return;
    apiFetch('/user')
      .then(async (res) => {
        if (!res.ok) throw new Error('Session expired');
        return res.json();
      })
      .then(setUser)
      .catch(() => logout());
  }, [token, setUser, logout]);

  useEffect(() => {
    queryClient.invalidateQueries();
    router.invalidate();
  }, [language, queryClient, router]);

  useEffect(() => {
    // Fetch global config on app load
    apiFetch('/config')
      .then(res => res.json())
      .then(data => {
         if (data.rates) {
           setRates(data.rates);
         }
      })
      .catch(console.error);

    // Auto-detect currency based on location if not already detected
    if (!autoDetected) {
      fetch('https://get.geojs.io/v1/ip/country.json')
        .then(res => res.json())
        .then(data => {
          if (data && data.country) {
            const country = data.country.toUpperCase();
            // European countries using Euro
            const euroCountries = ['FR', 'DE', 'IT', 'ES', 'PT', 'BE', 'NL', 'AT', 'IE', 'FI', 'GR', 'CY', 'MT', 'LU', 'SI', 'SK', 'EE', 'LV', 'LT'];
            // North America
            const usdCountries = ['US', 'CA', 'GB'];

            if (euroCountries.includes(country)) {
              setCurrency('EUR');
            } else if (usdCountries.includes(country)) {
              setCurrency('USD');
            } else {
              // Default to FCFA for Africa and others
              setCurrency('FCFA');
            }
            setAutoDetected(true);
          }
        })
        .catch(err => {
          console.error('Failed to detect location for currency', err);
        });
    }
  }, [autoDetected, setCurrency, setAutoDetected, setRates]);

  return (
    <QueryClientProvider client={queryClient}>
      <div className="flex flex-col min-h-screen bg-background text-foreground">
        <SiteNav />
        <main className="flex-grow pt-[80px]">
          <Outlet />
        </main>
        <Footer />
        <CartDrawer />
        <Toaster />
        <CookieBanner />
      </div>
    </QueryClientProvider>
  );
}
