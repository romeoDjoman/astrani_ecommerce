import { createFileRoute, Link, useNavigate } from '@tanstack/react-router'
import { useEffect, useState } from 'react'
import { SiteNav } from '@/components/site-nav'
import { Loader2, CheckCircle, XCircle } from 'lucide-react'

export const Route = createFileRoute('/verify-email')({
  component: VerifyEmail,
})

function VerifyEmail() {
  const search = Route.useSearch<{ token?: string }>()
  const navigate = useNavigate()
  const [status, setStatus] = useState<'loading' | 'success' | 'error'>('loading')
  const [message, setMessage] = useState('')

  useEffect(() => {
    document.title = "Astrani | Vérification de l'adresse email";
  }, []);

  useEffect(() => {
    const verify = async () => {
      if (!search.token) {
        setStatus('error')
        setMessage('Lien de vérification invalide ou manquant.')
        return
      }

      try {
        const res = await fetch(search.token, {
          method: 'GET',
          headers: {
            'Accept': 'application/json'
          }
        })
        
        const data = await res.json()

        if (res.ok) {
          setStatus('success')
          setMessage(data.message || 'Votre e-mail a été vérifié avec succès.')
        } else {
          setStatus('error')
          setMessage(data.message || 'La vérification a échoué.')
        }
      } catch (err) {
        setStatus('error')
        setMessage('Une erreur est survenue lors de la vérification.')
      }
    }

    verify()
  }, [search.token])

  return (
    <div className="min-h-screen bg-cream flex flex-col text-espresso">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center p-4">
        <div className="w-full max-w-md bg-background/50 p-8 md:p-12 border border-espresso/10 text-center rounded-none shadow-none">
          
          {status === 'loading' && (
            <div className="flex flex-col items-center">
              <Loader2 className="w-12 h-12 animate-spin text-espresso mb-8" />
              <h1 className="text-xl font-serif mb-4 text-espresso">Vérification en cours...</h1>
              <p className="text-[10px] uppercase tracking-[0.2em] text-espresso/60 leading-relaxed">Veuillez patienter pendant que nous validons votre e-mail.</p>
            </div>
          )}

          {status === 'success' && (
            <div className="flex flex-col items-center">
              <CheckCircle className="w-12 h-12 text-espresso mb-8" />
              <h1 className="text-2xl font-serif mb-4 text-espresso">E-mail vérifié !</h1>
              <p className="text-[10px] uppercase tracking-[0.2em] text-espresso/60 mb-10 leading-relaxed">{message}</p>
              <Link
                to="/login"
                className="bg-espresso text-cream py-4 px-8 text-[10px] uppercase tracking-[0.3em] font-medium hover:bg-cognac transition-colors inline-block w-full rounded-none"
              >
                Se connecter
              </Link>
            </div>
          )}

          {status === 'error' && (
            <div className="flex flex-col items-center">
              <XCircle className="w-12 h-12 text-red-700 mb-8" />
              <h1 className="text-2xl font-serif mb-4 text-espresso">Échec de la vérification</h1>
              <p className="text-[10px] uppercase tracking-[0.2em] text-espresso/60 mb-10 leading-relaxed">{message}</p>
              <Link
                to="/login"
                className="bg-transparent border border-espresso text-espresso py-4 px-8 text-[10px] font-medium uppercase tracking-[0.3em] hover:bg-espresso/5 transition-colors inline-block w-full rounded-none"
              >
                Retour à la connexion
              </Link>
            </div>
          )}

        </div>
      </main>
    </div>
  )
}
