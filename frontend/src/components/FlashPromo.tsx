import { Link } from "@tanstack/react-router";
import { useQuery } from "@tanstack/react-query";
import { apiFetch } from "@/lib/api";
import { useConfigStore } from "@/store/config";

const fetchPromoSettings = async () => {
  const response = await apiFetch(`/settings/promo`);
  if (!response.ok) {
    throw new Error('Network response was not ok');
  }
  return response.json();
};

export function FlashPromo() {
  const { language } = useConfigStore();
  const { data: promo, isLoading } = useQuery({
    queryKey: ["promoSettings", language],
    queryFn: fetchPromoSettings,
  });

  if (isLoading || !promo || !promo.is_active) {
    return null;
  }

  return (
    <section 
      className="w-full py-4 md:py-5 px-6" 
      style={{ backgroundColor: promo.background_color || '#32231A' }}
    >
      <div className="mx-auto max-w-[1400px] flex flex-col md:flex-row items-center justify-center gap-3 md:gap-8 text-center md:text-left">
        {promo.badge_text && (
          <span className="text-xs uppercase tracking-[0.2em] text-accent font-semibold">
            {promo.badge_text}
          </span>
        )}
        {promo.title && (
          <h2 className="font-serif text-lg md:text-xl text-white/95">
            {promo.title}
          </h2>
        )}
        {promo.button_label && (
          <a 
            href={promo.button_url || "/promotions"} 
            className="shrink-0 bg-transparent border border-white/30 text-white hover:bg-white hover:text-black transition-colors px-6 py-2 text-xs uppercase tracking-[0.2em]"
          >
            {promo.button_label}
          </a>
        )}
      </div>
    </section>
  );
}
