import { createFileRoute, Link } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { SiteNav } from '@/components/site-nav'
import { API_URL } from '../lib/api';


export const Route = createFileRoute('/forgot-password')({
  component: ForgotPassword,
})

function ForgotPassword() {
  const [email, setEmail] = useState('')
  const [loading, setLoading] = useState(false)
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')

  useEffect(() => {
    document.title = "Astrani | Mot de passe oublié";
  }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setMessage('')
    setError('')

    try {
      const res = await fetch(`${API_URL}/forgot-password`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({ email }),
      })
      const data = await res.json()

      if (!res.ok) {
        throw new Error(data.message || 'Une erreur est survenue.')
      }

      setMessage(data.message || 'Lien de réinitialisation envoyé ! Vérifiez votre boîte de réception.')
    } catch (err: any) {
      setError(err.message)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-cream flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-md bg-cream p-10 md:p-14 border border-espresso/10">
          <h1 className="text-3xl font-serif text-center mb-4 text-espresso">Mot de passe oublié</h1>
          <p className="text-center text-espresso/60 mb-10 text-xs tracking-widest leading-relaxed">
            Entrez votre adresse e-mail pour recevoir un lien de réinitialisation.
          </p>
          
          {error && <div className="bg-red-50/50 text-red-500 border border-red-200 p-4 mb-6 text-sm text-center">{error}</div>}
          {message && <div className="bg-green-50/50 text-green-600 border border-green-200 p-4 mb-6 text-sm text-center">{message}</div>}
          
          <form onSubmit={handleSubmit} className="flex flex-col gap-8">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Email</label>
              <input
                type="email"
                required
                className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
              />
            </div>
            <button
              type="submit"
              disabled={loading}
              className="mt-4 bg-espresso text-cream py-4 text-xs font-medium uppercase tracking-[0.3em] hover:bg-cognac transition-colors disabled:opacity-50 w-full rounded-none"
            >
              {loading ? 'Envoi en cours...' : 'Envoyer le lien'}
            </button>
          </form>
          <div className="mt-10 text-center text-xs tracking-widest text-espresso/60">
            <Link to="/login" className="text-espresso hover:text-cognac transition-colors underline underline-offset-4 font-medium">
              Retour à la connexion
            </Link>
          </div>
        </div>
      </main>
    </div>
  )
}
