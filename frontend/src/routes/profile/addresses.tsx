import { createFileRoute } from '@tanstack/react-router'
import { useState } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2 } from 'lucide-react'

export const Route = createFileRoute('/profile/addresses')({
  component: ProfileAddresses,
})

function ProfileAddresses() {
  const { user, setUser } = useAuthStore()
  const [loading, setLoading] = useState(false)
  const [success, setSuccess] = useState('')
  const [error, setError] = useState('')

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
      const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api"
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
      <h2 className="text-2xl font-serif mb-6">Carnet d'adresses</h2>
      
      {success && (
        <div className="bg-green-50 text-green-700 p-4 rounded-md mb-6 text-sm">
          {success}
        </div>
      )}
      
      {error && (
        <div className="bg-red-50 text-red-700 p-4 rounded-md mb-6 text-sm">
          {error}
        </div>
      )}

      <form onSubmit={handleSubmit} className="space-y-10 max-w-2xl">
        
        {/* Billing Address */}
        <div>
          <h3 className="text-lg font-medium mb-4 pb-2 border-b">Adresse de facturation</h3>
          <div className="space-y-4">
            <div>
              <label className="block text-sm font-medium mb-2">Adresse</label>
              <input
                type="text"
                value={addresses.billing?.line1 || ''}
                onChange={(e) => handleAddressChange('billing', 'line1', e.target.value)}
                className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black"
                placeholder="Numéro et nom de rue"
              />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <label className="block text-sm font-medium mb-2">Code postal</label>
                <input
                  type="text"
                  value={addresses.billing?.postal_code || ''}
                  onChange={(e) => handleAddressChange('billing', 'postal_code', e.target.value)}
                  className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black"
                />
              </div>
              <div>
                <label className="block text-sm font-medium mb-2">Ville</label>
                <input
                  type="text"
                  value={addresses.billing?.city || ''}
                  onChange={(e) => handleAddressChange('billing', 'city', e.target.value)}
                  className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black"
                />
              </div>
            </div>
            <div>
              <label className="block text-sm font-medium mb-2">Pays</label>
              <input
                type="text"
                value={addresses.billing?.country || ''}
                onChange={(e) => handleAddressChange('billing', 'country', e.target.value)}
                className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black"
              />
            </div>
          </div>
        </div>

        {/* Shipping Address */}
        <div>
          <h3 className="text-lg font-medium mb-4 pb-2 border-b">Adresse de livraison</h3>
          <div className="space-y-4">
            <div>
              <label className="block text-sm font-medium mb-2">Adresse</label>
              <input
                type="text"
                value={addresses.shipping?.line1 || ''}
                onChange={(e) => handleAddressChange('shipping', 'line1', e.target.value)}
                className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black"
                placeholder="Numéro et nom de rue"
              />
            </div>
            <div className="grid grid-cols-2 gap-4">
              <div>
                <label className="block text-sm font-medium mb-2">Code postal</label>
                <input
                  type="text"
                  value={addresses.shipping?.postal_code || ''}
                  onChange={(e) => handleAddressChange('shipping', 'postal_code', e.target.value)}
                  className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black"
                />
              </div>
              <div>
                <label className="block text-sm font-medium mb-2">Ville</label>
                <input
                  type="text"
                  value={addresses.shipping?.city || ''}
                  onChange={(e) => handleAddressChange('shipping', 'city', e.target.value)}
                  className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black"
                />
              </div>
            </div>
            <div>
              <label className="block text-sm font-medium mb-2">Pays</label>
              <input
                type="text"
                value={addresses.shipping?.country || ''}
                onChange={(e) => handleAddressChange('shipping', 'country', e.target.value)}
                className="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-black"
              />
            </div>
          </div>
        </div>

        <button
          type="submit"
          disabled={loading}
          className="bg-black text-white px-6 py-3 rounded-md hover:bg-gray-800 transition-colors disabled:opacity-50 flex items-center gap-2"
        >
          {loading && <Loader2 className="w-4 h-4 animate-spin" />}
          Mettre à jour les adresses
        </button>
      </form>
    </div>
  )
}
