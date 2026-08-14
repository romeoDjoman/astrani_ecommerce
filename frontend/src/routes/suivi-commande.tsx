import { createFileRoute, Link } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { SiteNav } from "@/components/site-nav";
import { Package, Clock, CheckCircle } from "lucide-react";
import { API_URL } from '../lib/api';


export const Route = createFileRoute("/suivi-commande")({
  component: SuiviCommande,
});

function SuiviCommande() {
  useEffect(() => {
    document.title = "Astrani | Suivre ma commande";
  }, []);

  const [orderId, setOrderId] = useState("");
  const [email, setEmail] = useState("");
  const [error, setError] = useState("");
  const [loading, setLoading] = useState(false);
  const [orderData, setOrderData] = useState<any>(null);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError("");
    setOrderData(null);
    setLoading(true);

    try {
      const res = await fetch(`${API_URL}/track-order`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify({ order_id: orderId, email }),
      });
      const data = await res.json();

      if (!res.ok) {
        throw new Error(data.message || data.error || "Erreur lors de la recherche de la commande.");
      }

      setOrderData(data.order);
    } catch (err: any) {
      setError(err.message);
    } finally {
      setLoading(false);
    }
  };

  const getStatusIcon = (status: string) => {
    switch (status) {
      case 'completed': return <CheckCircle className="text-green-600 w-6 h-6" />;
      case 'shipped': return <Package className="text-blue-600 w-6 h-6" />;
      default: return <Clock className="text-orange-500 w-6 h-6" />;
    }
  };

  const getStatusText = (status: string) => {
    switch (status) {
      case 'pending': return "En attente";
      case 'processing': return "En préparation";
      case 'shipped': return "Expédiée";
      case 'completed': return "Livrée";
      case 'cancelled': return "Annulée";
      default: return status;
    }
  };

  const [sendingEmail, setSendingEmail] = useState(false);

  const handleDownloadInvoice = async () => {
    try {
      const params = new URLSearchParams({ order_id: orderId, email });
      const res = await fetch(`${API_URL}/track-order/invoice?${params}`);
      
      if (!res.ok) throw new Error("Erreur lors du téléchargement");
      
      const blob = await res.blob();
      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `Facture_${orderData.tracking_number || orderData.id}.pdf`;
      document.body.appendChild(a);
      a.click();
      window.URL.revokeObjectURL(url);
      document.body.removeChild(a);
    } catch (err) {
      alert("Impossible de télécharger la facture.");
    }
  };

  const handleEmailInvoice = async () => {
    try {
      setSendingEmail(true);
      const res = await fetch(`${API_URL}/track-order/email-invoice`, {
        method: "POST",
        headers: { "Content-Type": "application/json", "Accept": "application/json" },
        body: JSON.stringify({ order_id: orderId, email }),
      });
      const data = await res.json();
      
      if (!res.ok) throw new Error(data.message || "Erreur d'envoi");
      alert("La facture a bien été envoyée à votre adresse email.");
    } catch (err: any) {
      alert(err.message || "Impossible d'envoyer la facture.");
    } finally {
      setSendingEmail(false);
    }
  };

  return (
    <div className="min-h-screen bg-cream flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-lg bg-bone p-10 md:p-14 border border-espresso/10">
          <h1 className="text-3xl md:text-4xl font-serif text-center mb-10 text-espresso">Suivre ma commande</h1>
          
          {!orderData ? (
            <form onSubmit={handleSubmit} className="flex flex-col gap-8">
              {error && <div className="bg-red-50/50 text-red-500 border border-red-200 p-4 mb-2 text-sm text-center">{error}</div>}
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Numéro de suivi</label>
                <input
                  type="text"
                  required
                  placeholder="Ex: ASTR-1A2B3C4D"
                  className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso placeholder:text-espresso/30 rounded-none"
                  value={orderId}
                  onChange={(e) => setOrderId(e.target.value)}
                />
              </div>
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-espresso/60">Adresse e-mail</label>
                <input
                  type="email"
                  required
                  placeholder="L'e-mail utilisé lors de l'achat"
                  className="border-b border-espresso/20 bg-transparent py-2 focus:outline-none focus:border-espresso transition-colors w-full text-espresso placeholder:text-espresso/30 rounded-none"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                />
              </div>
              <button
                type="submit"
                disabled={loading}
                className="mt-4 bg-espresso text-cream py-4 text-xs font-medium uppercase tracking-[0.3em] hover:bg-cognac transition-colors disabled:opacity-50 w-full rounded-none"
              >
                {loading ? "Recherche en cours..." : "Suivre la livraison"}
              </button>
            </form>
          ) : (
            <div className="space-y-12">
              <div className="text-center">
                <p className="text-[10px] text-espresso/60 uppercase tracking-[0.2em] mb-4">Statut actuel</p>
                <div className="flex flex-col items-center justify-center gap-4 text-espresso">
                  {getStatusIcon(orderData.order_status)}
                  <h2 className="text-2xl font-serif">{getStatusText(orderData.order_status)}</h2>
                </div>
              </div>

              <div className="border-t border-espresso/10 pt-8">
                <h3 className="text-[10px] uppercase tracking-[0.2em] text-espresso/60 mb-6 text-center">Historique de livraison</h3>
                <div className="space-y-6">
                  {orderData.status_histories && orderData.status_histories.length > 0 ? (
                    orderData.status_histories.map((history: any) => (
                      <div key={history.id} className="flex gap-6 items-start text-espresso">
                        <div className="mt-1.5"><div className="w-1.5 h-1.5 rounded-none bg-cognac"></div></div>
                        <div>
                          <p className="text-sm font-medium uppercase tracking-widest">{getStatusText(history.status)}</p>
                          <p className="text-xs text-espresso/60 tracking-widest mt-1">
                            {new Date(history.created_at).toLocaleString('fr-FR')}
                          </p>
                        </div>
                      </div>
                    ))
                  ) : (
                    <p className="text-sm text-center text-espresso/60 tracking-widest">Aucun historique disponible pour le moment.</p>
                  )}
                </div>
              </div>

              <div className="flex flex-col gap-3 pt-4 border-t border-espresso/10">
                <button
                  onClick={handleDownloadInvoice}
                  className="w-full bg-espresso text-cream py-4 text-xs font-medium uppercase tracking-[0.2em] hover:bg-cognac transition-colors rounded-none"
                >
                  Télécharger la facture PDF
                </button>
                <button
                  onClick={handleEmailInvoice}
                  disabled={sendingEmail}
                  className="w-full bg-transparent border border-espresso/20 text-espresso py-4 text-xs font-medium uppercase tracking-[0.2em] hover:border-espresso hover:bg-espresso/5 transition-colors disabled:opacity-50 rounded-none"
                >
                  {sendingEmail ? "Envoi en cours..." : "Recevoir la facture par e-mail"}
                </button>
              </div>

              <button
                onClick={() => setOrderData(null)}
                className="w-full bg-transparent text-espresso/60 py-4 text-xs font-medium uppercase tracking-[0.2em] hover:text-espresso transition-colors rounded-none"
              >
                Chercher une autre commande
              </button>
            </div>
          )}
        </div>
      </main>
    </div>
  );
}
