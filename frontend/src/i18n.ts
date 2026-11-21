import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';

import translationFR from './locales/fr/translation.json';
import translationEN from './locales/en/translation.json';

const resources = {
  fr: {
    translation: translationFR
  },
  en: {
    translation: translationEN
  }
};

const getInitialLanguage = (): string => {
  try {
    const stored = localStorage.getItem('config-storage');
    if (stored) {
      const parsed = JSON.parse(stored);
      if (parsed?.state?.language) return parsed.state.language;
    }
  } catch (e) {}
  if (typeof window !== 'undefined' && window.navigator && window.navigator.language) {
    return window.navigator.language.toLowerCase().startsWith('fr') ? 'fr' : 'en';
  }
  return 'fr';
};

i18n
  .use(initReactI18next)
  .init({
    resources,
    lng: getInitialLanguage(),
    fallbackLng: 'fr',
    interpolation: {
      escapeValue: false // react already safes from xss
    }
  });

export default i18n;
