import i18n from 'i18next';
import { initReactI18next } from 'react-i18next';
import { useConfigStore } from './store/config';

import translationFR from './locales/fr/translation.json';
import translationEN from './locales/en/translation.json';

// the translations
const resources = {
  fr: {
    translation: translationFR
  },
  en: {
    translation: translationEN
  }
};

i18n
  .use(initReactI18next)
  .init({
    resources,
    lng: useConfigStore.getState().language,
    fallbackLng: 'fr',
    interpolation: {
      escapeValue: false // react already safes from xss
    }
  });

// Subscribe to store changes to update i18n
useConfigStore.subscribe((state, prevState) => {
  if (state.language !== prevState.language) {
    i18n.changeLanguage(state.language);
  }
});

export default i18n;
