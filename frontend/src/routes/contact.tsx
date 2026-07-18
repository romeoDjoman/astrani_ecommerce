import { createFileRoute } from '@tanstack/react-router';
import { useEffect } from 'react';
import { Phone, Mail, MapPin } from 'lucide-react';

export const Route = createFileRoute('/contact')({
  component: ContactPage,
});

function ContactPage() {
  useEffect(() => {
    document.title = "Astrani | Contact";
  }, []);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    alert("Votre message a bien été envoyé à notre équipe. Nous vous répondrons dans les plus brefs délais.");
  };

  return (
    <div className="min-h-screen bg-background text-foreground pt-32 pb-24 px-6 md:px-10">
      <div className="mx-auto max-w-[1200px]">
        {/* Header de la page */}
        <div className="text-center mb-16 md:mb-24">
          <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">Service Client</p>
          <h1 className="font-serif text-5xl md:text-6xl lg:text-7xl leading-tight">
            Contactez-<br/><em className="text-accent">Nous</em>
          </h1>
        </div>

        <div className="grid lg:grid-cols-2 gap-16 lg:gap-24 items-start">
          {/* Formulaire de Contact */}
          <div className="order-2 lg:order-1 bg-secondary/30 p-8 md:p-12">
            <h2 className="font-serif text-3xl mb-8">Envoyez-nous un message</h2>
            <form onSubmit={handleSubmit} className="flex flex-col gap-6">
              <div className="grid md:grid-cols-2 gap-6">
                <div className="flex flex-col gap-2">
                  <label htmlFor="name" className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Votre Nom</label>
                  <input 
                    type="text" 
                    id="name" 
                    required 
                    className="border-b border-border bg-transparent py-3 focus:outline-none focus:border-foreground transition-colors"
                  />
                </div>
                <div className="flex flex-col gap-2">
                  <label htmlFor="email" className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Votre Email</label>
                  <input 
                    type="email" 
                    id="email" 
                    required 
                    className="border-b border-border bg-transparent py-3 focus:outline-none focus:border-foreground transition-colors"
                  />
                </div>
              </div>
              <div className="flex flex-col gap-2">
                <label htmlFor="subject" className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Sujet</label>
                <input 
                  type="text" 
                  id="subject" 
                  required 
                  className="border-b border-border bg-transparent py-3 focus:outline-none focus:border-foreground transition-colors"
                />
              </div>
              <div className="flex flex-col gap-2">
                <label htmlFor="message" className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Votre Message</label>
                <textarea 
                  id="message" 
                  required 
                  rows={5}
                  className="border-b border-border bg-transparent py-3 focus:outline-none focus:border-foreground transition-colors resize-none"
                />
              </div>
              <button 
                type="submit" 
                className="mt-4 bg-primary text-primary-foreground py-4 text-xs uppercase tracking-[0.3em] hover:bg-[#4A3320] transition-colors"
              >
                Envoyer le message
              </button>
            </form>
          </div>

          {/* Coordonnées */}
          <div className="order-1 lg:order-2 flex flex-col gap-12 lg:pt-8">
            <div>
              <p className="text-base text-foreground/80 leading-relaxed mb-8 max-w-md">
                La Maison ASTRANI est à votre entière disposition pour répondre à vos questions, vous accompagner dans le choix de vos créations, ou pour toute demande d'assistance.
              </p>
            </div>
            
            <div className="flex flex-col gap-8">
              <div className="flex items-start gap-6 group">
                <div className="w-12 h-12 flex items-center justify-center border border-border group-hover:border-accent transition-colors shrink-0">
                  <Phone strokeWidth={1} size={20} className="text-foreground group-hover:text-accent transition-colors" />
                </div>
                <div>
                  <h3 className="font-serif text-xl mb-2">Téléphone / WhatsApp</h3>
                  <p className="text-sm text-muted-foreground">+225 01 03 06 86 05</p>
                </div>
              </div>

              <div className="flex items-start gap-6 group">
                <div className="w-12 h-12 flex items-center justify-center border border-border group-hover:border-accent transition-colors shrink-0">
                  <Mail strokeWidth={1} size={20} className="text-foreground group-hover:text-accent transition-colors" />
                </div>
                <div>
                  <h3 className="font-serif text-xl mb-2">Email</h3>
                  <a href="mailto:contact@group-astrani.com" className="text-sm text-muted-foreground hover:text-accent transition-colors">contact@group-astrani.com</a>
                </div>
              </div>

              <div className="flex items-start gap-6 group">
                <div className="w-12 h-12 flex items-center justify-center border border-border group-hover:border-accent transition-colors shrink-0">
                  <MapPin strokeWidth={1} size={20} className="text-foreground group-hover:text-accent transition-colors" />
                </div>
                <div>
                  <h3 className="font-serif text-xl mb-2">Atelier & Siège</h3>
                  <p className="text-sm text-muted-foreground">Yopougon Lokoa<br/>Abidjan, Côte d'Ivoire</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}
