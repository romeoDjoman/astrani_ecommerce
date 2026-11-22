import { createFileRoute, Link, useNavigate } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { SiteNav } from "@/components/site-nav";
import { useAuthStore } from "@/store/auth";

import 'react-phone-number-input/style.css'
import PhoneInput, { isPossiblePhoneNumber } from 'react-phone-number-input'
import { API_URL } from '../lib/api';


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
      const res = await fetch(`${API_URL}/register`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify({ 
          firstname, 
          lastname, 
          email: email.trim().toLowerCase(), 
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

      navigate({
        to: "/verify-email-notice",
        search: {
          email: email.trim().toLowerCase(),
          redirect: search.redirect,
        },
      });
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-cream flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-2xl bg-cream p-10 md:p-14 border border-espresso/10">
          <h1 className="text-3xl md:text-4xl font-serif text-center mb-10 text-espresso">Créer un compte</h1>
          {error && <div className="bg-red-50/50 text-red-500 border border-red-200 p-4 mb-6 text-sm text-center">{error}</div>}
          <form onSubmit={handleSubmit} className="flex flex-col gap-10">
            
            <div className="grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16">
              {/* Informations personnelles */}
              <div className="flex flex-col gap-6">
                <h2 className="text-xs uppercase tracking-[0.3em] text-espresso/60 border-b border-espresso/20 pb-4 mb-2 font-medium">Informations personnelles</h2>
                <div className="grid grid-cols-2 gap-6">
                  <div className="flex flex-col gap-2">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Prénom</label>
                    <input type="text" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none" value={firstname} onChange={(e) => setFirstname(e.target.value)} />
                  </div>
                  <div className="flex flex-col gap-2">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Nom</label>
                    <input type="text" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none" value={lastname} onChange={(e) => setLastname(e.target.value)} />
                  </div>
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Email</label>
                  <input type="email" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none" value={email} onChange={(e) => setEmail(e.target.value)} />
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Téléphone</label>
                  <div className="border-b border-espresso/20 pb-1 text-espresso">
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
                <h2 className="text-xs uppercase tracking-[0.3em] text-espresso/60 border-b border-espresso/20 pb-4 mb-2 font-medium">Adresse & Sécurité</h2>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Adresse</label>
                  <input type="text" className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none" value={address} onChange={(e) => setAddress(e.target.value)} />
                </div>
                <div className="grid grid-cols-2 gap-6">
                  <div className="flex flex-col gap-2">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Ville</label>
                    <input type="text" className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none" value={city} onChange={(e) => setCity(e.target.value)} />
                  </div>
                  <div className="flex flex-col gap-2">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Code Postal</label>
                    <input type="text" placeholder="Optionnel" className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso placeholder:text-espresso/30 placeholder:text-[10px] placeholder:uppercase placeholder:tracking-[0.2em] rounded-none" value={postalCode} onChange={(e) => setPostalCode(e.target.value)} />
                  </div>
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Pays</label>
                  <input type="text" className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none" value={country} onChange={(e) => setCountry(e.target.value)} />
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Mot de passe</label>
                  <input type="password" required minLength={8} className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none" value={password} onChange={(e) => setPassword(e.target.value)} />
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Confirmer mot de passe</label>
                  <input type="password" required minLength={8} className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none" value={passwordConfirmation} onChange={(e) => setPasswordConfirmation(e.target.value)} />
                </div>
              </div>
            </div>

            <button
              type="submit"
              disabled={loading}
              className="mt-6 w-full bg-espresso text-cream py-4 text-xs font-medium uppercase tracking-[0.3em] hover:bg-cognac transition-colors disabled:opacity-50 rounded-none"
            >
              {loading ? "Création du compte..." : "S'inscrire"}
            </button>
          </form>

          <div className="mt-10 flex items-center justify-center gap-4">
            <div className="h-[1px] bg-espresso/10 flex-grow"></div>
            <span className="text-[10px] uppercase tracking-[0.2em] text-espresso/40">ou</span>
            <div className="h-[1px] bg-espresso/10 flex-grow"></div>
          </div>

          <button
            onClick={async () => {
              const res = await fetch(`${API_URL}/auth/google/redirect`);
              const data = await res.json();
              if (data.url) window.location.href = data.url;
            }}
            className="mt-8 w-full bg-transparent border border-espresso/20 text-espresso py-4 text-xs font-medium tracking-[0.1em] hover:border-espresso hover:bg-espresso/5 transition-colors flex justify-center items-center gap-3 rounded-none"
          >
            <svg className="w-4 h-4" viewBox="0 0 24 24">
              <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
            </svg>
            S'inscrire avec Google
          </button>

          <div className="mt-10 text-center text-xs tracking-widest text-espresso/60">
            Déjà un compte ?{" "}
            <Link to="/login" search={search} className="text-espresso hover:text-cognac transition-colors underline underline-offset-4 font-medium">
              Se connecter
            </Link>
          </div>
        </div>
      </main>
    </div>
  );
}
