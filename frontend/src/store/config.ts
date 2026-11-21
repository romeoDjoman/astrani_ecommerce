import { create } from 'zustand';
import { persist } from 'zustand/middleware';
import i18n from '../i18n';

export type Language = 'fr' | 'en';
export type Currency = 'FCFA' | 'EUR' | 'USD';

export interface CurrencyRate {
  id?: number;
  code: string;
  rate: number;
  is_active: boolean;
}

interface ConfigState {
  language: Language;
  currency: Currency;
  rates: CurrencyRate[];
  autoDetected: boolean;
  setLanguage: (lang: Language) => void;
  setCurrency: (cur: Currency) => void;
  setRates: (rates: CurrencyRate[]) => void;
  setAutoDetected: (val: boolean) => void;
  formatPrice: (priceStr: string | number) => string;
}

const getDefaultLanguage = (): Language => {
  if (typeof window !== 'undefined' && window.navigator && window.navigator.language) {
    return window.navigator.language.toLowerCase().startsWith('fr') ? 'fr' : 'en';
  }
  return 'fr';
};

export const useConfigStore = create<ConfigState>()(
  persist(
    (set, get) => ({
      language: getDefaultLanguage(),
      currency: 'FCFA',
      rates: [],
      autoDetected: false,
      setLanguage: (language) => {
        i18n.changeLanguage(language);
        set({ language });
      },
      setCurrency: (currency) => set({ currency, autoDetected: true }),
      setRates: (rates) => set({ rates }),
      setAutoDetected: (autoDetected) => set({ autoDetected }),
      formatPrice: (priceStr: string | number) => {
        const { currency, rates } = get();
        const numericPrice = typeof priceStr === "string" ? parseFloat(priceStr) : priceStr;
        if (isNaN(numericPrice)) return "";

        // Default to 1 if FCFA or rate not found (FCFA is the base currency)
        let rate = 1;
        
        if (currency !== "FCFA" && rates.length > 0) {
          const foundRate = rates.find(r => r.code === currency);
          if (foundRate) {
            rate = foundRate.rate;
          } else {
             // Fallbacks if API rates fail
             if (currency === 'EUR') rate = 1 / 655.957;
             if (currency === 'USD') rate = 1 / 600; 
          }
        } else if (currency !== "FCFA") {
          // Fallbacks if rates empty
          if (currency === 'EUR') rate = 1 / 655.957;
          if (currency === 'USD') rate = 1 / 600; 
        }

        const converted = numericPrice * rate;
        const rounded = Math.round(converted);

        if (currency === "EUR") {
          return `${rounded.toLocaleString("fr-FR")} €`;
        } else if (currency === "USD") {
          return `$${rounded.toLocaleString("en-US")}`;
        } else {
          return `${rounded.toLocaleString("fr-FR")} FCFA`;
        }
      },
    }),
    {
      name: 'config-storage',
    }
  )
);
