import { createFileRoute, Link } from '@tanstack/react-router'
import { SiteNav } from '@/components/site-nav'
import { useEffect, useState } from 'react'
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
  const [paymentStatus, setPaymentStatus] = useState<'pending' | 'paid' | 'error'>('pending')

  useEffect(() => {
    document.title = "Astrani | Paiement Réussi";
    if (sessionId && token) {
      fetch(`${API_URL}/checkout/status/${encodeURIComponent(sessionId)}`, {
        headers: {
          'Accept': 'application/json',
          'Authorization': `Bearer ${token}`
        },
      })
        .then(async (response) => {
          if (!response.ok) throw new Error('Unable to verify payment');
          return response.json();
        })
        .then((data) => {
          if (data.status === 'paid') {
            clearCart()
            setPaymentStatus('paid')
          }
        })
        .catch(() => setPaymentStatus('error'));
    }
  }, [clearCart, sessionId, token])

  return (
    <div className="min-h-screen bg-cream text-espresso">
      <SiteNav />
      <div className="pt-40 px-6 md:px-10 mx-auto max-w-2xl text-center">
        <p className="text-[10px] uppercase tracking-[0.35em] text-cognac mb-6 font-medium">Merci</p>
        <h1 className="font-serif text-5xl mb-6">{paymentStatus === 'paid' ? 'Votre commande est confirmée.' : 'Votre paiement est en cours de confirmation.'}</h1>
        <p className="mb-12 text-espresso/60 text-xs tracking-widest leading-relaxed">
          {paymentStatus === 'paid'
            ? "Nous vous remercions pour votre confiance. Vous recevrez un e-mail de confirmation avec les détails de votre livraison d'ici quelques minutes."
            : 'Nous finalisons la vérification de votre paiement. Votre commande sera confirmée uniquement après réception de la confirmation sécurisée du prestataire.'}
        </p>
        <Link to="/" className="inline-block bg-espresso text-cream px-8 py-4 text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-cognac transition-colors rounded-none">
          Retour à l'accueil
        </Link>
      </div>
    </div>
  )
}
