import { createFileRoute, Link, useParams } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2, ArrowLeft, Package, CheckCircle, Clock, Truck } from 'lucide-react'

export const Route = createFileRoute('/profile/orders/$id')({
  component: OrderDetails,
})

function OrderDetails() {
  const formatOrderPrice = (amount: string | number, currency: string) => {
    const num = typeof amount === 'string' ? parseFloat(amount) : amount;
    if (isNaN(num)) return '';
    if (currency === 'EUR') return `€${num.toLocaleString("fr-FR", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    if (currency === 'USD') return `$${num.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    return `${num.toLocaleString("fr-FR", { maximumFractionDigits: 0 })} ${currency || 'FCFA'}`;
  };

  const { id } = Route.useParams()
  const [order, setOrder] = useState<any>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const fetchOrder = async () => {
      try {
        const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api"
        const token = useAuthStore.getState().token

        const res = await fetch(`${API_URL}/orders/${id}`, {
          headers: {
            'Authorization': `Bearer ${token}`
          }
        })
        const data = await res.json()
        setOrder(data)
      } catch (err) {
        console.error(err)
      } finally {
        setLoading(false)
      }
    }

    fetchOrder()
  }, [id])

  if (loading) {
    return <div className="flex justify-center py-20"><Loader2 className="w-8 h-8 animate-spin" /></div>
  }

  if (!order) {
    return <div className="py-20 text-center">Commande introuvable</div>
  }

  const statusIcons: any = {
    'pending': <Clock className="w-6 h-6 text-yellow-500" />,
    'paid': <CheckCircle className="w-6 h-6 text-green-500" />,
    'processing': <Package className="w-6 h-6 text-blue-500" />,
    'shipped': <Truck className="w-6 h-6 text-purple-500" />,
    'delivered': <CheckCircle className="w-6 h-6 text-black" />
  }

  const timelineStatuses = [
    { key: 'pending', label: 'En attente' },
    { key: 'paid', label: 'Payée' },
    { key: 'processing', label: 'En préparation' },
    { key: 'shipped', label: 'Expédiée' },
    { key: 'delivered', label: 'Livrée' }
  ]

  const currentStatusIndex = timelineStatuses.findIndex(s => s.key === order.status)

  return (
    <div>
      <div className="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
          <Link to="/profile/orders" className="text-sm text-gray-500 hover:text-black flex items-center gap-2 mb-4">
            <ArrowLeft size={16} /> Retour aux commandes
          </Link>
          <h2 className="text-2xl font-serif">Commande {order.tracking_number || `#${order.id}`}</h2>
          <p className="text-gray-500 text-sm mt-1">Passée le {new Date(order.order_date).toLocaleString('fr-FR')}</p>
        </div>
        
        <button 
          onClick={async () => {
            const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
            const token = useAuthStore.getState().token;
            try {
              const res = await fetch(`${API_URL}/orders/${order.id}/invoice`, {
                headers: { 'Authorization': `Bearer ${token}` }
              });
              if (!res.ok) throw new Error("Erreur lors du téléchargement");
              const blob = await res.blob();
              const url = window.URL.createObjectURL(blob);
              const a = document.createElement('a');
              a.href = url;
              a.download = `Facture_${order.id}.pdf`;
              document.body.appendChild(a);
              a.click();
              window.URL.revokeObjectURL(url);
              document.body.removeChild(a);
            } catch (err) {
              alert("Impossible de télécharger la facture.");
            }
          }}
          className="bg-black text-white px-4 py-2 text-sm rounded-md hover:bg-gray-800 transition flex items-center gap-2"
        >
          Télécharger la facture
        </button>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div className="md:col-span-2 space-y-8">
          {/* Timeline */}
          <div className="border border-gray-200 rounded-lg p-6">
            <h3 className="font-medium mb-6">Suivi de commande</h3>
            
            <div className="relative">
              {timelineStatuses.map((status, index) => {
                const isCompleted = index <= currentStatusIndex
                const isCurrent = index === currentStatusIndex
                const historyMatch = order.status_histories?.find((h: any) => h.status === status.key)

                return (
                  <div key={status.key} className="flex mb-8 relative">
                    {/* Line connecting nodes */}
                    {index !== timelineStatuses.length - 1 && (
                      <div className={`absolute top-8 left-3 w-0.5 h-full -ml-px ${isCompleted && !isCurrent ? 'bg-black' : 'bg-gray-200'}`}></div>
                    )}
                    
                    <div className="flex-shrink-0 z-10">
                      <div className={`w-6 h-6 rounded-full border-2 flex items-center justify-center bg-white ${
                        isCompleted ? 'border-black' : 'border-gray-300'
                      }`}>
                        {isCompleted && <div className="w-2.5 h-2.5 bg-black rounded-full"></div>}
                      </div>
                    </div>
                    
                    <div className="ml-4">
                      <p className={`font-medium ${isCompleted ? 'text-black' : 'text-gray-400'}`}>
                        {status.label}
                      </p>
                      {historyMatch && (
                        <p className="text-xs text-gray-500 mt-1">
                          {new Date(historyMatch.created_at).toLocaleString('fr-FR')}
                        </p>
                      )}
                    </div>
                  </div>
                )
              })}
            </div>

            {order.carrier && order.tracking_url && (
              <div className="mt-6 pt-6 border-t border-gray-100">
                <p className="text-sm text-gray-500 mb-2">Transporteur : {order.carrier}</p>
                <a 
                  href={order.tracking_url} 
                  target="_blank" 
                  rel="noopener noreferrer"
                  className="inline-block bg-black text-white px-4 py-2 text-sm rounded-md hover:bg-gray-800 transition"
                >
                  Suivre mon colis
                </a>
              </div>
            )}
          </div>

          {/* Items */}
          <div className="border border-gray-200 rounded-lg p-6">
            <h3 className="font-medium mb-4">Articles commandés</h3>
            <div className="space-y-4">
              {order.items.map((item: any) => {
                const article = item.article || {};
                const picture = article.pictures?.[0]?.filename;
                const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
                const imageUrl = picture 
                  ? (picture.startsWith('http') ? picture : `${API_URL.replace('/api', '')}/storage/${picture}`)
                  : 'https://via.placeholder.com/80x100?text=Image';

                return (
                  <div key={item.id} className="flex justify-between items-center py-4 border-b border-gray-100 last:border-0">
                    <div className="flex gap-4 items-center">
                      <img src={imageUrl} alt={article.nom || 'Produit'} className="w-16 h-20 object-cover rounded-md border border-gray-100" />
                      <div>
                        <p className="font-medium text-base">{article.nom || `Article #${item.product_id}`}</p>
                        <p className="text-sm text-gray-500 mt-1">Taille: {item.item_size || 'N/A'} | Couleur: {item.item_color || 'N/A'}</p>
                        <p className="text-sm text-gray-500">Quantité: {item.quantity}</p>
                      </div>
                    </div>
                    <p className="font-medium text-lg whitespace-nowrap">{formatOrderPrice(item.item_price, order.currency)}</p>
                  </div>
                )
              })}
            </div>
          </div>
        </div>

        <div className="space-y-6">
          {/* Summary */}
          <div className="border border-gray-200 rounded-lg p-6">
            <h3 className="font-medium mb-4">Récapitulatif</h3>
            <div className="space-y-2 text-sm">
              <div className="flex justify-between">
                <span className="text-gray-500">Sous-total</span>
                <span>{formatOrderPrice(order.order_subtotal, order.currency)}</span>
              </div>
              <div className="flex justify-between">
                <span className="text-gray-500">Livraison</span>
                <span>{formatOrderPrice(order.shipping_cost, order.currency)}</span>
              </div>
              <div className="border-t pt-2 mt-2 flex justify-between font-medium text-base">
                <span>Total</span>
                <span>{formatOrderPrice(order.order_total, order.currency)}</span>
              </div>
            </div>
          </div>

          {/* Addresses */}
          <div className="border border-gray-200 rounded-lg p-6">
            <h3 className="font-medium mb-4">Adresse de livraison</h3>
            <div className="text-sm text-gray-600">
              <p>{order.billing_name} {order.billing_prenom}</p>
              <p className="mt-2 whitespace-pre-wrap">
                {(() => {
                  try {
                    const parsed = JSON.parse(order.shipping_address)
                    const line1 = parsed.line1 || '';
                    const line2 = parsed.line2 ? `\n${parsed.line2}` : '';
                    const postalAndCity = [parsed.postal_code, parsed.city].filter(Boolean).join(' ');
                    const country = parsed.country || '';
                    return [line1, line2, postalAndCity, country].filter(Boolean).join('\n') || order.shipping_address;
                  } catch (e) {
                    return order.shipping_address || 'Adresse non spécifiée'
                  }
                })()}
              </p>
              <p className="mt-2">{order.billing_phone}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
