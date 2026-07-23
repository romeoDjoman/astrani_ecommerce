import { createFileRoute, useNavigate, Link } from '@tanstack/react-router'
import { useState } from 'react'
import { SiteNav } from '@/components/site-nav'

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

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setMessage('')
    setError('')

    try {
      const API_URL = import.meta.env.VITE_API_URL || 'http://localhost:8000/api'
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
      <div className="min-h-screen bg-background flex flex-col">
        <SiteNav />
        <main className="flex-grow flex items-center justify-center pt-24 pb-12 px-4">
          <div className="w-full max-w-md bg-white p-8 rounded-xl shadow-sm border border-border/40 text-center">
            <h1 className="text-2xl font-serif mb-4">Lien invalide</h1>
            <p className="text-gray-500 mb-6">Le lien de réinitialisation est invalide ou incomplet.</p>
            <Link to="/forgot-password" className="text-primary hover:underline">Demander un nouveau lien</Link>
          </div>
        </main>
      </div>
    )
  }

  return (
    <div className="min-h-screen bg-background flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-md bg-secondary/30 p-10 md:p-14">
          <h1 className="text-3xl font-serif text-center mb-10">Nouveau mot de passe</h1>
          
          {error && <div className="bg-red-50 text-red-500 p-4 mb-6 text-sm text-center">{error}</div>}
          {message && <div className="bg-green-50 text-green-600 p-4 mb-6 text-sm text-center">{message}</div>}
          
          <form onSubmit={handleSubmit} className="flex flex-col gap-8">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Nouveau mot de passe</label>
              <input
                type="password"
                required
                minLength={8}
                className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Confirmer le mot de passe</label>
              <input
                type="password"
                required
                minLength={8}
                className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full"
                value={passwordConfirmation}
                onChange={(e) => setPasswordConfirmation(e.target.value)}
              />
            </div>
            <button
              type="submit"
              disabled={loading}
              className="mt-4 bg-primary text-primary-foreground py-4 text-xs uppercase tracking-[0.3em] hover:bg-[#4A3320] transition-colors disabled:opacity-50 w-full"
            >
              {loading ? 'Réinitialisation...' : 'Enregistrer'}
            </button>
          </form>
        </div>
      </main>
    </div>
  )
}
