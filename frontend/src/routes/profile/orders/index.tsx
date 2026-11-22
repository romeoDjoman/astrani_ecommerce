import { createFileRoute, Link } from '@tanstack/react-router'
import { useState, useEffect } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2, ArrowRight } from 'lucide-react'
import { API_URL } from '../../../lib/api';


export const Route = createFileRoute('/profile/orders/')({
  component: ProfileOrders,
})

function ProfileOrders() {
  const formatOrderPrice = (amount: string | number, currency: string) => {
    const num = typeof amount === 'string' ? parseFloat(amount) : amount;
    if (isNaN(num)) return '';
    if (currency === 'EUR') return `€${num.toLocaleString("fr-FR", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    if (currency === 'USD') return `$${num.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    return `${num.toLocaleString("fr-FR", { maximumFractionDigits: 0 })} ${currency || 'FCFA'}`;
  };

  const [orders, setOrders] = useState<any[]>([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    document.title = "Astrani | Mes Commandes";
  }, []);

  useEffect(() => {
    const fetchOrders = async () => {
      try {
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
    return <div className="flex justify-center py-20 text-espresso"><Loader2 className="w-8 h-8 animate-spin" /></div>
  }

  return (
    <div>
      <h2 className="text-2xl font-serif mb-6 text-espresso">Mes Commandes</h2>

      {orders.length === 0 ? (
        <div className="text-center py-10 bg-cream rounded-none border border-espresso/10">
          <p className="text-espresso/60 mb-4 text-xs tracking-widest leading-relaxed">Vous n'avez pas encore passé de commande.</p>
          <Link to="/collection" className="inline-block bg-espresso text-cream px-6 py-4 rounded-none hover:bg-cognac transition-colors text-xs font-medium uppercase tracking-[0.3em]">
            Découvrir la collection
          </Link>
        </div>
      ) : (
        <div className="space-y-4">
          {orders.map((order) => (
            <div key={order.id} className="border border-espresso/10 rounded-none p-6 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-cream">
              <div className="w-full">
                <div className="flex items-center gap-3 mb-2">
                  <span className="font-serif text-lg text-espresso">Commande {order.tracking_number || `#${order.id}`}</span>
                  <span className={`text-[10px] px-2 py-1 rounded-none uppercase tracking-[0.2em] font-medium border ${
                    order.status === 'paid' ? 'bg-green-50 text-green-700 border-green-200' : 
                    order.status === 'pending' ? 'bg-orange-50 text-orange-700 border-orange-200' : 
                    order.status === 'delivered' ? 'bg-green-50 text-green-800 border-green-200' : 
                    'bg-gray-50 text-gray-700 border-gray-200'
                  }`}>
                    {(order.status || 'En cours')}
                  </span>
                </div>
                <p className="text-[10px] text-espresso/60 mb-1 uppercase tracking-widest">
                  Passée le {new Date(order.order_date).toLocaleDateString('fr-FR')}
                </p>
                <p className="text-sm font-medium mb-4 text-espresso">Total: {formatOrderPrice(order.order_total, order.currency)}</p>
                
                {/* Order Items Preview */}
                <div className="flex flex-col gap-3 mt-4 w-full">
                  {order.items?.map((item: any) => {
                    const article = item.article || {};
                    const picture = article.pictures?.[0]?.filename;
                    const imageUrl = picture 
                      ? (picture.startsWith('http') ? picture : `${API_URL.replace('/api', '')}/storage/${picture}`)
                      : 'https://via.placeholder.com/80x100?text=Image';

                    return (
                      <div key={item.id} className="flex items-center gap-4 border border-espresso/5 bg-cream/50 p-3 rounded-none">
                        <img src={imageUrl} alt={article.nom || 'Produit'} className="w-12 h-16 object-cover rounded-none" />
                        <div className="flex-1">
                          <p className="font-serif text-sm text-espresso">{article.nom || `Article #${item.product_id}`}</p>
                          <p className="text-[10px] uppercase tracking-widest text-espresso/60 mt-1">Taille: {item.item_size || 'N/A'} | Couleur: {item.item_color || 'N/A'}</p>
                        </div>
                        <div className="text-right">
                          <p className="text-sm font-medium text-espresso">Qté: {item.quantity}</p>
                        </div>
                      </div>
                    )
                  })}
                </div>
              </div>
              
              <Link 
                to={`/profile/orders/${order.id}`}
                className="flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] font-medium text-espresso hover:text-cognac transition-colors whitespace-nowrap md:mt-0 mt-4 self-start md:self-auto"
              >
                Voir les détails <ArrowRight size={14} />
              </Link>
            </div>
          ))}
        </div>
      )}
    </div>
  )
}
