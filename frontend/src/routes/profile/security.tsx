import { createFileRoute } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2 } from 'lucide-react'
import { API_URL } from '../../lib/api';


export const Route = createFileRoute('/profile/security')({
  component: ProfileSecurity,
})

function ProfileSecurity() {
  const [loading, setLoading] = useState(false)
  const [success, setSuccess] = useState('')
  const [error, setError] = useState('')

  useEffect(() => {
    document.title = "Astrani | Sécurité";
  }, []);

  const [formData, setFormData] = useState({
    current_password: '',
    password: '',
    password_confirmation: '',
  })

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({ ...formData, [e.target.name]: e.target.value })
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setError('')
    setSuccess('')

    try {
      const token = useAuthStore.getState().token

      const res = await fetch(`${API_URL}/user/password`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify(formData)
      })

      const data = await res.json()

      if (!res.ok) {
        throw new Error(data.message || 'Erreur lors de la modification du mot de passe')
      }

      setSuccess(data.message)
      setFormData({
        current_password: '',
        password: '',
        password_confirmation: '',
      })
    } catch (err: any) {
      setError(err.message)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div>
      <h2 className="text-2xl font-serif mb-6 text-espresso">Sécurité</h2>
      
      {success && (
        <div className="bg-green-50/50 text-green-700 border border-green-200 p-4 rounded-none mb-6 text-sm">
          {success}
        </div>
      )}
      
      {error && (
        <div className="bg-red-50/50 text-red-700 border border-red-200 p-4 rounded-none mb-6 text-sm">
          {error}
        </div>
      )}

      <form onSubmit={handleSubmit} className="space-y-6 max-w-lg">
        <div className="flex flex-col gap-2">
          <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Mot de passe actuel</label>
          <input
            type="password"
            name="current_password"
            value={formData.current_password}
            onChange={handleChange}
            required
            className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
          />
        </div>

        <div className="flex flex-col gap-2">
          <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Nouveau mot de passe</label>
          <input
            type="password"
            name="password"
            value={formData.password}
            onChange={handleChange}
            required
            className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
          />
        </div>

        <div className="flex flex-col gap-2">
          <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Confirmer le nouveau mot de passe</label>
          <input
            type="password"
            name="password_confirmation"
            value={formData.password_confirmation}
            onChange={handleChange}
            required
            className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
          />
        </div>

        <button
          type="submit"
          disabled={loading}
          className="bg-espresso text-cream px-6 py-4 rounded-none hover:bg-cognac transition-colors disabled:opacity-50 flex items-center justify-center gap-2 text-xs font-medium uppercase tracking-[0.3em] w-full mt-8"
        >
          {loading && <Loader2 className="w-4 h-4 animate-spin" />}
          Modifier le mot de passe
        </button>
      </form>
    </div>
  )
}
