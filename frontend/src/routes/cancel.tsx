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
    <div className="min-h-screen bg-background text-foreground">
      <SiteNav />
      <div className="pt-40 px-6 md:px-10 mx-auto max-w-2xl text-center">
        <p className="text-xs uppercase tracking-[0.35em] text-destructive mb-6">Annulé</p>
        <h1 className="font-serif text-5xl mb-6">Votre paiement a été annulé.</h1>
        <p className="mb-12 text-muted-foreground">
          Aucun montant n'a été débité. Vous pouvez réessayer de passer commande à tout moment.
        </p>
        <Link to="/" className="inline-block border border-border px-8 py-3 text-xs uppercase tracking-[0.2em] hover:bg-foreground hover:text-background transition-colors">
          Retour à l'accueil
        </Link>
      </div>
    </div>
  )
}
