import { useState } from "react";
import { useQuery, useMutation, useQueryClient } from "@tanstack/react-query";
import { apiFetch } from "@/lib/api";
import { Star } from "lucide-react";
import { useAuthStore } from "@/store/auth";
import { useTranslation } from "react-i18next";
import { useConfigStore } from "@/store/config";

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
  const { t } = useTranslation();
  const { language } = useConfigStore();
  const [rating, setRating] = useState(5);
  const [comment, setComment] = useState("");
  const [error, setError] = useState("");
  const [success, setSuccess] = useState("");
  const queryClient = useQueryClient();
  const { user } = useAuthStore();

  const { data, isLoading } = useQuery<ReviewsResponse>({
    queryKey: ["reviews", articleId, language],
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

  if (isLoading) return <div className="py-8">{t('reviews.loading', 'Chargement des avis...')}</div>;

  return (
    <div className="py-12 border-t border-espresso/10">
      <h3 className="font-serif text-3xl mb-8 text-espresso">{t('reviews.title', 'Avis Clients')} {data?.total_reviews ? `(${data.total_reviews})` : ""}</h3>
      
      {data?.average_rating && (
        <div className="flex items-center gap-2 mb-8">
          <div className="flex">
            {[1, 2, 3, 4, 5].map((i) => (
              <Star
                key={i}
                size={20}
                className={i <= Math.round(data.average_rating!) ? "fill-cognac text-cognac" : "text-espresso/20"}
              />
            ))}
          </div>
          <span className="text-lg font-serif text-espresso">{data.average_rating} / 5</span>
        </div>
      )}

      <div className="grid grid-cols-1 md:grid-cols-2 gap-12">
        <div className="space-y-8">
          {data?.reviews?.length === 0 ? (
            <p className="text-espresso/60 text-xs uppercase tracking-widest">{t('reviews.no_reviews', 'Aucun avis pour le moment.')}</p>
          ) : (
            data?.reviews?.map((r) => (
              <div key={r.id} className="border-b border-espresso/10 pb-6">
                <div className="flex items-center gap-2 mb-3">
                  <div className="flex">
                    {[1, 2, 3, 4, 5].map((i) => (
                      <Star
                        key={i}
                        size={12}
                        className={i <= r.rating ? "fill-cognac text-cognac" : "text-espresso/20"}
                      />
                    ))}
                  </div>
                  <span className="font-medium text-xs tracking-widest text-espresso uppercase ml-2">
                    {r.user ? `${r.user.firstname} ${r.user.lastname.charAt(0)}.` : t('reviews.anonymous', 'Anonyme')}
                  </span>
                  <span className="text-[10px] text-espresso/40 ml-auto tracking-widest uppercase">
                    {new Date(r.created_at).toLocaleDateString(language === 'en' ? "en-US" : "fr-FR")}
                  </span>
                </div>
                {r.comment && <p className="text-xs leading-relaxed text-espresso/80">{r.comment}</p>}
              </div>
            ))
          )}
        </div>

        <div>
          <h4 className="font-serif text-xl mb-6 text-espresso">{t('reviews.leave_review', 'Laisser un avis')}</h4>
          {!user ? (
            <p className="text-xs text-espresso/60 tracking-widest uppercase">
              {t('reviews.login_required', 'Veuillez vous')}{" "}
              <a href="/login" className="underline hover:text-cognac transition-colors">
                {t('reviews.login_link', 'connecter')}
              </a>{" "}
              {t('reviews.login_suffix', 'pour laisser un avis.')}
            </p>
          ) : (
            <form onSubmit={handleSubmit} className="space-y-6">
              {error && <p className="text-red-800 text-[10px] uppercase tracking-widest">{error}</p>}
              {success && <p className="text-green-800 text-[10px] uppercase tracking-widest">{success}</p>}
              
              <div>
                <label className="block text-[10px] uppercase tracking-[0.2em] mb-2 text-espresso/60">{t('reviews.rating', 'Note')}</label>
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
                        className={i <= rating ? "fill-cognac text-cognac" : "text-espresso/20"}
                      />
                    </button>
                  ))}
                </div>
              </div>
              
              <div>
                <label className="block text-[10px] uppercase tracking-[0.2em] mb-2 text-espresso/60">{t('reviews.comment', 'Votre commentaire')}</label>
                <textarea
                  value={comment}
                  onChange={(e) => setComment(e.target.value)}
                  className="w-full border-b border-espresso/20 p-3 text-sm focus:outline-none focus:border-cognac bg-transparent min-h-[100px] resize-none text-espresso rounded-none"
                  placeholder={t('reviews.comment_placeholder', 'Partagez votre expérience avec ce modèle...')}
                />
              </div>

              <button
                type="submit"
                disabled={mutation.isPending}
                className="bg-espresso text-cream text-[10px] uppercase tracking-[0.3em] font-medium py-4 px-8 hover:bg-cognac transition-colors disabled:opacity-50 rounded-none w-full md:w-auto"
              >
                {mutation.isPending ? t('reviews.submitting', 'Envoi en cours...') : t('reviews.submit', 'Envoyer mon avis')}
              </button>
            </form>
          )}
        </div>
      </div>
    </div>
  );
}
