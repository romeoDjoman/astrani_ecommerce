import { useState, useEffect } from "react";
import { X } from "lucide-react";
import { apiFetch } from "@/lib/api";

interface SizeGuideData {
  name: string;
  description: string;
  guide_data: Record<string, string | number>[];
}

export function SizeGuideModal({ 
  categoryId, 
  isOpen, 
  onClose 
}: { 
  categoryId?: number | null; 
  isOpen: boolean; 
  onClose: () => void;
}) {
  const [data, setData] = useState<SizeGuideData | null>(null);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    if (!isOpen) return;

    const fetchGuide = async () => {
      setLoading(true);
      setError("");
      try {
        const url = categoryId ? `/size-guides/category/${categoryId}` : `/size-guides/category/0`;
        const res = await apiFetch(url);
        if (!res.ok) {
          throw new Error("Guide introuvable");
        }
        const json = await res.json();
        setData(json);
      } catch (err: any) {
        setError(err.message || "Erreur lors du chargement du guide des tailles.");
      } finally {
        setLoading(false);
      }
    };

    fetchGuide();
  }, [isOpen, categoryId]);

  if (!isOpen) return null;

  return (
    <div className="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-sm animate-in fade-in p-4">
      <div className="bg-cream text-espresso max-w-2xl w-full p-8 relative shadow-2xl overflow-y-auto max-h-[90vh] rounded-none border border-espresso/10">
        <button 
          onClick={onClose}
          className="absolute top-4 right-4 p-2 hover:bg-espresso/5 rounded-none transition-colors text-espresso"
        >
          <X size={24} />
        </button>

        <h2 className="font-serif text-3xl mb-4 text-espresso">
          {data?.name || "Guide des tailles"}
        </h2>

        {loading ? (
          <div className="py-12 text-center text-[10px] uppercase tracking-widest text-espresso/60">Chargement...</div>
        ) : error ? (
          <div className="py-12 text-center text-red-800 text-xs tracking-widest uppercase">{error}</div>
        ) : data ? (
          <div>
            <p className="text-[10px] uppercase tracking-widest text-espresso/60 mb-8 leading-relaxed">
              {data.description || "Trouvez la pointure idéale grâce à notre guide des mesures."}
            </p>

            {data.guide_data && data.guide_data.length > 0 ? (
              <div className="overflow-x-auto">
                <table className="w-full text-left border-collapse">
                  <thead>
                    <tr>
                      {Object.keys(data.guide_data[0]).map((key) => (
                        <th key={key} className="border-b border-espresso/20 py-3 px-4 text-[10px] uppercase tracking-[0.2em] text-espresso/60 font-medium">
                          {key}
                        </th>
                      ))}
                    </tr>
                  </thead>
                  <tbody>
                    {data.guide_data.map((row, idx) => (
                      <tr key={idx} className="hover:bg-espresso/5 transition-colors">
                        {Object.values(row).map((val, colIdx) => (
                          <td key={colIdx} className="border-b border-espresso/10 py-4 px-4 text-xs font-medium text-espresso">
                            {val}
                          </td>
                        ))}
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            ) : (
              <p className="text-espresso/60 text-xs">Aucune donnée disponible.</p>
            )}

            <div className="mt-8 pt-8 border-t border-espresso/20">
              <h4 className="font-serif text-xl mb-4 text-espresso">Comment mesurer ?</h4>
              <ol className="list-decimal list-inside space-y-4 text-[11px] uppercase tracking-widest text-espresso/70 leading-relaxed">
                <li>Placez votre pied nu sur une feuille de papier vierge.</li>
                <li>Tracez un trait au niveau de votre talon et un autre au bout de votre orteil le plus long.</li>
                <li>Mesurez la distance entre les deux traits en centimètres.</li>
                <li>Référez-vous au tableau ci-dessus pour trouver votre pointure ASTRANI.</li>
              </ol>
            </div>
          </div>
        ) : null}
      </div>
    </div>
  );
}
