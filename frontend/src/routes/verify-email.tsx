import { createFileRoute, Link, useNavigate } from '@tanstack/react-router'
import { useEffect, useState } from 'react'
import SiteNav from '@/components/layout/SiteNav'
import { Loader2, CheckCircle, XCircle } from 'lucide-react'

export const Route = createFileRoute('/verify-email')({
  component: VerifyEmail,
})

function VerifyEmail() {
  const search = Route.useSearch<{ url?: string }>()
  const navigate = useNavigate()
  const [status, setStatus] = useState<'loading' | 'success' | 'error'>('loading')
  const [message, setMessage] = useState('')

  useEffect(() => {
    const verify = async () => {
      if (!search.url) {
        setStatus('error')
        setMessage('Lien de vérification invalide ou manquant.')
        return
      }

      try {
        const res = await fetch(search.url, {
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
  }, [search.url])

  return (
    <div className="min-h-screen bg-background flex flex-col">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center p-4">
        <div className="w-full max-w-md bg-white p-8 rounded-xl shadow-sm border border-border/40 text-center">
          
          {status === 'loading' && (
            <div className="flex flex-col items-center">
              <Loader2 className="w-12 h-12 animate-spin text-primary mb-4" />
              <h1 className="text-xl font-serif mb-2">Vérification en cours...</h1>
              <p className="text-muted-foreground">Veuillez patienter pendant que nous validons votre e-mail.</p>
            </div>
          )}

          {status === 'success' && (
            <div className="flex flex-col items-center">
              <CheckCircle className="w-16 h-16 text-green-500 mb-4" />
              <h1 className="text-2xl font-serif mb-4 text-gray-900">E-mail vérifié !</h1>
              <p className="text-muted-foreground mb-8">{message}</p>
              <Link
                to="/login"
                className="bg-primary text-primary-foreground px-8 py-2 rounded-md hover:bg-primary/90 transition-colors font-medium"
              >
                Se connecter
              </Link>
            </div>
          )}

          {status === 'error' && (
            <div className="flex flex-col items-center">
              <XCircle className="w-16 h-16 text-red-500 mb-4" />
              <h1 className="text-2xl font-serif mb-4 text-gray-900">Échec de la vérification</h1>
              <p className="text-muted-foreground mb-8">{message}</p>
              <Link
                to="/login"
                className="bg-gray-200 text-gray-800 px-8 py-2 rounded-md hover:bg-gray-300 transition-colors font-medium"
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
