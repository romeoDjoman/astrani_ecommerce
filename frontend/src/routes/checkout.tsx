import { createFileRoute, useNavigate } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { SiteNav } from "@/components/site-nav";
import { useAuthStore } from "@/store/auth";
import { useCartStore } from "@/store/cart";
import { useConfigStore } from "@/store/config";
import { useTranslation } from "react-i18next";
import { FadeIn } from "@/components/FadeIn";

export const Route = createFileRoute("/checkout")({
  component: Checkout,
});

function Checkout() {
  const { user, token } = useAuthStore();
  const { items, totalPrice } = useCartStore();
  const { currency, formatPrice, language } = useConfigStore();
  const navigate = useNavigate();
  const { t } = useTranslation();

  // Redirect to login if not authenticated
  useEffect(() => {
    if (!user || !token) {
      navigate({ to: "/login", search: { redirect: "checkout" } });
    }
    if (items.length === 0) {
      navigate({ to: "/cart" });
    }
    document.title = "Astrani | Paiement";
  }, [user, token, items, navigate]);

  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  // Billing states
  const [billingAddress, setBillingAddress] = useState(user?.address || "");
  const [billingCity, setBillingCity] = useState(user?.city || "");
  const [billingPostalCode, setBillingPostalCode] = useState(user?.postal_code || "");
  const [billingCountry, setBillingCountry] = useState(user?.country || "FR");
  const [billingPhone, setBillingPhone] = useState(user?.phone || "");

  // Shipping states
  const [sameAsBilling, setSameAsBilling] = useState(true);
  const [shippingAddress, setShippingAddress] = useState("");
  const [shippingCity, setShippingCity] = useState("");
  const [shippingPostalCode, setShippingPostalCode] = useState("");
  const [shippingCountry, setShippingCountry] = useState("FR");

  // Promo Code states
  const [promoCode, setPromoCode] = useState("");
  const [promoError, setPromoError] = useState("");
  const [promoSuccess, setPromoSuccess] = useState("");
  const [validPromoCode, setValidPromoCode] = useState("");
  const [discountAmount, setDiscountAmount] = useState(0);
  const [isApplyingPromo, setIsApplyingPromo] = useState(false);

  const finalTotal = Math.max(0, totalPrice() - discountAmount);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    setLoading(true);

    try {
      const { apiFetch } = await import("@/lib/api");

      const payload = {
        items,
        currency,
        locale: language,
        billing_address: {
          line1: billingAddress,
          city: billingCity,
          postal_code: billingPostalCode,
          country: billingCountry,
          phone: billingPhone,
        },
        shipping_address: sameAsBilling
          ? {
              line1: billingAddress,
              city: billingCity,
              postal_code: billingPostalCode,
              country: billingCountry,
            }
          : {
              line1: shippingAddress,
              city: shippingCity,
              postal_code: shippingPostalCode,
              country: shippingCountry,
            },
        promo_code: validPromoCode,
      };

      const response = await apiFetch(`/checkout`, {
        method: "POST",
        body: JSON.stringify(payload),
      });

      const data = await response.json();

      if (data.url) {
        window.location.href = data.url;
      } else {
        setError("Erreur lors de l'initialisation du paiement.");
        setLoading(false);
      }
    } catch (err) {
      setError("Impossible de contacter le serveur de paiement.");
      setLoading(false);
    }
  };

  if (!user || items.length === 0) return null;

  const handleApplyPromo = async () => {
    if (!promoCode.trim()) return;
    setIsApplyingPromo(true);
    setPromoError("");
    setPromoSuccess("");
    
    try {
      const { apiFetch } = await import("@/lib/api");
      const response = await apiFetch("/promo-codes/validate", {
        method: "POST",
        body: JSON.stringify({
          code: promoCode,
          subtotal: totalPrice()
        }),
      });

      const data = await response.json();

      if (!response.ok) {
        setPromoError(data.error || "Code invalide.");
        setDiscountAmount(0);
        setValidPromoCode("");
      } else {
        setPromoSuccess(`Code appliqué avec succès. Réduction : ${data.type === 'percentage' ? data.value + '%' : formatPrice(data.value)}`);
        setDiscountAmount(data.discount_amount);
        setValidPromoCode(data.code);
      }
    } catch (err) {
      setPromoError("Impossible de vérifier le code.");
    } finally {
      setIsApplyingPromo(false);
    }
  };

  return (
    <div className="min-h-screen bg-background text-foreground flex flex-col font-sans">
      <SiteNav />
      <main className="flex-grow pt-32 pb-24 px-6 md:px-10 max-w-7xl mx-auto w-full">
        <FadeIn direction="up">
          <div className="mb-12 text-center md:text-left">
            <h1 className="text-4xl md:text-5xl font-serif tracking-wide text-foreground">Finaliser la commande</h1>
            <p className="text-sm mt-4 text-muted-foreground uppercase tracking-widest">Informations de livraison et de facturation</p>
          </div>
          
          {error && (
            <div className="bg-red-50 text-red-500 p-4 mb-8 text-sm text-center border border-red-200">
              {error}
            </div>
          )}
          
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-16">
            {/* Formulaire d'adresses */}
            <div className="lg:col-span-7">
              <form id="checkout-form" onSubmit={handleSubmit} className="flex flex-col gap-10">
                {/* Facturation */}
                <div className="bg-secondary/30 p-8 md:p-10 shadow-sm border border-border">
                  <h2 className="text-xs uppercase tracking-[0.3em] font-medium text-foreground mb-8 pb-4 border-b border-border">
                    Adresse de facturation
                  </h2>
                  <div className="grid grid-cols-1 gap-8">
                    <div className="flex flex-col gap-2">
                      <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Adresse postale</label>
                      <input
                        type="text" required
                        className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full"
                        value={billingAddress} onChange={(e) => setBillingAddress(e.target.value)}
                      />
                    </div>
                    
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                      <div className="flex flex-col gap-2">
                        <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Code postal</label>
                        <input
                          type="text" required
                          className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full"
                          value={billingPostalCode} onChange={(e) => setBillingPostalCode(e.target.value)}
                        />
                      </div>
                      <div className="flex flex-col gap-2">
                        <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Ville</label>
                        <input
                          type="text" required
                          className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full"
                          value={billingCity} onChange={(e) => setBillingCity(e.target.value)}
                        />
                      </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                      <div className="flex flex-col gap-2">
                        <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Pays (ex: FR, CI)</label>
                        <input
                          type="text" required maxLength={2}
                          className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full uppercase"
                          value={billingCountry} onChange={(e) => setBillingCountry(e.target.value.toUpperCase())}
                        />
                      </div>
                      <div className="flex flex-col gap-2">
                        <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Téléphone</label>
                        <input
                          type="tel" required
                          className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full"
                          value={billingPhone} onChange={(e) => setBillingPhone(e.target.value)}
                        />
                      </div>
                    </div>
                  </div>
                </div>

                {/* Livraison */}
                <div className="bg-secondary/30 p-8 md:p-10 shadow-sm border border-border">
                  <div className="flex items-center gap-4 mb-8 pb-4 border-b border-border">
                    <h2 className="text-xs uppercase tracking-[0.2em] font-medium text-foreground">
                      Adresse de livraison
                    </h2>
                    <div className="ml-auto flex items-center gap-3">
                      <input 
                        type="checkbox" 
                        id="sameAsBilling" 
                        className="w-4 h-4 accent-foreground"
                        checked={sameAsBilling} 
                        onChange={(e) => setSameAsBilling(e.target.checked)} 
                      />
                      <label htmlFor="sameAsBilling" className="text-[10px] uppercase tracking-[0.1em] text-muted-foreground cursor-pointer">
                        Identique à la facturation
                      </label>
                    </div>
                  </div>

                  {!sameAsBilling && (
                    <FadeIn>
                      <div className="grid grid-cols-1 gap-8">
                        <div className="flex flex-col gap-2">
                          <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Adresse postale</label>
                          <input
                            type="text" required={!sameAsBilling}
                            className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full"
                            value={shippingAddress} onChange={(e) => setShippingAddress(e.target.value)}
                          />
                        </div>
                        
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-8">
                          <div className="flex flex-col gap-2">
                            <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Code postal</label>
                            <input
                              type="text" required={!sameAsBilling}
                              className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full"
                              value={shippingPostalCode} onChange={(e) => setShippingPostalCode(e.target.value)}
                            />
                          </div>
                          <div className="flex flex-col gap-2">
                            <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Ville</label>
                            <input
                              type="text" required={!sameAsBilling}
                              className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full"
                              value={shippingCity} onChange={(e) => setShippingCity(e.target.value)}
                            />
                          </div>
                        </div>

                        <div className="flex flex-col gap-2">
                          <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Pays (ex: FR, CI)</label>
                          <input
                            type="text" required={!sameAsBilling} maxLength={2}
                            className="border-b border-border bg-transparent py-2 text-sm focus:outline-none focus:border-foreground transition-colors w-full uppercase"
                            value={shippingCountry} onChange={(e) => setShippingCountry(e.target.value.toUpperCase())}
                          />
                        </div>
                      </div>
                    </FadeIn>
                  )}
                </div>

              </form>
            </div>

            {/* Récapitulatif */}
            <div className="lg:col-span-5">
              <div className="bg-primary text-primary-foreground p-8 md:p-10 sticky top-32">
                <h2 className="text-xs uppercase tracking-[0.2em] font-medium mb-8 pb-4 border-b border-white/20">
                  {t('cart.title', 'Votre Sélection')}
                </h2>
                
                <div className="flex flex-col gap-8 mb-8 max-h-[50vh] overflow-y-auto pr-2 custom-scrollbar">
                  {items.map((item) => (
                    <div key={item.id} className="flex gap-6 group">
                      <div className="w-20 h-24 bg-white/5 overflow-hidden flex-shrink-0">
                        {item.image && <img src={item.image} alt={item.name} className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" />}
                      </div>
                      <div className="flex flex-col flex-1 justify-center">
                        <h3 className="font-serif text-lg leading-tight mb-2">{item.name}</h3>
                        <div className="text-[10px] uppercase tracking-[0.1em] text-white/60 mb-2">
                          Qté: {item.quantity} {item.size && `| P: ${item.size}`} {item.color && `| C: ${item.color}`}
                        </div>
                        <div className="font-sans text-sm tracking-wide text-accent">{formatPrice(item.price)}</div>
                      </div>
                    </div>
                  ))}
                </div>

                <div className="border-t border-white/20 pt-8 space-y-4">
                  
                  {/* Champ Code Promo */}
                  <div className="flex flex-col gap-2 pb-4 border-b border-white/20">
                    <label className="text-[10px] uppercase tracking-[0.2em] text-white/60">Code Promo</label>
                    <div className="flex gap-2">
                      <input
                        type="text"
                        placeholder="Entrez votre code"
                        className="bg-white/5 border border-white/20 py-2 px-3 text-sm focus:outline-none focus:border-white w-full uppercase transition-colors"
                        value={promoCode}
                        onChange={(e) => setPromoCode(e.target.value.toUpperCase())}
                      />
                      <button
                        type="button"
                        onClick={handleApplyPromo}
                        disabled={isApplyingPromo || !promoCode}
                        className="bg-background text-foreground px-4 text-xs font-bold uppercase tracking-widest hover:bg-accent transition-colors disabled:opacity-50"
                      >
                        {isApplyingPromo ? "..." : "OK"}
                      </button>
                    </div>
                    {promoError && <p className="text-red-400 text-xs mt-1">{promoError}</p>}
                    {promoSuccess && <p className="text-green-400 text-xs mt-1">{promoSuccess}</p>}
                  </div>

                  <div className="flex justify-between items-end">
                    <span className="text-xs uppercase tracking-[0.2em] text-white/60">{t('cart.total', 'Sous-total')}</span>
                    <span className="font-sans text-xl tracking-wide">{formatPrice(totalPrice())}</span>
                  </div>
                  {discountAmount > 0 && (
                    <div className="flex justify-between items-end text-accent">
                      <span className="text-xs uppercase tracking-[0.2em]">Réduction ({validPromoCode})</span>
                      <span className="font-sans text-xl tracking-wide">- {formatPrice(discountAmount)}</span>
                    </div>
                  )}
                  <div className="flex justify-between items-end mt-4 pt-4 border-t border-white/20">
                    <span className="text-xs uppercase tracking-[0.2em] font-medium">Total à payer</span>
                    <span className="font-sans text-3xl font-bold tracking-wide">{formatPrice(finalTotal)}</span>
                  </div>
                </div>

                <button
                  type="submit"
                  form="checkout-form"
                  disabled={loading}
                  className="mt-10 w-full bg-background text-foreground py-5 text-xs uppercase tracking-[0.25em] font-bold hover:bg-accent transition-colors disabled:opacity-50"
                >
                  {loading ? "Redirection..." : "Continuer vers le paiement"}
                </button>
                <div className="flex items-center justify-center gap-2 mt-6">
                  <svg className="w-4 h-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                  <p className="text-[10px] text-white/50 uppercase tracking-widest">
                    Paiement sécurisé via Stripe
                  </p>
                </div>
              </div>
            </div>

          </div>
        </FadeIn>
      </main>
    </div>
  );
}
