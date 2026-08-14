import { useCartStore } from '../store/cart';
import { X, Minus, Plus } from 'lucide-react';
import { useConfigStore } from '@/store/config';
import { useAuthStore } from '../store/auth';
import { useNavigate } from '@tanstack/react-router';
import { useEffect } from 'react';
import { useTranslation } from 'react-i18next';

export function CartDrawer() {
  const { items, isOpen, setIsOpen, removeItem, updateQuantity, totalPrice } = useCartStore();
  const { user, token } = useAuthStore();
  const { currency, formatPrice, language } = useConfigStore();
  const { t } = useTranslation();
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
    setIsOpen(false);
    if (!user || !token) {
      navigate({ to: '/login', search: { redirect: 'checkout' } });
      return;
    }

    navigate({ to: '/checkout' });
  };

  return (
    <>
      {/* Backdrop */}
      {isOpen && (
        <div 
          className="fixed inset-0 bg-espresso/40 z-[60] backdrop-blur-sm transition-opacity"
          onClick={() => setIsOpen(false)}
        />
      )}
      
      {/* Drawer Container (clips the translation to prevent horizontal scrollbars) */}
      <div className="fixed inset-y-0 right-0 z-[70] w-full sm:w-[450px] overflow-hidden pointer-events-none">
        <div 
          className={`w-full h-full bg-cream shadow-2xl flex flex-col font-sans transform transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)] pointer-events-auto ${
            isOpen ? 'translate-x-0' : 'translate-x-full'
          }`}
        >
        
        {/* Header */}
        <div className="flex items-center justify-between p-6 md:p-8 border-b border-espresso/10">
          <h2 className="text-xs uppercase tracking-[0.2em] font-medium text-espresso">
            {t('cart.title', 'Votre Sélection')}
          </h2>
          <button 
            onClick={() => setIsOpen(false)}
            className="p-2 hover:opacity-50 transition-opacity"
          >
            <X strokeWidth={1} size={28} className="text-espresso hover:text-cognac transition-colors" />
          </button>
        </div>

        {/* Content */}
        <div className="flex-1 overflow-y-auto p-6 md:p-8 flex flex-col gap-8">
          {items.length === 0 ? (
            <div className="flex flex-col items-center justify-center h-full text-espresso/40 gap-4">
              <p className="text-sm uppercase tracking-widest text-center">{t('cart.empty', 'Votre panier est vide')}</p>
            </div>
          ) : (
            items.map((item) => (
              <div key={item.id} className="flex gap-6 border-b border-espresso/10 pb-8">
                <div className="w-24 md:w-32 aspect-[4/5] bg-bone overflow-hidden flex-shrink-0">
                  {item.image ? (
                    <img src={item.image} alt={item.name} className="w-full h-full object-cover" />
                  ) : (
                    <div className="w-full h-full flex items-center justify-center text-[10px] uppercase text-espresso/40">Sans image</div>
                  )}
                </div>
                
                <div className="flex flex-col flex-1 justify-between py-1">
                  <div>
                    <h3 className="font-serif text-xl leading-tight text-espresso">{item.name}</h3>
                    <div className="text-[10px] md:text-xs uppercase tracking-[0.2em] text-espresso/60 mt-3 space-y-1">
                      {item.size && <p>Pointure: {item.size}</p>}
                      {item.color && <p>Couleur: {item.color}</p>}
                    </div>
                  </div>
                  
                  <div className="flex items-end justify-between mt-4">
                    <div className="flex flex-col gap-4">
                      <div className="font-sans text-sm tracking-wide text-espresso">{formatPrice(item.price)}</div>
                      <div className="flex items-center border border-espresso/20 w-fit bg-transparent">
                        <button 
                          onClick={() => updateQuantity(item.id, item.quantity - 1)}
                          className="p-2 hover:bg-cognac/10 hover:text-cognac transition-colors text-espresso/70"
                          disabled={item.quantity <= 1}
                        >
                          <Minus strokeWidth={1} size={14} />
                        </button>
                        <span className="text-[11px] w-8 text-center text-espresso">{item.quantity}</span>
                        <button 
                          onClick={() => updateQuantity(item.id, item.quantity + 1)}
                          className="p-2 hover:bg-cognac/10 hover:text-cognac transition-colors text-espresso/70"
                        >
                          <Plus strokeWidth={1} size={14} />
                        </button>
                      </div>
                    </div>
                    
                    <button 
                      onClick={() => removeItem(item.id)}
                      className="text-[10px] uppercase tracking-[0.2em] border-b border-espresso/40 pb-0.5 text-espresso/60 hover:text-cognac hover:border-cognac transition-colors"
                    >
                      {t('cart.remove', 'Retirer')}
                    </button>
                  </div>
                </div>
              </div>
            ))
          )}
        </div>

        {/* Footer */}
        {items.length > 0 && (
          <div className="p-6 md:p-8 bg-cream">
            <div className="flex justify-between items-end mb-8 border-t border-espresso/10 pt-6">
              <span className="text-xs uppercase tracking-[0.2em] text-espresso/60">{t('cart.total', 'Sous-total')}</span>
              <span className="font-sans text-xl tracking-wide text-espresso font-medium">{formatPrice(totalPrice())}</span>
            </div>
            
            <button
              onClick={handleCheckout}
              className="w-full bg-espresso text-cream py-4 md:py-5 text-xs font-medium uppercase tracking-[0.25em] hover:bg-cognac transition-colors shadow-xl"
            >
              {t('cart.checkout', 'Finaliser la commande')}
            </button>
            <p className="text-[10px] text-espresso/50 text-center mt-6 tracking-wide">
              Taxes incluses. Les frais de livraison sont calculés à l'étape suivante.
            </p>
          </div>
        )}
        </div>
      </div>
    </>
  );
}
