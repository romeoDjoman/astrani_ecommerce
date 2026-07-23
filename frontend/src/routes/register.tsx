import { createFileRoute, Link, useNavigate } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { SiteNav } from "@/components/site-nav";
import { useAuthStore } from "@/store/auth";

import 'react-phone-number-input/style.css'
import PhoneInput, { isPossiblePhoneNumber } from 'react-phone-number-input'

export const Route = createFileRoute("/register")({
  component: Register,
});

function Register() {
  useEffect(() => {
    document.title = "Astrani | Inscription";
  }, []);
  const [firstname, setFirstname] = useState("");
  const [lastname, setLastname] = useState("");
  const [email, setEmail] = useState("");
  const [phone, setPhone] = useState("");
  const [address, setAddress] = useState("");
  const [city, setCity] = useState("");
  const [postalCode, setPostalCode] = useState("");
  const [country, setCountry] = useState("");
  const [password, setPassword] = useState("");
  const [passwordConfirmation, setPasswordConfirmation] = useState("");
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);
  
  const setToken = useAuthStore((state) => state.setToken);
  const setUser = useAuthStore((state) => state.setUser);
  const navigate = useNavigate();
  const search = Route.useSearch<{ redirect?: string }>();

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    
    if (phone && !isPossiblePhoneNumber(phone)) {
      setError("Le numéro de téléphone n'est pas valide.");
      return;
    }

    setLoading(true);

    try {
      const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
      const res = await fetch(`${API_URL}/register`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify({ 
          firstname, 
          lastname, 
          email, 
          phone,
          address,
          city,
          postal_code: postalCode,
          country,
          password, 
          password_confirmation: passwordConfirmation 
        }),
      });
      const data = await res.json();

      if (!res.ok) {
        throw new Error(data.message || "Erreur d'inscription");
      }

      setToken(data.access_token);
      setUser(data.user);

      if (search.redirect === "checkout") {
        navigate({ to: "/checkout" });
      } else {
        navigate({ to: "/verify-email-notice" });
      }
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-background flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-2xl bg-secondary/30 p-10 md:p-14">
          <h1 className="text-3xl md:text-4xl font-serif text-center mb-10">Créer un compte</h1>
          {error && <div className="bg-red-50 text-red-500 p-4 mb-6 text-sm text-center">{error}</div>}
          <form onSubmit={handleSubmit} className="flex flex-col gap-10">
            
            <div className="grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16">
              {/* Informations personnelles */}
              <div className="flex flex-col gap-6">
                <h2 className="text-xs uppercase tracking-[0.3em] text-muted-foreground border-b border-border pb-4 mb-2">Informations personnelles</h2>
                <div className="grid grid-cols-2 gap-6">
                  <div className="flex flex-col gap-2">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Prénom</label>
                    <input type="text" required className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full" value={firstname} onChange={(e) => setFirstname(e.target.value)} />
                  </div>
                  <div className="flex flex-col gap-2">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Nom</label>
                    <input type="text" required className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full" value={lastname} onChange={(e) => setLastname(e.target.value)} />
                  </div>
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Email</label>
                  <input type="email" required className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full" value={email} onChange={(e) => setEmail(e.target.value)} />
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Téléphone</label>
                  <div className="border-b border-border pb-1">
                    <PhoneInput
                      defaultCountry="CI"
                      international
                      countryCallingCodeEditable={false}
                      className="w-full bg-transparent focus:outline-none"
                      style={{ '--PhoneInput-color--focus': 'transparent', backgroundColor: 'transparent' } as any}
                      value={phone}
                      onChange={(value) => setPhone(value as string)}
                    />
                  </div>
                </div>
              </div>

              {/* Adresse et Sécurité */}
              <div className="flex flex-col gap-6">
                <h2 className="text-xs uppercase tracking-[0.3em] text-muted-foreground border-b border-border pb-4 mb-2">Adresse & Sécurité</h2>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Adresse</label>
                  <input type="text" className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full" value={address} onChange={(e) => setAddress(e.target.value)} />
                </div>
                <div className="grid grid-cols-2 gap-6">
                  <div className="flex flex-col gap-2">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Ville</label>
                    <input type="text" className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full" value={city} onChange={(e) => setCity(e.target.value)} />
                  </div>
                  <div className="flex flex-col gap-2">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Code Postal</label>
                    <input type="text" placeholder="Optionnel" className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full placeholder:text-[10px] placeholder:uppercase placeholder:tracking-[0.2em]" value={postalCode} onChange={(e) => setPostalCode(e.target.value)} />
                  </div>
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Pays</label>
                  <input type="text" className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full" value={country} onChange={(e) => setCountry(e.target.value)} />
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Mot de passe</label>
                  <input type="password" required minLength={8} className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full" value={password} onChange={(e) => setPassword(e.target.value)} />
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Confirmer mot de passe</label>
                  <input type="password" required minLength={8} className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full" value={passwordConfirmation} onChange={(e) => setPasswordConfirmation(e.target.value)} />
                </div>
              </div>
            </div>

            <button
              type="submit"
              disabled={loading}
              className="mt-6 w-full bg-primary text-primary-foreground py-4 text-xs uppercase tracking-[0.3em] hover:bg-[#4A3320] transition-colors disabled:opacity-50"
            >
              {loading ? "Création du compte..." : "S'inscrire"}
            </button>
          </form>

          <div className="mt-10 flex items-center justify-center gap-4">
            <div className="h-[1px] bg-border flex-grow"></div>
            <span className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">ou</span>
            <div className="h-[1px] bg-border flex-grow"></div>
          </div>

          <button
            onClick={async () => {
              const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
              const res = await fetch(`${API_URL}/auth/google/redirect`);
              const data = await res.json();
              if (data.url) window.location.href = data.url;
            }}
            className="mt-8 w-full bg-transparent border border-border text-foreground py-4 text-xs tracking-[0.1em] hover:border-foreground transition-colors flex justify-center items-center gap-3"
          >
            <svg className="w-4 h-4" viewBox="0 0 24 24">
              <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
            </svg>
            S'inscrire avec Google
          </button>

          <div className="mt-10 text-center text-xs tracking-widest text-muted-foreground">
            Déjà un compte ?{" "}
            <Link to="/login" search={search} className="text-foreground hover:text-accent transition-colors underline underline-offset-4">
              Se connecter
            </Link>
          </div>
        </div>
      </main>
    </div>
  );
}
