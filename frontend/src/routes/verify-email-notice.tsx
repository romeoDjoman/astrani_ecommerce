import { createFileRoute, Link } from '@tanstack/react-router'
import SiteNav from '@/components/layout/SiteNav'

export const Route = createFileRoute('/verify-email-notice')({
  component: VerifyEmailNotice,
})

function VerifyEmailNotice() {
  return (
    <div className="min-h-screen bg-background flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center p-4">
        <div className="w-full max-w-md bg-white p-8 rounded-xl shadow-sm border border-border/40 text-center">
          <svg className="w-16 h-16 text-primary mx-auto mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
          </svg>
          <h1 className="text-2xl font-serif mb-4">Vérifiez votre e-mail</h1>
          <p className="text-muted-foreground mb-6">
            Nous vous avons envoyé un e-mail avec un lien de confirmation. 
            Veuillez cliquer sur ce lien pour activer votre compte.
          </p>
          <p className="text-sm text-gray-500 mb-8">
            Si vous ne le trouvez pas, vérifiez vos courriers indésirables (spams).
          </p>
          <Link
            to="/login"
            className="inline-block bg-primary text-primary-foreground px-6 py-2 rounded-md hover:bg-primary/90 transition-colors font-medium"
          >
            Aller à la connexion
          </Link>
        </div>
      </main>
    </div>
  )
}
