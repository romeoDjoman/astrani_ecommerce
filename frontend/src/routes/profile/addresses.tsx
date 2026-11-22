import { createFileRoute } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2 } from 'lucide-react'
import { API_URL } from '../../lib/api';


export const Route = createFileRoute('/profile/addresses')({
  component: ProfileAddresses,
})

function ProfileAddresses() {
  const { user, setUser } = useAuthStore()
  const [loading, setLoading] = useState(false)
  const [success, setSuccess] = useState('')
  const [error, setError] = useState('')

  useEffect(() => {
    document.title = "Astrani | Mes Adresses";
  }, []);

  // Default structure for addresses
  const defaultAddresses = user?.addresses || {
    billing: { line1: '', city: '', postal_code: '', country: '' },
    shipping: { line1: '', city: '', postal_code: '', country: '' }
  }

  const [addresses, setAddresses] = useState(defaultAddresses)

  const handleAddressChange = (type: 'billing' | 'shipping', field: string, value: string) => {
    setAddresses({
      ...addresses,
      [type]: {
        ...addresses[type],
        [field]: value
      }
    })
  }

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault()
    setLoading(true)
    setError('')
    setSuccess('')

    try {
      const token = useAuthStore.getState().token

      const res = await fetch(`${API_URL}/user/addresses`, {
        method: 'PUT',
        headers: {
          'Content-Type': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify({ addresses })
      })

      const data = await res.json()

      if (!res.ok) {
        throw new Error(data.message || 'Erreur lors de la mise à jour des adresses')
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
      <h2 className="text-2xl font-serif mb-6 text-espresso">Carnet d'adresses</h2>
      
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

      <form onSubmit={handleSubmit} className="space-y-10 max-w-2xl">
        
        {/* Billing Address */}
        <div>
          <h3 className="text-lg font-serif mb-4 pb-2 border-b border-espresso/10 text-espresso">Adresse de facturation</h3>
          <div className="space-y-4">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Adresse</label>
              <input
                type="text"
                value={addresses.billing?.line1 || ''}
                onChange={(e) => handleAddressChange('billing', 'line1', e.target.value)}
                className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso placeholder:text-espresso/30 rounded-none"
                placeholder="Numéro et nom de rue"
              />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Code postal</label>
                <input
                  type="text"
                  value={addresses.billing?.postal_code || ''}
                  onChange={(e) => handleAddressChange('billing', 'postal_code', e.target.value)}
                  className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
                />
              </div>
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Ville</label>
                <input
                  type="text"
                  value={addresses.billing?.city || ''}
                  onChange={(e) => handleAddressChange('billing', 'city', e.target.value)}
                  className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
                />
              </div>
            </div>
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Pays</label>
              <input
                type="text"
                value={addresses.billing?.country || ''}
                onChange={(e) => handleAddressChange('billing', 'country', e.target.value)}
                className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
              />
            </div>
          </div>
        </div>

        {/* Shipping Address */}
        <div>
          <h3 className="text-lg font-serif mb-4 pb-2 border-b border-espresso/10 text-espresso">Adresse de livraison</h3>
          <div className="space-y-4">
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Adresse</label>
              <input
                type="text"
                value={addresses.shipping?.line1 || ''}
                onChange={(e) => handleAddressChange('shipping', 'line1', e.target.value)}
                className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso placeholder:text-espresso/30 rounded-none"
                placeholder="Numéro et nom de rue"
              />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Code postal</label>
                <input
                  type="text"
                  value={addresses.shipping?.postal_code || ''}
                  onChange={(e) => handleAddressChange('shipping', 'postal_code', e.target.value)}
                  className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
                />
              </div>
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Ville</label>
                <input
                  type="text"
                  value={addresses.shipping?.city || ''}
                  onChange={(e) => handleAddressChange('shipping', 'city', e.target.value)}
                  className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
                />
              </div>
            </div>
            <div className="flex flex-col gap-2">
              <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Pays</label>
              <input
                type="text"
                value={addresses.shipping?.country || ''}
                onChange={(e) => handleAddressChange('shipping', 'country', e.target.value)}
                className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso rounded-none"
              />
            </div>
          </div>
        </div>

        <button
          type="submit"
          disabled={loading}
          className="bg-espresso text-cream px-6 py-4 rounded-none hover:bg-cognac transition-colors disabled:opacity-50 flex items-center justify-center gap-2 text-xs font-medium uppercase tracking-[0.3em] w-full max-w-xs mt-8"
        >
          {loading && <Loader2 className="w-4 h-4 animate-spin" />}
          Mettre à jour les adresses
        </button>
      </form>
    </div>
  )
}
