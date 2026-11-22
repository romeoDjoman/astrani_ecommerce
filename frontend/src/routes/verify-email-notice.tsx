import { createFileRoute, Link } from '@tanstack/react-router'
import { useEffect } from 'react'
import { SiteNav } from '@/components/site-nav'

export const Route = createFileRoute('/verify-email-notice')({
  component: VerifyEmailNotice,
})

function VerifyEmailNotice() {
  useEffect(() => {
    document.title = "Astrani | Vérifiez votre email";
  }, []);
  return (
    <div className="min-h-screen bg-cream flex flex-col text-espresso">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center p-4">
        <div className="w-full max-w-md bg-background/50 p-8 md:p-12 border border-espresso/10 text-center rounded-none shadow-none">
          <svg className="w-12 h-12 text-espresso mx-auto mb-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path strokeLinecap="square" strokeLinejoin="miter" strokeWidth={1} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          <h1 className="text-2xl font-serif mb-6 text-espresso">Vérifiez votre e-mail</h1>
          <p className="text-espresso/60 mb-6 text-xs tracking-widest leading-relaxed">
            Nous vous avons envoyé un e-mail avec un lien de confirmation. 
            Veuillez cliquer sur ce lien pour activer votre compte.
          </p>
          <p className="text-[10px] text-espresso/40 mb-10 uppercase tracking-[0.2em]">
            Si vous ne le trouvez pas, vérifiez vos courriers indésirables (spams).
          </p>
          <Link
            to="/login"
            className="inline-block bg-espresso text-cream px-8 py-4 text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-cognac transition-colors w-full rounded-none"
          >
            Aller à la connexion
          </Link>
        </div>
      </main>
    </div>
  )
}
