import { createFileRoute, Link } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2, ArrowRight } from 'lucide-react'

export const Route = createFileRoute('/profile/orders/')({
  component: ProfileOrders,
})

function ProfileOrders() {
  const [orders, setOrders] = useState<any[]>([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const fetchOrders = async () => {
      try {
        const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api"
        const token = useAuthStore.getState().token

        const res = await fetch(`${API_URL}/orders`, {
          headers: {
            'Authorization': `Bearer ${token}`
          }
        })
        const data = await res.json()
        setOrders(data)
      } catch (err) {
        console.error(err)
      } finally {
        setLoading(false)
      }
    }

    fetchOrders()
  }, [])

  if (loading) {
    return <div className="flex justify-center py-20"><Loader2 className="w-8 h-8 animate-spin" /></div>
  }

  return (
    <div>
      <h2 className="text-2xl font-serif mb-6">Mes Commandes</h2>

      {orders.length === 0 ? (
        <div className="text-center py-10 bg-gray-50 rounded-md">
          <p className="text-gray-600 mb-4">Vous n'avez pas encore passé de commande.</p>
          <Link to="/collection" className="inline-block bg-black text-white px-6 py-2 rounded-md hover:bg-gray-800 transition-colors">
            Découvrir la collection
          </Link>
        </div>
      ) : (
        <div className="space-y-4">
          {orders.map((order) => (
            <div key={order.id} className="border border-gray-200 rounded-lg p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
              <div>
                <div className="flex items-center gap-3 mb-2">
                  <span className="font-medium">Commande #{order.id}</span>
                  <span className={`text-xs px-2 py-1 rounded-full ${
                    order.order_status === 'paid' ? 'bg-green-100 text-green-700' : 
                    order.order_status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 
                    'bg-gray-100 text-gray-700'
                  }`}>
                    {order.order_status.toUpperCase()}
                  </span>
                </div>
                <p className="text-sm text-gray-500 mb-1">
                  Passée le {new Date(order.order_date).toLocaleDateString('fr-FR')}
                </p>
                <p className="text-sm font-medium">Total: {parseFloat(order.order_total).toLocaleString('fr-FR')} FCFA</p>
              </div>
              
              <Link 
                to={`/profile/orders/${order.id}`}
                className="flex items-center gap-2 text-sm font-medium text-black hover:underline"
              >
                Voir les détails <ArrowRight size={16} />
              </Link>
            </div>
          ))}
        </div>
      )}
    </div>
  )
}
