import { createFileRoute, Link } from "@tanstack/react-router";
import { useState, useEffect } from "react";
import { SiteNav } from "@/components/site-nav";
import { Package, Clock, CheckCircle } from "lucide-react";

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
      const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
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
      const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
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
      const API_URL = import.meta.env.VITE_API_URL || "http://localhost:8000/api";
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
    <div className="min-h-screen bg-background flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-32 pb-24 px-6 md:px-10">
        <div className="w-full max-w-lg bg-secondary/30 p-10 md:p-14">
          <h1 className="text-3xl md:text-4xl font-serif text-center mb-10">Suivre ma commande</h1>
          
          {!orderData ? (
            <form onSubmit={handleSubmit} className="flex flex-col gap-8">
              {error && <div className="bg-red-50 text-red-500 p-4 mb-2 text-sm text-center">{error}</div>}
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Numéro de suivi</label>
                <input
                  type="text"
                  required
                  placeholder="Ex: ASTR-1A2B3C4D"
                  className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full placeholder:text-muted-foreground/30"
                  value={orderId}
                  onChange={(e) => setOrderId(e.target.value)}
                />
              </div>
              <div className="flex flex-col gap-2">
                <label className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground">Adresse e-mail</label>
                <input
                  type="email"
                  required
                  placeholder="L'e-mail utilisé lors de l'achat"
                  className="border-b border-border bg-transparent py-2 focus:outline-none focus:border-foreground transition-colors w-full placeholder:text-muted-foreground/30"
                  value={email}
                  onChange={(e) => setEmail(e.target.value)}
                />
              </div>
              <button
                type="submit"
                disabled={loading}
                className="mt-4 bg-primary text-primary-foreground py-4 text-xs uppercase tracking-[0.3em] hover:bg-[#4A3320] transition-colors disabled:opacity-50 w-full"
              >
                {loading ? "Recherche en cours..." : "Suivre la livraison"}
              </button>
            </form>
          ) : (
            <div className="space-y-12">
              <div className="text-center">
                <p className="text-[10px] text-muted-foreground uppercase tracking-[0.2em] mb-4">Statut actuel</p>
                <div className="flex flex-col items-center justify-center gap-4">
                  {getStatusIcon(orderData.order_status)}
                  <h2 className="text-2xl font-serif">{getStatusText(orderData.order_status)}</h2>
                </div>
              </div>

              <div className="border-t border-border pt-8">
                <h3 className="text-[10px] uppercase tracking-[0.2em] text-muted-foreground mb-6 text-center">Historique de livraison</h3>
                <div className="space-y-6">
                  {orderData.status_histories && orderData.status_histories.length > 0 ? (
                    orderData.status_histories.map((history: any) => (
                      <div key={history.id} className="flex gap-6 items-start">
                        <div className="mt-1.5"><div className="w-1.5 h-1.5 rounded-full bg-accent"></div></div>
                        <div>
                          <p className="text-sm font-medium uppercase tracking-widest">{getStatusText(history.status)}</p>
                          <p className="text-xs text-muted-foreground tracking-widest mt-1">
                            {new Date(history.created_at).toLocaleString('fr-FR')}
                          </p>
                        </div>
                      </div>
                    ))
                  ) : (
                    <p className="text-sm text-center text-muted-foreground tracking-widest">Aucun historique disponible pour le moment.</p>
                  )}
                </div>
              </div>

              <div className="flex flex-col gap-3 pt-4 border-t border-border">
                <button
                  onClick={handleDownloadInvoice}
                  className="w-full bg-black text-white py-4 text-xs uppercase tracking-[0.2em] hover:bg-gray-800 transition-colors"
                >
                  Télécharger la facture PDF
                </button>
                <button
                  onClick={handleEmailInvoice}
                  disabled={sendingEmail}
                  className="w-full bg-secondary/80 text-foreground py-4 text-xs uppercase tracking-[0.2em] hover:bg-secondary transition-colors disabled:opacity-50"
                >
                  {sendingEmail ? "Envoi en cours..." : "Recevoir la facture par e-mail"}
                </button>
              </div>

              <button
                onClick={() => setOrderData(null)}
                className="w-full bg-transparent border border-border text-foreground py-4 text-xs uppercase tracking-[0.2em] hover:border-foreground transition-colors"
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
