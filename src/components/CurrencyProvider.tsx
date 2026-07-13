import React, { createContext, useContext, useState, useEffect, ReactNode } from "react";

export type Currency = "FCFA" | "EUR";

interface CurrencyContextType {
  currency: Currency;
  toggleCurrency: () => void;
  formatPrice: (price: string | number) => string;
}

const CurrencyContext = createContext<CurrencyContextType | undefined>(undefined);

export function CurrencyProvider({ children }: { children: ReactNode }) {
  const [currency, setCurrency] = useState<Currency>("FCFA");

  // Load from local storage on mount
  useEffect(() => {
    const saved = localStorage.getItem("astrani_currency") as Currency;
    if (saved === "FCFA" || saved === "EUR") {
      setCurrency(saved);
    }
  }, []);

  const toggleCurrency = () => {
    setCurrency((prev) => {
      const next = prev === "FCFA" ? "EUR" : "FCFA";
      localStorage.setItem("astrani_currency", next);
      return next;
    });
  };

  const formatPrice = (priceStr: string | number) => {
    const numericPrice = typeof priceStr === "string" ? parseFloat(priceStr) : priceStr;
    if (isNaN(numericPrice)) return "";

    if (currency === "EUR") {
      const inEur = numericPrice / 655.957;
      return `€${inEur.toLocaleString("fr-FR", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    } else {
      return `${numericPrice.toLocaleString("fr-FR")} FCFA`;
    }
  };

  return (
    <CurrencyContext.Provider value={{ currency, toggleCurrency, formatPrice }}>
      {children}
    </CurrencyContext.Provider>
  );
}

export function useCurrency() {
  const context = useContext(CurrencyContext);
  if (context === undefined) {
    throw new Error("useCurrency must be used within a CurrencyProvider");
  }
  return context;
}
