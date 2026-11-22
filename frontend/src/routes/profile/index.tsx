import { createFileRoute } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2 } from 'lucide-react'
import 'react-phone-number-input/style.css'
import PhoneInput, { isPossiblePhoneNumber } from 'react-phone-number-input'
import { API_URL } from '../../lib/api';


export const Route = createFileRoute('/profile/')({
  component: ProfileInfo,
})

function ProfileInfo() {
  const { user, setUser } = useAuthStore()

  useEffect(() => {
    document.title = "Astrani | Mes Informations";
  }, []);
  const [loading, setLoading] = useState(false)
  const [success, setSuccess] = useState('')
  const [error, setError] = useState('')

  const [formData, setFormData] = useState({
    firstname: user?.firstname || '',
    lastname: user?.lastname || '',
    email: user?.email || '',
    phone: user?.phone || '',
  })

  const handleChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    setFormData({ ...formData, [e.target.name]: e.target.value })
  }

  const handlePhoneChange = (value: string | undefined) => {
    setFormData({ ...formData, phone: value || '' })
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setError('')
    setSuccess('')

    if (formData.phone && !isPossiblePhoneNumber(formData.phone)) {
      setError("Le numéro de téléphone n'est pas valide.")
      setLoading(false)
      return
    }

    try {
      const token = useAuthStore.getState().token

      const res = await fetch(`${API_URL}/user/profile`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify(formData)
      })

      const data = await res.json()

      if (!res.ok) {
        throw new Error(data.message || 'Erreur lors de la mise à jour')
      }

      setUser(data.user)
      setSuccess(data.message)
    } catch (err: any) {
      setError(err.message)
    } finally {
      setLoading(false)
    }
  }

  return (
    <div>
      <h2 className="text-2xl font-serif mb-6 text-espresso">Informations Personnelles</h2>
      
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
        <div className="grid grid-cols-2 gap-4">
          <div className="flex flex-col gap-2">
            <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Prénom</label>
            <input
              type="text"
              name="firstname"
              value={formData.firstname}
              onChange={handleChange}
              className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
            />
          </div>
          <div className="flex flex-col gap-2">
            <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Nom</label>
            <input
              type="text"
              name="lastname"
              value={formData.lastname}
              onChange={handleChange}
              className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
            />
          </div>
        </div>

        <div className="flex flex-col gap-2">
          <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Email</label>
          <input
            type="email"
            name="email"
            value={formData.email}
            onChange={handleChange}
            required
            className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
          />
        </div>

        <div className="flex flex-col gap-2 relative phone-input-luxury">
          <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Téléphone</label>
          <PhoneInput
            defaultCountry="CI"
            international
            countryCallingCodeEditable={false}
            className="w-full text-espresso"
            value={formData.phone}
            onChange={handlePhoneChange}
          />
        </div>

        <button
          type="submit"
          disabled={loading}
          className="bg-espresso text-cream px-6 py-4 rounded-none hover:bg-cognac transition-colors disabled:opacity-50 flex items-center justify-center gap-2 text-xs font-medium uppercase tracking-[0.3em] w-full mt-8"
        >
          {loading && <Loader2 className="w-4 h-4 animate-spin" />}
          Enregistrer les modifications
        </button>
      </form>
    </div>
  )
}
