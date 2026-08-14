import { createFileRoute, Link } from '@tanstack/react-router'
import { useEffect } from 'react'
import { SiteNav } from '@/components/site-nav'

export const Route = createFileRoute('/cancel')({
  component: CancelPage,
})

function CancelPage() {
  useEffect(() => {
    document.title = "Astrani | Paiement Annulé";
  }, []);

  return (
    <div className="min-h-screen bg-cream text-espresso">
      <SiteNav />
      <div className="pt-40 px-6 md:px-10 mx-auto max-w-2xl text-center">
        <p className="text-[10px] uppercase tracking-[0.35em] text-red-700 mb-6 font-medium">Annulé</p>
        <h1 className="font-serif text-5xl mb-6">Votre paiement a été annulé.</h1>
        <p className="mb-12 text-espresso/60 text-xs tracking-widest leading-relaxed">
          Aucun montant n'a été débité. Vous pouvez réessayer de passer commande à tout moment.
        </p>
        <Link to="/" className="inline-block border border-espresso text-espresso px-8 py-4 text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-espresso/5 transition-colors rounded-none">
          Retour à l'accueil
        </Link>
      </div>
    </div>
  )
}
