import { createFileRoute, Link } from '@tanstack/react-router'
import { useState } from 'react'
import { SiteNav } from '@/components/site-nav'

export const Route = createFileRoute('/forgot-password')({
  component: ForgotPassword,
})

function ForgotPassword() {
  const [email, setEmail] = useState('')
  const [loading, setLoading] = useState(false)
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setMessage('')
    setError('')

    try {
      const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'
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
    <div className="min-h-screen bg-background flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-md bg-secondary/30 p-10 md:p-14">
          <h1 className="text-3xl font-serif text-center mb-4">Mot de passe oublié</h1>
          <p className="text-center text-muted-foreground mb-10 text-xs tracking-widest leading-relaxed">
            Entrez votre adresse e-mail pour recevoir un lien de réinitialisation.
          </p>
          
          {error && <div className="bg-red-50 text-red-500 p-4 mb-6 text-sm text-center">{error}</div>}
          {message && <div className="bg-green-50 text-green-600 p-4 mb-6 text-sm text-center">{message}</div>}
          
          <form onSubmit={handleSubmit} className="flex flex-col gap-8">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Email</label>
              <input
                type="email"
                required
                className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
              />
            </div>
            <button
              type="submit"
              disabled={loading}
              className="mt-4 bg-primary text-primary-foreground py-4 text-xs uppercase tracking-[0.3em] hover:bg-[#4A3320] transition-colors disabled:opacity-50 w-full"
            >
              {loading ? 'Envoi en cours...' : 'Envoyer le lien'}
            </button>
          </form>
          <div className="mt-10 text-center text-xs tracking-widest text-muted-foreground">
            <Link to="/login" className="text-foreground hover:text-accent transition-colors underline underline-offset-4">
              Retour à la connexion
            </Link>
          </div>
        </div>
      </main>
    </div>
  )
}
