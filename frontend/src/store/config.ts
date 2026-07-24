import { create } from 'zustand';
import { persist } from 'zustand/middleware';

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
      setLanguage: (language) => set({ language }),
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

        if (currency === "EUR") {
          return `€${converted.toLocaleString("fr-FR", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        } else if (currency === "USD") {
          return `$${converted.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
        } else {
          return `${converted.toLocaleString("fr-FR", { maximumFractionDigits: 0 })} FCFA`;
        }
      },
    }),
    {
      name: 'config-storage',
    }
  )
);
