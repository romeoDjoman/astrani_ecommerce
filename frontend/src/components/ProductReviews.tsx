import { useState } from "react";
import { useQuery, useMutation, useQueryClient } from "@tanstack/react-query";
import { apiFetch } from "@/lib/api";
import { Star } from "lucide-react";
import { useAuthStore } from "@/store/auth";

interface Review {
  id: number;
  rating: number;
  comment: string;
  created_at: string;
  user?: {
    firstname: string;
    lastname: string;
  };
}

interface ReviewsResponse {
  reviews: Review[];
  average_rating: number | null;
  total_reviews: number;
}

export function ProductReviews({ articleId }: { articleId: string | number }) {
  const [rating, setRating] = useState(5);
  const [comment, setComment] = useState("");
  const [error, setError] = useState("");
  const [success, setSuccess] = useState("");
  const queryClient = useQueryClient();
  const { user } = useAuthStore();

  const { data, isLoading } = useQuery<ReviewsResponse>({
    queryKey: ["reviews", articleId],
    queryFn: async () => {
      const res = await apiFetch(`/articles/${articleId}/reviews`);
      if (!res.ok) throw new Error("Failed to fetch reviews");
      return res.json();
    },
  });

  const mutation = useMutation({
    mutationFn: async () => {
      const res = await apiFetch(`/articles/${articleId}/reviews`, {
        method: "POST",
        body: JSON.stringify({ rating, comment }),
      });
      const data = await res.json();
      if (!res.ok) throw new Error(data.message || "Failed to submit review");
      return data;
    },
    onSuccess: (data) => {
      setSuccess(data.message);
      setComment("");
      setRating(5);
      setError("");
      // queryClient.invalidateQueries({ queryKey: ["reviews", articleId] }); // Usually wait for moderation
    },
    onError: (err: any) => {
      setError(err.message);
      setSuccess("");
    },
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    mutation.mutate();
  };

  if (isLoading) return <div className="py-8">Chargement des avis...</div>;

  return (
    <div className="py-12 border-t border-border">
      <h3 className="font-serif text-3xl mb-8">Avis Clients {data?.total_reviews ? `(${data.total_reviews})` : ""}</h3>
      
      {data?.average_rating && (
        <div className="flex items-center gap-2 mb-8">
          <div className="flex">
            {[1, 2, 3, 4, 5].map((i) => (
              <Star
                key={i}
                size={20}
                className={i <= Math.round(data.average_rating!) ? "fill-accent text-accent" : "text-muted-foreground"}
              />
            ))}
          </div>
          <span className="text-lg font-serif">{data.average_rating} / 5</span>
        </div>
      )}

      <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
        <div className="space-y-8">
          {data?.reviews?.length === 0 ? (
            <p className="text-muted-foreground">Aucun avis pour le moment.</p>
          ) : (
            data?.reviews?.map((r) => (
              <div key={r.id} className="border-b border-border pb-6">
                <div className="flex items-center gap-2 mb-2">
                  <div className="flex">
                    {[1, 2, 3, 4, 5].map((i) => (
                      <Star
                        key={i}
                        size={14}
                        className={i <= r.rating ? "fill-accent text-accent" : "text-muted-foreground"}
                      />
                    ))}
                  </div>
                  <span className="font-medium text-sm">
                    {r.user ? `${r.user.firstname} ${r.user.lastname.charAt(0)}.` : "Anonyme"}
                  </span>
                  <span className="text-xs text-muted-foreground ml-auto">
                    {new Date(r.created_at).toLocaleDateString("fr-FR")}
                  </span>
                </div>
                {r.comment && <p className="text-sm leading-relaxed">{r.comment}</p>}
              </div>
            ))
          )}
        </div>

        <div>
          <h4 className="font-serif text-xl mb-4">Laisser un avis</h4>
          {!user ? (
            <p className="text-sm text-muted-foreground">
              Veuillez vous <a href="/login" className="underline">connecter</a> pour laisser un avis.
            </p>
          ) : (
            <form onSubmit={handleSubmit} className="space-y-4">
              {error && <p className="text-red-500 text-sm">{error}</p>}
              {success && <p className="text-green-600 text-sm">{success}</p>}
              
              <div>
                <label className="block text-[11px] uppercase tracking-[0.2em] mb-2">Note</label>
                <div className="flex gap-1">
                  {[1, 2, 3, 4, 5].map((i) => (
                    <button
                      type="button"
                      key={i}
                      onClick={() => setRating(i)}
                      className="focus:outline-none"
                    >
                      <Star
                        size={24}
                        className={i <= rating ? "fill-accent text-accent" : "text-muted-foreground"}
                      />
                    </button>
                  ))}
                </div>
              </div>
              
              <div>
                <label className="block text-[11px] uppercase tracking-[0.2em] mb-2">Commentaire (optionnel)</label>
                <textarea
                  value={comment}
                  onChange={(e) => setComment(e.target.value)}
                  className="w-full border border-border p-3 text-sm focus:outline-none focus:border-accent bg-transparent min-h-[100px]"
                  placeholder="Partagez votre expérience avec ce modèle..."
                />
              </div>

              <button
                type="submit"
                disabled={mutation.isPending}
                className="bg-primary text-primary-foreground text-xs uppercase tracking-[0.2em] py-3 px-6 hover:bg-[#4A3320] transition-colors disabled:opacity-50"
              >
                {mutation.isPending ? "Envoi..." : "Soumettre"}
              </button>
            </form>
          )}
        </div>
      </div>
    </div>
  );
}
