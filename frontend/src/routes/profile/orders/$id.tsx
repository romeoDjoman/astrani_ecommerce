import { createFileRoute, Link, useParams } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2, ArrowLeft, Package, CheckCircle, Clock, Truck } from 'lucide-react'
import { API_URL } from '../../../lib/api';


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
    document.title = `Astrani | Commande #${id}`;
  }, [id]);

  useEffect(() => {
    const fetchOrder = async () => {
      try {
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
    return <div className="flex justify-center py-20 text-espresso"><Loader2 className="w-8 h-8 animate-spin" /></div>
  }

  if (!order) {
    return <div className="py-20 text-center font-serif text-espresso text-xl">Commande introuvable</div>
  }

  const statusIcons: any = {
    'pending': <Clock className="w-6 h-6 text-orange-500" />,
    'paid': <CheckCircle className="w-6 h-6 text-green-500" />,
    'processing': <Package className="w-6 h-6 text-blue-500" />,
    'shipped': <Truck className="w-6 h-6 text-cognac" />,
    'delivered': <CheckCircle className="w-6 h-6 text-espresso" />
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
      <div className="mb-6 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-espresso/10 pb-6">
        <div>
          <Link to="/profile/orders" className="text-[10px] uppercase tracking-[0.2em] font-medium text-espresso/60 hover:text-espresso flex items-center gap-2 mb-4 transition-colors">
            <ArrowLeft size={14} /> Retour aux commandes
          </Link>
          <h2 className="text-2xl font-serif text-espresso">Commande {order.tracking_number || `#${order.id}`}</h2>
          <p className="text-espresso/60 text-[10px] uppercase tracking-[0.2em] mt-2">Passée le {new Date(order.order_date).toLocaleString('fr-FR')}</p>
        </div>
        
        <button 
          onClick={async () => {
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
          className="bg-espresso text-cream px-6 py-3 text-[10px] uppercase tracking-[0.2em] font-medium rounded-none hover:bg-cognac transition-colors flex items-center gap-2"
        >
          Télécharger la facture
        </button>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-8 mt-10">
        <div className="md:col-span-2 space-y-8">
          {/* Timeline */}
          <div className="border border-espresso/10 rounded-none p-6 md:p-8 bg-cream">
            <h3 className="font-serif text-lg mb-8 text-espresso">Suivi de commande</h3>
            
            <div className="relative pl-2">
              {timelineStatuses.map((status, index) => {
                const isCompleted = index <= currentStatusIndex
                const isCurrent = index === currentStatusIndex
                const historyMatch = order.status_histories?.find((h: any) => h.status === status.key)

                return (
                  <div key={status.key} className="flex mb-8 relative">
                    {/* Line connecting nodes */}
                    {index !== timelineStatuses.length - 1 && (
                      <div className={`absolute top-8 left-3 w-px h-full -ml-px ${isCompleted && !isCurrent ? 'bg-espresso' : 'bg-espresso/10'}`}></div>
                    )}
                    
                    <div className="flex-shrink-0 z-10">
                      <div className={`w-6 h-6 rounded-none border flex items-center justify-center bg-cream ${
                        isCompleted ? 'border-espresso' : 'border-espresso/20'
                      }`}>
                        {isCompleted && <div className="w-2.5 h-2.5 bg-espresso rounded-none"></div>}
                      </div>
                    </div>
                    
                    <div className="ml-6">
                      <p className={`text-xs uppercase tracking-[0.2em] font-medium ${isCompleted ? 'text-espresso' : 'text-espresso/40'}`}>
                        {status.label}
                      </p>
                      {historyMatch && (
                        <p className="text-[10px] uppercase tracking-widest text-espresso/60 mt-2">
                          {new Date(historyMatch.created_at).toLocaleString('fr-FR')}
                        </p>
                      )}
                    </div>
                  </div>
                )
              })}
            </div>

            {order.carrier && order.tracking_url && (
              <div className="mt-8 pt-8 border-t border-espresso/10">
                <p className="text-[10px] uppercase tracking-[0.2em] text-espresso/60 mb-4">Transporteur : <span className="font-medium text-espresso">{order.carrier}</span></p>
                <a 
                  href={order.tracking_url} 
                  target="_blank" 
                  rel="noopener noreferrer"
                  className="inline-block bg-transparent border border-espresso text-espresso px-6 py-3 text-[10px] font-medium uppercase tracking-[0.2em] rounded-none hover:bg-espresso/5 transition-colors"
                >
                  Suivre mon colis
                </a>
              </div>
            )}
          </div>

          {/* Items */}
          <div className="border border-espresso/10 rounded-none p-6 md:p-8 bg-cream">
            <h3 className="font-serif text-lg mb-6 text-espresso border-b border-espresso/10 pb-4">Articles commandés</h3>
            <div className="space-y-6">
              {order.items.map((item: any) => {
                const article = item.article || {};
                const picture = article.pictures?.[0]?.filename;
                const imageUrl = picture 
                  ? (picture.startsWith('http') ? picture : `${API_URL.replace('/api', '')}/storage/${picture}`)
                  : 'https://via.placeholder.com/80x100?text=Image';

                return (
                  <div key={item.id} className="flex justify-between items-center py-4 border-b border-espresso/5 last:border-0 last:pb-0">
                    <div className="flex gap-6 items-center">
                      <img src={imageUrl} alt={article.nom || 'Produit'} className="w-16 h-20 object-cover rounded-none border border-espresso/5" />
                      <div>
                        <p className="font-serif text-base text-espresso">{article.nom || `Article #${item.product_id}`}</p>
                        <p className="text-[10px] uppercase tracking-widest text-espresso/60 mt-2 mb-1">Taille: {item.item_size || 'N/A'} | Couleur: {item.item_color || 'N/A'}</p>
                        <p className="text-[10px] uppercase tracking-widest text-espresso/60">Quantité: <span className="font-medium text-espresso">{item.quantity}</span></p>
                      </div>
                    </div>
                    <p className="font-serif text-lg whitespace-nowrap text-espresso">{formatOrderPrice(item.item_price, order.currency)}</p>
                  </div>
                )
              })}
            </div>
          </div>
        </div>

        <div className="space-y-8">
          {/* Summary */}
          <div className="border border-espresso/10 rounded-none p-6 md:p-8 bg-cream">
            <h3 className="font-serif text-lg mb-6 text-espresso border-b border-espresso/10 pb-4">Récapitulatif</h3>
            <div className="space-y-4 text-xs font-medium uppercase tracking-widest">
              <div className="flex justify-between">
                <span className="text-espresso/60">Sous-total</span>
                <span className="text-espresso">{formatOrderPrice(order.order_subtotal, order.currency)}</span>
              </div>
              <div className="flex justify-between">
                <span className="text-espresso/60">Livraison</span>
                <span className="text-espresso">{formatOrderPrice(order.shipping_cost, order.currency)}</span>
              </div>
              <div className="border-t border-espresso/10 pt-4 mt-4 flex justify-between font-serif text-lg text-espresso tracking-normal normal-case">
                <span>Total</span>
                <span>{formatOrderPrice(order.order_total, order.currency)}</span>
              </div>
            </div>
          </div>

          {/* Addresses */}
          <div className="border border-espresso/10 rounded-none p-6 md:p-8 bg-cream">
            <h3 className="font-serif text-lg mb-6 text-espresso border-b border-espresso/10 pb-4">Adresse de livraison</h3>
            <div className="text-[10px] uppercase tracking-[0.2em] leading-relaxed text-espresso/80">
              <p className="font-medium text-espresso mb-2">{order.billing_name} {order.billing_prenom}</p>
              <p className="whitespace-pre-wrap">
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
              <p className="mt-4 pt-4 border-t border-espresso/5 font-medium">{order.billing_phone}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  )
}
