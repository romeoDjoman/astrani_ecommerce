import { createFileRoute, useNavigate } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { SiteNav } from "@/components/site-nav";
import { useAuthStore } from "@/store/auth";
import { useCartStore } from "@/store/cart";
import { useConfigStore } from "@/store/config";
import { useTranslation } from "react-i18next";
import { FadeIn } from "@/components/FadeIn";
import { useQuery } from "@tanstack/react-query";
import { apiFetch } from "@/lib/api";

export const Route = createFileRoute("/checkout")({
  component: Checkout,
});

// ────────────────────────────────────────────────────────────────────────────
// Small reusable field component
// ────────────────────────────────────────────────────────────────────────────
function Field({
  label,
  children,
}: {
  label: string;
  children: React.ReactNode;
}) {
  return (
    <div className="checkout-field">
      <label className="checkout-field-label">{label}</label>
      {children}
    </div>
  );
}

function CheckoutInput(
  props: React.InputHTMLAttributes<HTMLInputElement>
) {
  return <input {...props} className={`checkout-input ${props.className ?? ""}`} />;
}

function CheckoutSelect(
  props: React.SelectHTMLAttributes<HTMLSelectElement>
) {
  return (
    <select {...props} className="checkout-input checkout-select">
      {props.children}
    </select>
  );
}

// ────────────────────────────────────────────────────────────────────────────
// Main component
// ────────────────────────────────────────────────────────────────────────────
function Checkout() {
  const { user, token } = useAuthStore();
  const { items, totalPrice } = useCartStore();
  const { currency, formatPrice, language } = useConfigStore();
  const navigate = useNavigate();
  const { t } = useTranslation();
  const { data: siteSettings } = useQuery({
    queryKey: ['site-settings'],
    queryFn: async () => {
      const response = await apiFetch('/settings/site');
      if (!response.ok) throw new Error('Unable to load site settings');
      return response.json();
    },
    staleTime: 5 * 60 * 1000,
  });

  useEffect(() => {
    if (!user || !token) {
      navigate({ to: "/login", search: { redirect: "checkout" } });
    }
    if (items.length === 0) {
      navigate({ to: "/cart" });
    }
    document.title = language === 'en' ? "Astrani | Checkout" : "Astrani | Finaliser la commande";
  }, [user, token, items, navigate, language]);

  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");
  const [step, setStep] = useState(1);
  const [paymentProvider, setPaymentProvider] = useState<'jeko' | 'cinetpay'>('cinetpay');
  const [jekoPaymentMethod, setJekoPaymentMethod] = useState('wave');

  // Billing
  const [billingAddress, setBillingAddress] = useState(user?.address || "");
  const [billingCity, setBillingCity] = useState(user?.city || "");
  const [billingPostalCode, setBillingPostalCode] = useState(user?.postal_code || "");
  const [billingCountry, setBillingCountry] = useState(user?.country || "FR");
  const [billingPhone, setBillingPhone] = useState(user?.phone || "");

  // Shipping
  const [sameAsBilling, setSameAsBilling] = useState(true);
  const [shippingAddress, setShippingAddress] = useState(user?.address || "");
  const [shippingCity, setShippingCity] = useState(user?.city || "");
  const [shippingPostalCode, setShippingPostalCode] = useState(user?.postal_code || "");
  const [shippingCountry, setShippingCountry] = useState(user?.country || "FR");

  // Promo
  const [promoCode, setPromoCode] = useState("");
  const [promoError, setPromoError] = useState("");
  const [promoSuccess, setPromoSuccess] = useState("");
  const [validPromoCode, setValidPromoCode] = useState("");
  const [discountAmount, setDiscountAmount] = useState(0);
  const [isApplyingPromo, setIsApplyingPromo] = useState(false);

  const finalTotal = Math.max(0, totalPrice() - discountAmount);

  const handleApplyPromo = async () => {
    if (!promoCode.trim()) return;
    setIsApplyingPromo(true);
    setPromoError("");
    setPromoSuccess("");
    try {
      const { apiFetch } = await import("@/lib/api");
      const response = await apiFetch("/promo-codes/validate", {
        method: "POST",
        body: JSON.stringify({ code: promoCode, subtotal: totalPrice() }),
      });
      const data = await response.json();
      if (!response.ok) {
        setPromoError(data.error || "Code invalide.");
        setDiscountAmount(0);
        setValidPromoCode("");
      } else {
        setPromoSuccess(
          `Code appliqué ✓  Réduction : ${
            data.type === "percentage" ? data.value + "%" : formatPrice(data.value)
          }`
        );
        setDiscountAmount(data.discount_amount);
        setValidPromoCode(data.code);
      }
    } catch {
      setPromoError("Impossible de vérifier le code.");
    } finally {
      setIsApplyingPromo(false);
    }
  };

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
        payment_provider: paymentProvider,
        jeko_payment_method: paymentProvider === 'jeko' ? jekoPaymentMethod : undefined,
        shipping_address: {
          line1: billingAddress,
          city: billingCity,
          postal_code: billingPostalCode,
          country: billingCountry,
          phone: billingPhone,
        },
        billing_address: sameAsBilling
          ? { line1: billingAddress, city: billingCity, postal_code: billingPostalCode, country: billingCountry, phone: billingPhone }
          : { line1: shippingAddress, city: shippingCity, postal_code: shippingPostalCode, country: shippingCountry, phone: billingPhone },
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
    } catch {
      setError("Impossible de contacter le serveur de paiement.");
      setLoading(false);
    }
  };

  const goToNextStep = () => {
    const form = document.getElementById('checkout-form') as HTMLFormElement | null;
    if (form && !form.reportValidity()) return;
    setStep((current) => Math.min(4, current + 1));
  };

  if (!user || items.length === 0) return null;

  /* ──────────────── Common country list ──────────────── */
  const countries = [
    { code: "FR", label: "France" },
    { code: "BE", label: "Belgique" },
    { code: "CH", label: "Suisse" },
    { code: "CI", label: "Côte d'Ivoire" },
    { code: "SN", label: "Sénégal" },
    { code: "CM", label: "Cameroun" },
    { code: "GN", label: "Guinée" },
    { code: "ML", label: "Mali" },
    { code: "BF", label: "Burkina Faso" },
    { code: "TG", label: "Togo" },
    { code: "BJ", label: "Bénin" },
    { code: "NE", label: "Niger" },
    { code: "MA", label: "Maroc" },
    { code: "DZ", label: "Algérie" },
    { code: "TN", label: "Tunisie" },
    { code: "US", label: "États-Unis" },
    { code: "GB", label: "Royaume-Uni" },
    { code: "CA", label: "Canada" },
  ];

  return (
    <div className="min-h-screen bg-cream text-espresso flex flex-col font-sans">
      <div className="pt-8 md:pt-12 pb-0 w-full">
        <FadeIn direction="up">

          {/* ── Page header ────────────────────────────────────────── */}
          <div className="px-6 md:px-10 max-w-7xl mx-auto mb-10">
            <p className="text-[10px] uppercase tracking-[0.35em] text-muted-foreground mb-3">Commande sécurisée</p>
            <h1 className="font-serif text-3xl md:text-5xl tracking-wide">
              {t("checkout.title", "Finaliser la commande")}
            </h1>
          </div>

          <div className="max-w-7xl mx-auto px-6 md:px-10 mb-8 grid grid-cols-4 gap-2">
            {['Informations', 'Livraison', 'Facturation', 'Paiement'].map((label, index) => {
              const number = index + 1;
              return <button key={label} type="button" onClick={() => number < step && setStep(number)} className={`border-t pt-3 text-left text-[9px] uppercase tracking-[0.18em] transition-colors ${number === step ? 'border-cognac text-espresso' : number < step ? 'border-espresso/50 text-espresso/70' : 'border-espresso/10 text-espresso/35'}`}>
                <span className="mr-2">0{number}</span>{label}
              </button>;
            })}
          </div>

          {/* ── Two-column layout ───────────────────────────────────── */}
          <div className="flex flex-col lg:flex-row min-h-[calc(100vh-14rem)]">

            {/* ── LEFT — Form ─────────────────────────────────────── */}
            <div className="flex-1 px-6 md:px-10 py-12 lg:py-16 max-w-3xl">

              {error && (
                <div className="checkout-error mb-8">{error}</div>
              )}

              <form id="checkout-form" onSubmit={handleSubmit} className="space-y-12">

                {step === 1 && <section>
                  <div className="checkout-section-header"><span className="checkout-section-number">01</span><h2 className="checkout-section-title">Vos informations</h2></div>
                  <div className="checkout-fields">
                    <Field label="Prénom et nom"><CheckoutInput type="text" value={`${user.firstname ?? ''} ${user.lastname ?? ''}`.trim()} disabled className="opacity-60 cursor-not-allowed" /></Field>
                    <Field label="E-mail"><CheckoutInput type="email" value={user.email ?? ''} disabled className="opacity-60 cursor-not-allowed" /></Field>
                    <p className="text-xs leading-relaxed text-espresso/60">Vos informations de compte sont utilisées pour le suivi de votre commande.</p>
                  </div>
                </section>}

                {/* Delivery section */}
                {step === 2 && <section>
                  <div className="checkout-section-header">
                    <span className="checkout-section-number">02</span>
                    <h2 className="checkout-section-title">{language === 'en' ? 'Delivery address' : 'Adresse de livraison'}</h2>
                  </div>

                  <div className="checkout-fields">
                    <Field label={language === 'en' ? 'Full Name' : 'Prénom et Nom'}>
                      <CheckoutInput
                        type="text"
                        defaultValue={`${user.firstname ?? ""} ${user.lastname ?? ""}`.trim()}
                        disabled
                        className="opacity-50 cursor-not-allowed"
                      />
                    </Field>

                    <Field label={t("checkout.address", "Adresse postale")}>
                      <CheckoutInput
                        type="text"
                        required
                        placeholder={language === 'en' ? "123 Fifth Avenue" : "13 Avenue des Champs-Élysées"}
                        value={billingAddress}
                        onChange={(e) => setBillingAddress(e.target.value)}
                      />
                    </Field>

                    <div className="checkout-row">
                      <Field label={t("checkout.postal_code", "Code postal")}>
                        <CheckoutInput
                          type="text"
                          required
                          placeholder="75008"
                          value={billingPostalCode}
                          onChange={(e) => setBillingPostalCode(e.target.value)}
                        />
                      </Field>
                      <Field label={t("checkout.city", "Ville")}>
                        <CheckoutInput
                          type="text"
                          required
                          placeholder={language === 'en' ? "New York" : "Paris"}
                          value={billingCity}
                          onChange={(e) => setBillingCity(e.target.value)}
                        />
                      </Field>
                    </div>

                    <div className="checkout-row">
                      <Field label={t("checkout.country", "Pays")}>
                        <CheckoutSelect
                          value={billingCountry}
                          onChange={(e) => setBillingCountry(e.target.value)}
                          required
                        >
                          {countries.map((c) => (
                            <option key={c.code} value={c.code}>{c.label}</option>
                          ))}
                        </CheckoutSelect>
                      </Field>
                      <Field label={t("checkout.phone", "Téléphone")}>
                        <CheckoutInput
                          type="tel"
                          required
                          placeholder="+33 6 12 34 56 78"
                          value={billingPhone}
                          onChange={(e) => setBillingPhone(e.target.value)}
                        />
                      </Field>
                    </div>
                  </div>
                </section>}

                {/* Billing section */}
                {step === 3 && <section>
                  <div className="checkout-section-header">
                    <span className="checkout-section-number">03</span>
                    <h2 className="checkout-section-title">{language === 'en' ? 'Billing address' : 'Adresse de facturation'}</h2>
                    <label className="checkout-same-toggle">
                      <span
                        className={`checkout-toggle-track ${sameAsBilling ? "checkout-toggle-active" : ""}`}
                        onClick={() => setSameAsBilling(!sameAsBilling)}
                      >
                        <span className="checkout-toggle-thumb" />
                      </span>
                      <span className="checkout-same-label">
                        {language === 'en' ? 'Same as delivery address' : 'Utiliser mon adresse de livraison'}
                      </span>
                    </label>
                  </div>

                  {!sameAsBilling && (
                    <FadeIn>
                      <div className="checkout-fields">
                        <Field label={t("checkout.address", "Adresse postale")}>
                          <CheckoutInput
                            type="text"
                            required
                            placeholder={language === 'en' ? "Shipping address" : "Adresse de livraison"}
                            value={shippingAddress}
                            onChange={(e) => setShippingAddress(e.target.value)}
                          />
                        </Field>
                        <div className="checkout-row">
                          <Field label={t("checkout.postal_code", "Code postal")}>
                            <CheckoutInput
                              type="text"
                              required
                              value={shippingPostalCode}
                              onChange={(e) => setShippingPostalCode(e.target.value)}
                            />
                          </Field>
                          <Field label={t("checkout.city", "Ville")}>
                            <CheckoutInput
                              type="text"
                              required
                              value={shippingCity}
                              onChange={(e) => setShippingCity(e.target.value)}
                            />
                          </Field>
                        </div>
                        <Field label={t("checkout.country", "Pays")}>
                          <CheckoutSelect
                            value={shippingCountry}
                            onChange={(e) => setShippingCountry(e.target.value)}
                            required
                          >
                            {countries.map((c) => (
                              <option key={c.code} value={c.code}>{c.label}</option>
                            ))}
                          </CheckoutSelect>
                        </Field>
                      </div>
                    </FadeIn>
                  )}
                </section>}

                {step === 4 && <section>
                  <div className="checkout-section-header"><span className="checkout-section-number">04</span><h2 className="checkout-section-title">Paiement</h2></div>
                  <div className="space-y-4">
                    <button type="button" disabled={currency !== 'FCFA'} onClick={() => setPaymentProvider('jeko')} className={`w-full border p-5 text-left transition-colors ${paymentProvider === 'jeko' ? 'border-cognac bg-cognac/5' : 'border-espresso/15'} disabled:cursor-not-allowed disabled:opacity-40`}>
                      <span className="block font-serif text-lg">Mobile Money avec Jèko</span>
                      <span className="mt-1 block text-xs text-espresso/60">Wave, Orange Money, MTN, Moov, Djamo ou Jèko · FCFA</span>
                    </button>
                    {paymentProvider === 'jeko' && <div className="grid grid-cols-2 sm:grid-cols-3 gap-2">
                      {['wave', 'orange', 'mtn', 'moov', 'djamo', 'jeko'].map((method) => <button key={method} type="button" onClick={() => setJekoPaymentMethod(method)} className={`border px-3 py-3 text-xs uppercase tracking-wider transition-colors ${jekoPaymentMethod === method ? 'border-espresso bg-espresso text-cream' : 'border-espresso/20 hover:border-espresso'}`}>{method}</button>)}
                    </div>}
                    <button type="button" onClick={() => setPaymentProvider('cinetpay')} className={`w-full border p-5 text-left transition-colors ${paymentProvider === 'cinetpay' ? 'border-cognac bg-cognac/5' : 'border-espresso/15'}`}>
                      <span className="block font-serif text-lg">CinetPay</span>
                      <span className="mt-1 block text-xs text-espresso/60">Paiement par Mobile Money ou carte via CinetPay.</span>
                    </button>
                    <p className="text-sm leading-relaxed text-espresso/70">Après confirmation, vous serez redirigé vers le prestataire sélectionné pour finaliser votre commande.</p>
                  </div>
                </section>}

                {/* Info / Reassurance strip */}
                <div className="checkout-reassurance">
                  <div className="checkout-reassurance-item">
                    <svg className="w-4 h-4 text-cognac" fill="none" stroke="currentColor" strokeWidth={1.5} viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" /></svg>
                    <span>{language === 'en' ? 'Delivery costs shown before payment' : 'Frais de livraison indiqués avant paiement'}</span>
                  </div>
                  <div className="checkout-reassurance-item">
                    <svg className="w-4 h-4 text-cognac" fill="none" stroke="currentColor" strokeWidth={1.5} viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                    <span>{language === 'en' ? '30-day returns' : 'Retours sous 30 jours'}</span>
                  </div>
                  <div className="checkout-reassurance-item">
                    <svg className="w-4 h-4 text-cognac" fill="none" stroke="currentColor" strokeWidth={1.5} viewBox="0 0 24 24"><path strokeLinecap="round" strokeLinejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>
                    <span>{language === 'en' ? '100% secure payment' : 'Paiement 100% sécurisé'}</span>
                  </div>
                </div>
                {siteSettings?.checkout?.privacy_notice && (
                  <p className="text-xs leading-relaxed text-espresso/60 -mt-6">
                    {siteSettings.checkout.privacy_notice}{' '}
                    <a href={siteSettings.checkout.privacy_url || '/politique-confidentialite'} className="underline underline-offset-2 hover:text-cognac">
                      {language === 'en' ? 'Privacy policy' : 'Politique de confidentialité'}
                    </a>
                  </p>
                )}

              </form>
            </div>

            {/* ── RIGHT — Summary panel ──────────────────────────── */}
            <div className="lg:w-[440px] xl:w-[480px] bg-espresso text-cream flex flex-col">
              <div className="sticky top-20 p-8 md:p-10 flex flex-col h-full">

                {/* Header */}
                <h2 className="text-[10px] uppercase tracking-[0.3em] opacity-60 mb-8 pb-6 border-b border-cream/10">
                  {t("cart.title", "Votre Sélection")}
                </h2>

                {/* Items list */}
                <div className="flex flex-col gap-6 mb-8 overflow-y-auto max-h-[35vh] pr-1 custom-scrollbar">
                  {items.map((item) => (
                    <div key={item.id} className="flex gap-4 group">
                      <div className="w-16 h-20 bg-cream/5 overflow-hidden flex-shrink-0 relative">
                        {item.image && (
                          <img
                            src={item.image}
                            alt={item.name}
                            className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                          />
                        )}
                        <span className="absolute top-1 right-1 bg-cream/20 backdrop-blur-sm text-[9px] font-bold w-5 h-5 flex items-center justify-center rounded-none text-espresso">
                          {item.quantity}
                        </span>
                      </div>
                      <div className="flex flex-col flex-1 justify-center gap-1">
                        <h3 className="font-serif text-base leading-tight">{item.name}</h3>
                        <div className="text-[9px] uppercase tracking-[0.15em] opacity-50">
                          {item.size && `P. ${item.size}`}
                          {item.size && item.color && " · "}
                          {item.color && item.color}
                        </div>
                        <div className="text-sm tracking-wide text-cognac mt-1 font-medium">
                          {formatPrice(item.price * item.quantity)}
                        </div>
                      </div>
                    </div>
                  ))}
                </div>

                {/* Promo code */}
                <div className="border-t border-cream/10 pt-6 mb-6">
                  <label className="text-[9px] uppercase tracking-[0.3em] opacity-50 mb-3 block">
                    {language === 'en' ? 'Promo code' : 'Code promotionnel'}
                  </label>
                  <div className="flex gap-0">
                    <input
                      type="text"
                      placeholder="ASTRANI10"
                      className="flex-1 bg-cream/5 border border-cream/15 border-r-0 py-4 px-4 text-xs uppercase tracking-widest focus:outline-none focus:border-cognac transition-colors placeholder:text-cream/25 rounded-none"
                      value={promoCode}
                      onChange={(e) => setPromoCode(e.target.value.toUpperCase())}
                      onKeyDown={(e) => e.key === "Enter" && (e.preventDefault(), handleApplyPromo())}
                    />
                    <button
                      type="button"
                      onClick={handleApplyPromo}
                      disabled={isApplyingPromo || !promoCode}
                      className="bg-cream/10 hover:bg-cream/20 border border-cream/15 px-6 text-[9px] uppercase tracking-[0.2em] font-medium transition-colors disabled:opacity-30 hover:border-cognac rounded-none"
                    >
                      {isApplyingPromo ? "…" : t('checkout.promo_apply', 'Appliquer')}
                    </button>
                  </div>
                  {promoError && <p className="text-red-400 text-[10px] mt-2">{promoError}</p>}
                  {promoSuccess && <p className="text-green-400 text-[10px] mt-2">{promoSuccess}</p>}
                </div>

                {/* Totals */}
                <div className="space-y-4 border-t border-cream/10 pt-6">
                  <div className="flex justify-between items-center">
                    <span className="text-[10px] uppercase tracking-[0.2em] opacity-50">{t('checkout.subtotal', 'Sous-total')}</span>
                    <span className="text-sm tracking-wide">{formatPrice(totalPrice())}</span>
                  </div>
                  {discountAmount > 0 && (
                    <div className="flex justify-between items-center text-cognac">
                      <span className="text-[10px] uppercase tracking-[0.2em]">
                        {t('checkout.discount', 'Réduction')} ({validPromoCode})
                      </span>
                      <span className="text-sm tracking-wide">− {formatPrice(discountAmount)}</span>
                    </div>
                  )}
                  <div className="flex justify-between items-end pt-4 border-t border-cream/10 mt-4">
                    <span className="text-[10px] uppercase tracking-[0.2em] font-medium">{t('checkout.total', 'Total à payer')}</span>
                    <span className="font-serif text-3xl tracking-wide">{formatPrice(finalTotal)}</span>
                  </div>
                </div>

                {/* CTA */}
                <button
                  type={step === 4 ? "submit" : "button"}
                  form="checkout-form"
                  onClick={step === 4 ? undefined : goToNextStep}
                  disabled={loading}
                  className="mt-8 w-full bg-cream text-espresso py-5 text-[10px] uppercase tracking-[0.3em] font-bold hover:bg-cognac hover:text-cream transition-all duration-300 disabled:opacity-40 disabled:cursor-not-allowed relative overflow-hidden group rounded-none"
                >
                  <span className="relative z-10">
                    {loading ? (
                      <span className="flex items-center justify-center gap-3">
                        <svg className="animate-spin h-4 w-4" fill="none" viewBox="0 0 24 24">
                          <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"/>
                          <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        {language === 'en' ? 'Redirecting…' : 'Redirection en cours…'}
                      </span>
                    ) : step === 4 ? (
                      language === 'en' ? "Proceed to payment →" : "Continuer vers le paiement →"
                    ) : (
                      language === 'en' ? "Continue →" : "Continuer →"
                    )}
                  </span>
                </button>

                {/* Security badge */}
                <div className="flex items-center justify-center gap-2 mt-5 opacity-35">
                  <svg className="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                  </svg>
                  <p className="text-[9px] uppercase tracking-[0.2em]">{language === 'en' ? 'Secure payment via Stripe' : 'Paiement sécurisé via Stripe'}</p>
                </div>

              </div>
            </div>

          </div>
        </FadeIn>
      </div>
    </div>
  );
}
