import { createFileRoute } from '@tanstack/react-router';
import { useEffect, useState } from 'react';
import { Phone, Mail, MapPin } from 'lucide-react';
import { useQuery } from '@tanstack/react-query';
import { API_URL, apiFetch } from '../lib/api';
import { useTranslation } from 'react-i18next';

const Linkedin = (props: React.SVGProps<SVGSVGElement>) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" {...props}>
    <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
    <rect width="4" height="12" x="2" y="9"/>
    <circle cx="4" cy="4" r="2"/>
  </svg>
);

const Facebook = (props: React.SVGProps<SVGSVGElement>) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" {...props}>
    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
  </svg>
);

const Instagram = (props: React.SVGProps<SVGSVGElement>) => (
  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" {...props}>
    <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
  </svg>
);

export const Route = createFileRoute('/contact')({
  component: ContactPage,
});

interface ContactSettings {
  header_data: {
    subtitle: string;
    title_start: string;
    title_italic: string;
  };
  form_data: {
    title: string;
    name_label: string;
    email_label: string;
    subject_label: string;
    message_label: string;
    button_text: string;
  };
  contact_details: {
    description: string;
    phone_title: string;
    phone_number: string;
    email_title: string;
    email_address: string;
    address_title: string;
    address_text: string;
  };
}

interface SiteSettings {
  contact?: { subjects?: string[]; privacy_notice?: string; privacy_url?: string };
}

function ContactPage() {
  const { t, i18n } = useTranslation();

  useEffect(() => {
    document.title = i18n.language === 'en' ? "Astrani | Contact Us" : "Astrani | Contact";
  }, [i18n.language]);

  const { data: settings } = useQuery<ContactSettings>({
    queryKey: ['contact-settings', i18n.language],
    queryFn: async () => {
      const res = await apiFetch(`/settings/contact`);
      if (!res.ok) throw new Error('Failed to fetch contact settings');
      return res.json();
    },
    staleTime: 5 * 60 * 1000,
  });
  const { data: siteSettings } = useQuery<SiteSettings>({
    queryKey: ['site-settings'],
    queryFn: async () => {
      const res = await apiFetch('/settings/site');
      if (!res.ok) throw new Error('Failed to fetch site settings');
      return res.json();
    },
    staleTime: 5 * 60 * 1000,
  });

  const [formData, setFormData] = useState({
    name: '',
    email: '',
    subject: '',
    message: ''
  });
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [status, setStatus] = useState<{ type: 'success' | 'error', message: string } | null>(null);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);
    setStatus(null);

    try {
      const response = await apiFetch(`/contact`, {
        method: 'POST',
        body: JSON.stringify(formData)
      });

      const data = await response.json();

      if (response.ok) {
        setStatus({ type: 'success', message: data.message || t('contact.success', "Votre message a bien été envoyé.") });
        setFormData({ name: '', email: '', subject: '', message: '' });
      } else {
        setStatus({ type: 'error', message: data.message || t('contact.error', "Une erreur est survenue.") });
      }
    } catch (error) {
      setStatus({ type: 'error', message: t('footer.network_error', "Erreur réseau. Veuillez vérifier votre connexion.") });
    } finally {
      setIsSubmitting(false);
    }
  };

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    setFormData(prev => ({
      ...prev,
      [e.target.id]: e.target.value
    }));
  };

  if (!settings) return <div className="min-h-screen bg-cream text-espresso pt-32 pb-24 px-6 md:px-10 flex items-center justify-center">Chargement...</div>;

  return (
    <div className="min-h-screen bg-cream text-espresso pt-32 pb-24 px-6 md:px-10">
      <div className="mx-auto max-w-[1200px]">
        {/* Header de la page */}
        <div className="text-center mb-16 md:mb-24">
          <p className="text-[10px] uppercase tracking-[0.35em] text-cognac mb-6 font-medium">{settings.header_data.subtitle}</p>
          <h1 className="font-serif text-5xl md:text-6xl lg:text-7xl leading-tight text-espresso">
            {settings.header_data.title_start}<br/><em className="text-cognac font-serif italic">{settings.header_data.title_italic}</em>
          </h1>
        </div>

        <div className="grid lg:grid-cols-2 gap-16 lg:gap-24 items-start">
          {/* Formulaire de Contact */}
          <div className="order-2 lg:order-1 bg-bone p-8 md:p-12">
            <h2 className="font-serif text-3xl mb-8">{settings.form_data.title}</h2>
            <form onSubmit={handleSubmit} className="flex flex-col gap-6">
              <div className="grid md:grid-cols-2 gap-6">
                <div className="flex flex-col gap-2">
                  <label htmlFor="name" className="text-[10px] uppercase tracking-[0.2em] text-espresso/50">{settings.form_data.name_label}</label>
                  <input 
                    type="text" 
                    id="name" 
                    required 
                    value={formData.name}
                    onChange={handleChange}
                    className="border-b border-espresso/20 bg-transparent py-3 focus:outline-none focus:border-espresso transition-colors rounded-none"
                  />
                </div>
                <div className="flex flex-col gap-2">
                  <label htmlFor="email" className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">{settings.form_data.email_label}</label>
                  <input 
                    type="email" 
                    id="email" 
                    required 
                    value={formData.email}
                    onChange={handleChange}
                    className="border-b border-espresso/20 bg-transparent py-4 text-espresso focus:outline-none focus:border-espresso transition-colors rounded-none"
                  />
                </div>
              </div>
              <div className="flex flex-col gap-2">
                <label htmlFor="subject" className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">{settings.form_data.subject_label}</label>
                <select
                  id="subject" 
                  required 
                  value={formData.subject}
                  onChange={handleChange}
                  className="border-b border-espresso/20 bg-transparent py-4 text-espresso focus:outline-none focus:border-espresso transition-colors rounded-none"
                >
                  <option value="">Sélectionnez un sujet</option>
                  {(siteSettings?.contact?.subjects || []).map((subject) => <option key={subject} value={subject}>{subject}</option>)}
                </select>
              </div>
              {siteSettings?.contact?.privacy_notice && (
                <p className="text-xs leading-relaxed text-espresso/60">
                  {siteSettings.contact.privacy_notice}{' '}
                  <a className="underline underline-offset-2 hover:text-cognac" href={siteSettings.contact.privacy_url || '/politique-confidentialite'}>En savoir plus</a>
                </p>
              )}
              <div className="flex flex-col gap-2">
                <label htmlFor="message" className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">{settings.form_data.message_label}</label>
                <textarea 
                  id="message" 
                  required 
                  rows={5}
                  value={formData.message}
                  onChange={handleChange}
                  className="border-b border-espresso/20 bg-transparent py-4 text-espresso focus:outline-none focus:border-espresso transition-colors resize-none rounded-none"
                />
              </div>
              
              {status && (
                <div className={`text-[10px] p-4 border rounded-none uppercase tracking-widest font-medium ${status.type === 'success' ? 'bg-green-50 text-green-800 border-green-200' : 'bg-red-50 text-red-800 border-red-200'}`}>
                  {status.message}
                </div>
              )}

              <button 
                type="submit" 
                disabled={isSubmitting}
                className="mt-6 bg-espresso text-cream py-5 text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-cognac transition-colors disabled:opacity-50 rounded-none w-full md:w-auto md:px-12"
              >
                {isSubmitting ? 'Envoi en cours...' : settings.form_data.button_text}
              </button>
            </form>
          </div>

          {/* Coordonnées */}
          <div className="order-1 lg:order-2 flex flex-col gap-12 lg:pt-8">
            <div>
              <p className="text-xs uppercase tracking-widest leading-relaxed mb-8 max-w-md text-espresso/80">
                {settings.contact_details.description}
              </p>
            </div>
            
            <div className="flex flex-col gap-8">
              <div className="flex items-start gap-6 group">
                <div className="w-12 h-12 flex items-center justify-center border border-espresso/20 group-hover:border-cognac transition-colors shrink-0 rounded-none bg-cream">
                  <Phone strokeWidth={1} size={18} className="text-espresso group-hover:text-cognac transition-colors" />
                </div>
                <div>
                  <h3 className="font-serif text-xl mb-2 text-espresso">{settings.contact_details.phone_title}</h3>
                  {(() => {
                    const rawPhone = settings.contact_details?.phone_number;
                    const phoneToDisplay = (rawPhone && !rawPhone.includes('00 00 00') && rawPhone.trim() !== '') ? rawPhone : '+33 6 27 04 99 85';
                    return (
                      <a href={`tel:${phoneToDisplay.replace(/\s+/g, '')}`} className="text-[10px] uppercase tracking-widest text-espresso/60 hover:text-cognac transition-colors">{phoneToDisplay}</a>
                    );
                  })()}
                </div>
              </div>

              <div className="flex items-start gap-6 group">
                <div className="w-12 h-12 flex items-center justify-center border border-espresso/20 group-hover:border-cognac transition-colors shrink-0 rounded-none bg-cream">
                  <Mail strokeWidth={1} size={18} className="text-espresso group-hover:text-cognac transition-colors" />
                </div>
                <div>
                  <h3 className="font-serif text-xl mb-2 text-espresso">{settings.contact_details.email_title}</h3>
                  <a href={`mailto:${settings.contact_details.email_address}`} className="text-[10px] uppercase tracking-widest text-espresso/60 hover:text-cognac transition-colors">{settings.contact_details.email_address}</a>
                </div>
              </div>

              <div className="flex items-start gap-6 group">
                <div className="w-12 h-12 flex items-center justify-center border border-espresso/20 group-hover:border-cognac transition-colors shrink-0 rounded-none bg-cream">
                  <MapPin strokeWidth={1} size={18} className="text-espresso group-hover:text-cognac transition-colors" />
                </div>
                <div>
                  <h3 className="font-serif text-xl mb-2 text-espresso">{settings.contact_details.address_title}</h3>
                  <p className="text-[10px] uppercase tracking-widest text-espresso/60 whitespace-pre-line leading-relaxed">{settings.contact_details.address_text}</p>
                </div>
              </div>

              <div className="flex items-start gap-4 mt-8">
                <a href="https://www.instagram.com/astranishoes?igsh=MTFlczdpZ2hoeTdzZA==" target="_blank" rel="noopener noreferrer" className="w-12 h-12 flex items-center justify-center border border-espresso/20 text-espresso hover:border-cognac hover:text-cognac transition-colors rounded-none bg-cream">
                  <Instagram strokeWidth={1} size={18} />
                </a>
                <a href="https://www.facebook.com/share/1GQ6yhrtCD/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" className="w-12 h-12 flex items-center justify-center border border-espresso/20 text-espresso hover:border-cognac hover:text-cognac transition-colors rounded-none bg-cream">
                  <Facebook strokeWidth={1} size={18} />
                </a>
                <a href="https://www.linkedin.com/company/astranigroup/" target="_blank" rel="noopener noreferrer" className="w-12 h-12 flex items-center justify-center border border-espresso/20 text-espresso hover:border-cognac hover:text-cognac transition-colors rounded-none bg-cream">
                  <Linkedin strokeWidth={1} size={18} />
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
