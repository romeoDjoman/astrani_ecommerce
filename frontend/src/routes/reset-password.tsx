import { createFileRoute, useNavigate, Link } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { SiteNav } from '@/components/site-nav'
import { API_URL } from '../lib/api';


export const Route = createFileRoute('/reset-password')({
  component: ResetPassword,
})

function ResetPassword() {
  const navigate = useNavigate()
  const search = Route.useSearch<{ token?: string; email?: string }>()
  
  const [password, setPassword] = useState('')
  const [passwordConfirmation, setPasswordConfirmation] = useState('')
  const [loading, setLoading] = useState(false)
  const [message, setMessage] = useState('')
  const [error, setError] = useState('')

  useEffect(() => {
    document.title = "Astrani | Réinitialiser le mot de passe";
  }, []);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setMessage('')
    setError('')

    try {
      const res = await fetch(`${API_URL}/reset-password`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify({
          token: search.token,
          email: search.email,
          password,
          password_confirmation: passwordConfirmation
        }),
      })
      const data = await res.json()

      if (!res.ok) {
        throw new Error(data.message || 'Erreur lors de la réinitialisation.')
      }

      setMessage(data.message || 'Mot de passe réinitialisé avec succès !')
      setTimeout(() => {
        navigate({ to: '/login' })
      }, 3000)
    } catch (err: any) {
      setError(err.message)
    } finally {
      setLoading(false)
    }
  }

  if (!search.token || !search.email) {
    return (
      <div className="min-h-screen bg-cream flex flex-col">
        <SiteNav />
        <main className="flex-grow flex items-center justify-center pt-24 pb-12 px-4">
          <div className="w-full max-w-md bg-cream p-10 border border-espresso/10 text-center rounded-none">
            <h1 className="text-2xl font-serif mb-4 text-espresso">Lien invalide</h1>
            <p className="text-espresso/60 mb-6 text-xs tracking-widest leading-relaxed">Le lien de réinitialisation est invalide ou incomplet.</p>
            <Link to="/forgot-password" className="text-espresso hover:text-cognac underline font-medium">Demander un nouveau lien</Link>
          </div>
        </main>
      </div>
    )
  }

  return (
    <div className="min-h-screen bg-cream flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-md bg-cream p-10 md:p-14 border border-espresso/10">
          <h1 className="text-3xl font-serif text-center mb-10 text-espresso">Nouveau mot de passe</h1>
          
          {error && <div className="bg-red-50/50 text-red-500 border border-red-200 p-4 mb-6 text-sm text-center">{error}</div>}
          {message && <div className="bg-green-50/50 text-green-600 border border-green-200 p-4 mb-6 text-sm text-center">{message}</div>}
          
          <form onSubmit={handleSubmit} className="flex flex-col gap-8">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Nouveau mot de passe</label>
              <input
                type="password"
                required
                minLength={8}
                className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Confirmer le mot de passe</label>
              <input
                type="password"
                required
                minLength={8}
                className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
                value={passwordConfirmation}
                onChange={(e) => setPasswordConfirmation(e.target.value)}
              />
            </div>
            <button
              type="submit"
              disabled={loading}
              className="mt-4 bg-espresso text-cream py-4 text-xs font-medium uppercase tracking-[0.3em] hover:bg-cognac transition-colors disabled:opacity-50 w-full rounded-none"
            >
              {loading ? 'Réinitialisation...' : 'Enregistrer'}
            </button>
          </form>
        </div>
      </main>
    </div>
  )
}
