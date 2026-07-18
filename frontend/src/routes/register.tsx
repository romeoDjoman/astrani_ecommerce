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

      navigate({ to: "/verify-email-notice" });
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  return (
    <div className="min-h-screen bg-background flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-24 pb-12 px-4">
        <div className="w-full max-w-2xl bg-white p-8 rounded-xl shadow-sm border border-border/40">
          <h1 className="text-2xl font-serif text-center mb-6">Créer un compte</h1>
          {error && <div className="bg-red-50 text-red-500 p-3 rounded-md mb-4 text-sm">{error}</div>}
          <form onSubmit={handleSubmit} className="space-y-4">
            
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              {/* Informations personnelles */}
              <div className="space-y-4">
                <h2 className="text-lg font-medium border-b pb-2">Informations personnelles</h2>
                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <label className="block text-sm font-medium mb-1">Prénom</label>
                    <input type="text" required className="w-full border border-border rounded-md px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none" value={firstname} onChange={(e) => setFirstname(e.target.value)} />
                  </div>
                  <div>
                    <label className="block text-sm font-medium mb-1">Nom</label>
                    <input type="text" required className="w-full border border-border rounded-md px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none" value={lastname} onChange={(e) => setLastname(e.target.value)} />
                  </div>
                </div>
                <div>
                  <label className="block text-sm font-medium mb-1">Email</label>
                  <input type="email" required className="w-full border border-border rounded-md px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none" value={email} onChange={(e) => setEmail(e.target.value)} />
                </div>
                <div>
                  <label className="block text-sm font-medium mb-1">Téléphone</label>
                  <PhoneInput
                    defaultCountry="CI"
                    international
                    countryCallingCodeEditable={false}
                    className="w-full"
                    value={phone}
                    onChange={(value) => setPhone(value as string)}
                  />
                </div>
              </div>

              {/* Adresse et Sécurité */}
              <div className="space-y-4">
                <h2 className="text-lg font-medium border-b pb-2">Adresse & Sécurité</h2>
                <div>
                  <label className="block text-sm font-medium mb-1">Adresse</label>
                  <input type="text" className="w-full border border-border rounded-md px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none" value={address} onChange={(e) => setAddress(e.target.value)} />
                </div>
                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <label className="block text-sm font-medium mb-1">Ville</label>
                    <input type="text" className="w-full border border-border rounded-md px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none" value={city} onChange={(e) => setCity(e.target.value)} />
                  </div>
                  <div>
                    <label className="block text-sm font-medium mb-1">Pays</label>
                    <input type="text" className="w-full border border-border rounded-md px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none" value={country} onChange={(e) => setCountry(e.target.value)} />
                  </div>
                </div>
                <div>
                  <label className="block text-sm font-medium mb-1">Mot de passe</label>
                  <input type="password" required minLength={8} className="w-full border border-border rounded-md px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none" value={password} onChange={(e) => setPassword(e.target.value)} />
                </div>
                <div>
                  <label className="block text-sm font-medium mb-1">Confirmer mot de passe</label>
                  <input type="password" required minLength={8} className="w-full border border-border rounded-md px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none" value={passwordConfirmation} onChange={(e) => setPasswordConfirmation(e.target.value)} />
                </div>
              </div>
            </div>

            <button
              type="submit"
              disabled={loading}
              className="w-full bg-primary text-primary-foreground py-3 rounded-md hover:bg-primary/90 transition-colors disabled:opacity-50 mt-6 font-medium"
            >
              {loading ? "Création du compte..." : "S'inscrire"}
            </button>
          </form>

          <div className="mt-4 flex items-center justify-between">
            <hr className="w-full border-gray-300" />
            <span className="p-2 text-gray-400 text-sm">ou</span>
            <hr className="w-full border-gray-300" />
          </div>

          <button
            onClick={async () => {
              const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
              const res = await fetch(`${API_URL}/auth/google/redirect`);
              const data = await res.json();
              if (data.url) window.location.href = data.url;
            }}
            className="w-full bg-white text-gray-700 border border-gray-300 py-3 rounded-md hover:bg-gray-50 transition-colors flex justify-center items-center gap-2 mt-4 font-medium"
          >
            <svg className="w-5 h-5" viewBox="0 0 24 24">
              <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" />
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
            </svg>
            S'inscrire avec Google
          </button>

          <div className="mt-6 text-center text-sm text-muted-foreground">
            Déjà un compte ?{" "}
            <Link to="/login" search={search} className="text-primary hover:underline">
              Se connecter
            </Link>
          </div>
        </div>
      </main>
    </div>
  );
}
