import { useCartStore } from '../store/cart';
import { X, Minus, Plus, Trash2, ShoppingBag } from 'lucide-react';
import { useCurrency } from './CurrencyProvider';
import { useAuthStore } from '../store/auth';
import { useNavigate } from '@tanstack/react-router';

export function CartDrawer() {
  const { items, isOpen, setIsOpen, removeItem, updateQuantity, totalPrice } = useCartStore();
  const { user, token } = useAuthStore();
  const { formatPrice } = useCurrency();
  const navigate = useNavigate();

  if (!isOpen) return null;

  const handleCheckout = async () => {
    if (!user || !token) {
      setIsOpen(false);
      navigate({ to: '/login', search: { redirect: 'checkout' } });
      return;
    }

    try {
      const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000/api';
      const response = await fetch(`${apiUrl}/checkout`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'Authorization': `Bearer ${token}`
        },
        body: JSON.stringify({ items }),
      });
      
      const data = await response.json();
      
      if (data.url) {
        window.location.href = data.url; // Redirect to Stripe
      } else {
        alert("Erreur lors de l'initialisation du paiement.");
      }
    } catch (error) {
      console.error('Checkout error:', error);
      alert("Impossible de contacter le serveur de paiement.");
    }
  };

  return (
    <>
      {/* Backdrop */}
      <div 
        className="fixed inset-0 bg-black/50 z-50 transition-opacity"
        onClick={() => setIsOpen(false)}
      />
      
      {/* Drawer */}
      <div className="fixed inset-y-0 right-0 z-50 w-full max-w-md bg-background shadow-2xl flex flex-col transform transition-transform duration-300">
        <div className="flex items-center justify-between p-4 border-b">
          <h2 className="text-xl font-semibold flex items-center gap-2">
            <ShoppingBag className="w-5 h-5" />
            Votre Panier
          </h2>
          <button 
            onClick={() => setIsOpen(false)}
            className="p-2 hover:bg-accent rounded-full"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        <div className="flex-1 overflow-y-auto p-4 flex flex-col gap-4">
          {items.length === 0 ? (
            <div className="flex flex-col items-center justify-center h-full text-muted-foreground gap-4">
              <ShoppingBag className="w-12 h-12 opacity-20" />
              <p>Votre panier est vide</p>
            </div>
          ) : (
            items.map((item) => (
              <div key={item.id} className="flex gap-4 border-b pb-4">
                <div className="w-24 h-24 bg-muted rounded-md overflow-hidden flex-shrink-0">
                  {item.image ? (
                    <img src={item.image} alt={item.name} className="w-full h-full object-cover" />
                  ) : (
                    <div className="w-full h-full flex items-center justify-center text-xs">Image</div>
                  )}
                </div>
                
                <div className="flex flex-col flex-1 justify-between">
                  <div>
                    <h3 className="font-medium text-sm leading-tight">{item.name}</h3>
                    <div className="text-xs text-muted-foreground mt-1 space-y-0.5">
                      {item.size && <p>Taille: {item.size}</p>}
                      {item.color && <p>Couleur: {item.color}</p>}
                    </div>
                  </div>
                  
                  <div className="flex items-center justify-between mt-2">
                    <div className="font-semibold">{formatPrice(item.price)}</div>
                    
                    <div className="flex items-center gap-2">
                      <div className="flex items-center border rounded-md">
                        <button 
                          onClick={() => updateQuantity(item.id, item.quantity - 1)}
                          className="p-1 hover:bg-accent"
                          disabled={item.quantity <= 1}
                        >
                          <Minus className="w-3 h-3" />
                        </button>
                        <span className="text-xs w-6 text-center">{item.quantity}</span>
                        <button 
                          onClick={() => updateQuantity(item.id, item.quantity + 1)}
                          className="p-1 hover:bg-accent"
                        >
                          <Plus className="w-3 h-3" />
                        </button>
                      </div>
                      
                      <button 
                        onClick={() => removeItem(item.id)}
                        className="p-1.5 text-destructive hover:bg-destructive/10 rounded-md"
                      >
                        <Trash2 className="w-4 h-4" />
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            ))
          )}
        </div>

        {items.length > 0 && (
          <div className="p-4 border-t bg-background">
            <div className="flex justify-between mb-4 font-semibold text-lg">
              <span>Total</span>
              <span>{formatPrice(totalPrice())}</span>
            </div>
            
            <p className="text-xs text-muted-foreground text-center mb-4">
              Taxes incluses. Les frais de livraison sont calculés à l'étape suivante.
            </p>
            
            <button
              onClick={handleCheckout}
              className="w-full bg-primary text-primary-foreground py-3 px-4 rounded-md font-medium hover:bg-primary/90 transition-colors"
            >
              Commander
            </button>
          </div>
        )}
      </div>
    </>
  );
}
