import { createFileRoute, Link } from '@tanstack/react-router'
import { SiteNav } from '@/components/site-nav'
import { useEffect } from 'react'
import { useCartStore } from '@/store/cart'
import { useAuthStore } from '@/store/auth'
import { API_URL } from '@/lib/api'

export const Route = createFileRoute('/success')({
  component: SuccessPage,
})

function SuccessPage() {
  const clearCart = useCartStore(state => state.clearCart)
  const token = useAuthStore(state => state.token)
  const search: any = Route.useSearch()
  const sessionId = search.session_id

  useEffect(() => {
    document.title = "Astrani | Paiement Réussi";
    // Clear the cart on successful checkout
    clearCart()
    
    if (sessionId && token) {
      // Force status verification in case webhooks are delayed or unreachable (local dev)
      fetch(`${API_URL}/checkout/verify`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify({ session_id: sessionId })
      }).catch(console.error);
    }
  }, [clearCart, sessionId, token])

  return (
    <div className="min-h-screen bg-background text-foreground">
      <SiteNav />
      <div className="pt-40 px-6 md:px-10 mx-auto max-w-2xl text-center">
        <p className="text-xs uppercase tracking-[0.35em] text-accent mb-6">Merci</p>
        <h1 className="font-serif text-5xl mb-6">Votre commande est confirmée.</h1>
        <p className="mb-12 text-muted-foreground">
          Nous vous remercions pour votre confiance. Vous recevrez un e-mail de confirmation avec les détails de votre livraison d'ici quelques minutes.
        </p>
        <Link to="/" className="inline-block border border-border px-8 py-3 text-xs uppercase tracking-[0.2em] hover:bg-foreground hover:text-background transition-colors">
          Retour à l'accueil
        </Link>
      </div>
    </div>
  )
}
