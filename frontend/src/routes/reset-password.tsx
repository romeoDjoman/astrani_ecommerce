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
      <main className="flex-grow flex items-center justify-center pt-24 pb-12 px-4">
        <div className="w-full max-w-md bg-white p-8 rounded-xl shadow-sm border border-border/40">
          <h1 className="text-2xl font-serif text-center mb-6">Nouveau mot de passe</h1>
          
          {error && <div className="bg-red-50 text-red-500 p-3 rounded-md mb-4 text-sm">{error}</div>}
          {message && <div className="bg-green-50 text-green-600 p-3 rounded-md mb-4 text-sm">{message}</div>}
          
          <form onSubmit={handleSubmit} className="space-y-4">
            <div>
              <label className="block text-sm font-medium mb-1">Nouveau mot de passe</label>
              <input
                type="password"
                required
                minLength={8}
                className="w-full border border-border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>
            <div>
              <label className="block text-sm font-medium mb-1">Confirmer le mot de passe</label>
              <input
                type="password"
                required
                minLength={8}
                className="w-full border border-border rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary"
                value={passwordConfirmation}
                onChange={(e) => setPasswordConfirmation(e.target.value)}
              />
            </div>
            <button
              type="submit"
              disabled={loading}
              className="w-full bg-primary text-primary-foreground py-2 rounded-md hover:bg-primary/90 transition-colors disabled:opacity-50"
            >
              {loading ? 'Réinitialisation...' : 'Enregistrer le nouveau mot de passe'}
            </button>
          </form>
        </div>
      </main>
    </div>
  )
}
