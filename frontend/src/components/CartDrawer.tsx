import { useCartStore } from '../store/cart';
import { X, Minus, Plus } from 'lucide-react';
import { useCurrency } from './CurrencyProvider';
import { useLanguage } from './LanguageProvider';
import { useAuthStore } from '../store/auth';
import { useNavigate } from '@tanstack/react-router';
import { useEffect } from 'react';

export function CartDrawer() {
  const { items, isOpen, setIsOpen, removeItem, updateQuantity, totalPrice } = useCartStore();
  const { user, token } = useAuthStore();
  const { currency, formatPrice } = useCurrency();
  const { language } = useLanguage();
  const navigate = useNavigate();

  // Prevent scroll when open
  useEffect(() => {
    if (isOpen) {
      document.body.style.overflow = 'hidden';
    } else {
      document.body.style.overflow = '';
    }
    return () => {
      document.body.style.overflow = '';
    };
  }, [isOpen]);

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
        body: JSON.stringify({ items, currency, locale: language }),
      });
      
      const data = await response.json();
      
      if (data.url) {
        window.location.href = data.url; 
      } else {
        alert("Erreur lors de l'initialisation du paiement.");
      }
    } catch (error) {
      alert("Impossible de contacter le serveur de paiement.");
    }
  };

  return (
    <>
      {/* Backdrop */}
      {isOpen && (
        <div 
          className="fixed inset-0 bg-black/40 z-[60] backdrop-blur-sm transition-opacity"
          onClick={() => setIsOpen(false)}
        />
      )}
      
      {/* Drawer Container (clips the translation to prevent horizontal scrollbars) */}
      <div className="fixed inset-y-0 right-0 z-[70] w-full sm:w-[450px] overflow-hidden pointer-events-none">
        <div 
          className={`w-full h-full bg-[#F9F8F6] shadow-2xl flex flex-col font-sans transform transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] pointer-events-auto ${
            isOpen ? 'translate-x-0' : 'translate-x-full'
          }`}
        >
        
        {/* Header */}
        <div className="flex items-center justify-between p-6 md:p-8 border-b border-gray-200">
          <h2 className="text-xs uppercase tracking-[0.2em] font-medium text-gray-900">
            Votre Sélection
          </h2>
          <button 
            onClick={() => setIsOpen(false)}
            className="p-2 hover:opacity-50 transition-opacity"
          >
            <X strokeWidth={1} size={28} className="text-gray-900" />
          </button>
        </div>

        {/* Content */}
        <div className="flex-1 overflow-y-auto p-6 md:p-8 flex flex-col gap-8">
          {items.length === 0 ? (
            <div className="flex flex-col items-center justify-center h-full text-gray-400 gap-4">
              <p className="text-sm uppercase tracking-widest text-center">Votre panier est vide</p>
            </div>
          ) : (
            items.map((item) => (
              <div key={item.id} className="flex gap-6 border-b border-gray-200 pb-8">
                <div className="w-24 md:w-32 aspect-[4/5] bg-gray-100 overflow-hidden flex-shrink-0">
                  {item.image ? (
                    <img src={item.image} alt={item.name} className="w-full h-full object-cover" />
                  ) : (
                    <div className="w-full h-full flex items-center justify-center text-[10px] uppercase text-gray-400">Sans image</div>
                  )}
                </div>
                
                <div className="flex flex-col flex-1 justify-between py-1">
                  <div>
                    <h3 className="font-serif text-xl leading-tight text-gray-900">{item.name}</h3>
                    <div className="text-[10px] md:text-xs uppercase tracking-[0.2em] text-gray-500 mt-3 space-y-1">
                      {item.size && <p>Pointure: {item.size}</p>}
                      {item.color && <p>Couleur: {item.color}</p>}
                    </div>
                  </div>
                  
                  <div className="flex items-end justify-between mt-4">
                    <div className="flex flex-col gap-4">
                      <div className="font-sans text-sm tracking-wide text-gray-900">{formatPrice(item.price)}</div>
                      <div className="flex items-center border border-gray-300 w-fit bg-white">
                        <button 
                          onClick={() => updateQuantity(item.id, item.quantity - 1)}
                          className="p-2 hover:bg-gray-50 transition-colors text-gray-600"
                          disabled={item.quantity <= 1}
                        >
                          <Minus strokeWidth={1} size={14} />
                        </button>
                        <span className="text-[11px] w-8 text-center">{item.quantity}</span>
                        <button 
                          onClick={() => updateQuantity(item.id, item.quantity + 1)}
                          className="p-2 hover:bg-gray-50 transition-colors text-gray-600"
                        >
                          <Plus strokeWidth={1} size={14} />
                        </button>
                      </div>
                    </div>
                    
                    <button 
                      onClick={() => removeItem(item.id)}
                      className="text-[10px] uppercase tracking-[0.2em] border-b border-gray-400 pb-0.5 text-gray-500 hover:text-black hover:border-black transition-colors"
                    >
                      Retirer
                    </button>
                  </div>
                </div>
              </div>
            ))
          )}
        </div>

        {/* Footer */}
        {items.length > 0 && (
          <div className="p-6 md:p-8 bg-[#F9F8F6]">
            <div className="flex justify-between items-end mb-8 border-t border-gray-200 pt-6">
              <span className="text-xs uppercase tracking-[0.2em] text-gray-500">Sous-total</span>
              <span className="font-sans text-xl tracking-wide text-gray-900">{formatPrice(totalPrice())}</span>
            </div>
            
            <button
              onClick={handleCheckout}
              className="w-full bg-[#2A221C] text-white py-4 md:py-5 text-xs uppercase tracking-[0.25em] hover:bg-black transition-colors shadow-xl"
            >
              Finaliser la commande
            </button>
            <p className="text-[10px] text-gray-500 text-center mt-6 tracking-wide">
              Taxes incluses. Les frais de livraison sont calculés à l'étape suivante.
            </p>
          </div>
        )}
        </div>
      </div>
    </>
  );
}
