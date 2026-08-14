import { createFileRoute, useNavigate } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { SiteNav } from "@/components/site-nav";
import { useAuthStore } from "@/store/auth";

import 'react-phone-number-input/style.css'
import PhoneInput, { isPossiblePhoneNumber } from 'react-phone-number-input'
import { API_URL } from '../../lib/api';

export const Route = createFileRoute("/auth/complete-profile")({
  component: CompleteProfile,
});

function CompleteProfile() {
  useEffect(() => {
    document.title = "Astrani | Compléter votre profil";
  }, []);

  const user = useAuthStore((state) => state.user);
  const token = useAuthStore((state) => state.token);
  const setUser = useAuthStore((state) => state.setUser);
  const navigate = useNavigate();

  const [firstname, setFirstname] = useState(user?.firstname || "");
  const [lastname, setLastname] = useState(user?.lastname || "");
  const [email, setEmail] = useState(user?.email || "");
  const [phone, setPhone] = useState(user?.phone || "");
  const [address, setAddress] = useState(user?.address || "");
  const [city, setCity] = useState(user?.city || "");
  const [postalCode, setPostalCode] = useState(user?.postal_code || "");
  const [country, setCountry] = useState(user?.country || "");
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (!token || !user) {
      navigate({ to: "/login" });
    }
  }, [token, user, navigate]);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    
    if (phone && !isPossiblePhoneNumber(phone)) {
      setError("Le numéro de téléphone n'est pas valide.");
      return;
    }

    if (!phone || !address || !city || !country) {
      setError("Veuillez remplir tous les champs obligatoires.");
      return;
    }

    setLoading(true);

    try {
      const res = await fetch(`${API_URL}/user/profile`, {
        method: "PUT",
        headers: { 
          "Content-Type": "application/json", 
          "Accept": "application/json",
          "Authorization": `Bearer ${token}`
        },
        body: JSON.stringify({ 
          firstname,
          lastname,
          email,
          phone,
          address,
          city,
          postal_code: postalCode,
          country
        }),
      });
      const data = await res.json();

      if (!res.ok) {
        throw new Error(data.message || "Erreur lors de la mise à jour");
      }

      setUser(data.user);
      navigate({ to: "/" });
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  if (!user) return null;

  return (
    <div className="min-h-screen bg-cream flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-xl bg-bone p-10 md:p-14 border border-espresso/10">
          <h1 className="text-3xl md:text-4xl font-serif text-center mb-6 text-espresso">Complétez votre profil</h1>
          <p className="text-center text-sm text-espresso/50 mb-10">
            Afin de finaliser la création de votre compte via Google, merci de renseigner les informations manquantes.
          </p>
          
          {error && <div className="bg-red-50 text-red-500 p-4 mb-6 text-sm text-center">{error}</div>}
          
          <form onSubmit={handleSubmit} className="flex flex-col gap-10">
            <div className="flex flex-col gap-6">
              <div className="grid grid-cols-2 gap-6">
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">Prénom</label>
                  <input type="text" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full rounded-none" value={firstname} onChange={(e) => setFirstname(e.target.value)} />
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">Nom</label>
                  <input type="text" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full rounded-none" value={lastname} onChange={(e) => setLastname(e.target.value)} />
                </div>
              </div>
              
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">Email</label>
                <input type="email" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full rounded-none" value={email} onChange={(e) => setEmail(e.target.value)} />
              </div>

              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">Téléphone *</label>
                <div className="border-b border-espresso/20 pb-1">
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
              
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">Adresse *</label>
                <input type="text" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full rounded-none" value={address} onChange={(e) => setAddress(e.target.value)} />
              </div>
              
              <div className="grid grid-cols-2 gap-6">
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">Ville *</label>
                  <input type="text" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full rounded-none" value={city} onChange={(e) => setCity(e.target.value)} />
                </div>
                <div className="flex flex-col gap-2">
                  <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">Code Postal</label>
                  <input type="text" placeholder="Optionnel" className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full placeholder:text-[10px] placeholder:uppercase placeholder:tracking-[0.2em] rounded-none" value={postalCode} onChange={(e) => setPostalCode(e.target.value)} />
                </div>
              </div>
              
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">Pays *</label>
                <input type="text" required className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full rounded-none" value={country} onChange={(e) => setCountry(e.target.value)} />
              </div>
            </div>

            <button
              type="submit"
              disabled={loading}
              className="mt-2 w-full bg-espresso text-cream py-4 text-xs uppercase tracking-[0.3em] hover:bg-cognac transition-colors disabled:opacity-50 rounded-none"
            >
              {loading ? "Enregistrement..." : "Terminer l'inscription"}
            </button>
          </form>
        </div>
      </main>
    </div>
  );
}
