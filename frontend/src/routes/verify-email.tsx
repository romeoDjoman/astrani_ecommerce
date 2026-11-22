import { createFileRoute, Link, useNavigate } from '@tanstack/react-router'
import { useEffect, useState } from 'react'
import { SiteNav } from '@/components/site-nav'
import { useAuthStore } from '@/store/auth'
import { API_URL } from '../lib/api'
import { Loader2, CheckCircle, AlertTriangle, ArrowRight, RefreshCw, Mail } from 'lucide-react'

export const Route = createFileRoute('/verify-email')({
  component: VerifyEmail,
})

function VerifyEmail() {
  const search = Route.useSearch<{ token?: string }>()
  const navigate = useNavigate()
  const currentUser = useAuthStore((state) => state.user)
  const token = useAuthStore((state) => state.token)
  const setUser = useAuthStore((state) => state.setUser)

  const [status, setStatus] = useState<'loading' | 'success' | 'already_verified' | 'error'>('loading')
  const [message, setMessage] = useState('')
  const [resendEmail, setResendEmail] = useState('')
  const [resendLoading, setResendLoading] = useState(false)
  const [resendSuccess, setResendSuccess] = useState('')
  const [resendError, setResendError] = useState('')
  const [countdown, setCountdown] = useState(0)

  useEffect(() => {
    document.title = "Astrani | Activation du compte"
  }, [])

  useEffect(() => {
    if (countdown > 0) {
      const timer = setTimeout(() => setCountdown((prev) => prev - 1), 1000)
      return () => clearTimeout(timer)
    }
  }, [countdown])

  useEffect(() => {
    const verify = async () => {
      if (!search.token) {
        setStatus('error')
        setMessage('Lien de vérification manquant ou invalide.')
        return
      }

      try {
        const res = await fetch(search.token, {
          method: 'GET',
          headers: {
            'Accept': 'application/json',
          },
        })

        const data = await res.json()

        if (res.ok) {
          if (data.already_verified) {
            setStatus('already_verified')
            setMessage(data.message || 'Votre adresse email est déjà vérifiée.')
          } else {
            setStatus('success')
            setMessage(data.message || 'Votre compte a été activé avec succès.')
            // Update auth store user if current logged in user was verified
            if (currentUser) {
              setUser({ ...currentUser, email_verified_at: new Date().toISOString() })
            }
          }
        } else {
          setStatus('error')
          setMessage(data.message || 'Ce lien de vérification a expiré ou est invalide.')
          if (data.email) {
            setResendEmail(data.email)
          }
        }
      } catch (err: any) {
        setStatus('error')
        setMessage('Une erreur de connexion est survenue lors de la vérification.')
      }
    }

    verify()
  }, [search.token])

  const handleResend = async (e: React.FormEvent) => {
    e.preventDefault()
    if (countdown > 0 || resendLoading || !resendEmail.trim()) return

    setResendLoading(true)
    setResendSuccess('')
    setResendError('')

    try {
      const headers: Record<string, string> = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      }
      if (token) headers['Authorization'] = `Bearer ${token}`

      const res = await fetch(`${API_URL}/email/verification-notification`, {
        method: 'POST',
        headers,
        body: JSON.stringify({ email: resendEmail.trim().toLowerCase() }),
      })

      const data = await res.json()

      if (!res.ok) {
        throw new Error(data.message || "Erreur lors du renvoi de l'email.")
      }

      setResendSuccess(data.message || "Un nouvel email de vérification vous a été envoyé.")
      setCountdown(60)
    } catch (err: any) {
      setResendError(err.message || "Une erreur est survenue lors du renvoi.")
    } finally {
      setResendLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-cream flex flex-col text-espresso">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-28 pb-20 px-4 sm:px-6">
        <div className="w-full max-w-lg bg-cream p-8 sm:p-12 border border-espresso/15 shadow-sm text-center">

          {/* Loading State */}
          {status === 'loading' && (
            <div className="flex flex-col items-center py-6">
              <Loader2 className="w-12 h-12 animate-spin text-cognac mb-6" />
              <p className="text-[10px] uppercase tracking-[0.35em] text-cognac font-medium mb-3">Vérification sécurisée</p>
              <h1 className="text-2xl font-serif mb-4 text-espresso">Validation de votre adresse...</h1>
              <p className="text-xs text-espresso/70 leading-relaxed font-light">Veuillez patienter pendant que nous activons votre compte.</p>
            </div>
          )}

          {/* Success State */}
          {status === 'success' && (
            <div className="flex flex-col items-center">
              <div className="w-16 h-16 mx-auto mb-6 rounded-full bg-emerald-50 border border-emerald-300 flex items-center justify-center">
                <CheckCircle className="w-8 h-8 text-emerald-700" />
              </div>
              <p className="text-[10px] uppercase tracking-[0.35em] text-cognac font-medium mb-3">Compte Confirmé</p>
              <h1 className="text-2xl sm:text-3xl font-serif mb-4 text-espresso">Bienvenue chez Astrani</h1>
              <p className="text-xs sm:text-sm text-espresso/80 leading-relaxed mb-8 font-light max-w-md">
                Votre adresse email a été vérifiée avec succès. Votre compte est désormais pleinement activé et vous pouvez accéder à l'ensemble de notre boutique.
              </p>

              <div className="flex flex-col sm:flex-row gap-3 w-full">
                <Link
                  to="/collection"
                  className="flex-1 bg-espresso text-cream py-4 px-6 text-[10px] uppercase tracking-[0.25em] font-medium hover:bg-cognac transition-colors flex items-center justify-center gap-2 rounded-none"
                >
                  <span>Découvrir la collection</span>
                  <ArrowRight size={14} />
                </Link>

                <Link
                  to="/profile"
                  className="flex-1 border border-espresso/30 text-espresso py-4 px-6 text-[10px] uppercase tracking-[0.25em] font-medium hover:bg-espresso/5 transition-colors flex items-center justify-center rounded-none"
                >
                  <span>Mon Espace Client</span>
                </Link>
              </div>
            </div>
          )}

          {/* Already Verified State */}
          {status === 'already_verified' && (
            <div className="flex flex-col items-center">
              <div className="w-16 h-16 mx-auto mb-6 rounded-full bg-espresso/5 border border-espresso/15 flex items-center justify-center">
                <CheckCircle className="w-8 h-8 text-cognac" />
              </div>
              <p className="text-[10px] uppercase tracking-[0.35em] text-cognac font-medium mb-3">Compte Déjà Actif</p>
              <h1 className="text-2xl sm:text-3xl font-serif mb-4 text-espresso">Adresse déjà vérifiée</h1>
              <p className="text-xs sm:text-sm text-espresso/80 leading-relaxed mb-8 font-light max-w-md">
                Votre adresse email a déjà été validée. Vous pouvez directement vous connecter ou poursuivre vos achats.
              </p>

              <div className="flex flex-col sm:flex-row gap-3 w-full">
                <Link
                  to="/collection"
                  className="flex-1 bg-espresso text-cream py-4 px-6 text-[10px] uppercase tracking-[0.25em] font-medium hover:bg-cognac transition-colors flex items-center justify-center gap-2 rounded-none"
                >
                  <span>Voir la collection</span>
                  <ArrowRight size={14} />
                </Link>

                <Link
                  to="/login"
                  className="flex-1 border border-espresso/30 text-espresso py-4 px-6 text-[10px] uppercase tracking-[0.25em] font-medium hover:bg-espresso/5 transition-colors flex items-center justify-center rounded-none"
                >
                  <span>Se connecter</span>
                </Link>
              </div>
            </div>
          )}

          {/* Error / Expired State */}
          {status === 'error' && (
            <div className="flex flex-col items-center">
              <div className="w-16 h-16 mx-auto mb-6 rounded-full bg-amber-50 border border-amber-300 flex items-center justify-center">
                <AlertTriangle className="w-8 h-8 text-amber-700" />
              </div>
              <p className="text-[10px] uppercase tracking-[0.35em] text-amber-800 font-medium mb-3">Lien Expiré ou Invalide</p>
              <h1 className="text-2xl sm:text-3xl font-serif mb-4 text-espresso">Activation non aboutie</h1>
              <p className="text-xs sm:text-sm text-espresso/80 leading-relaxed mb-6 font-light max-w-md">
                {message || "Pour votre sécurité, les liens d'activation expirent au bout de 60 minutes."}
              </p>

              {resendSuccess && (
                <div className="w-full bg-emerald-50 border border-emerald-300 text-emerald-800 p-3 mb-6 text-xs text-left">
                  {resendSuccess}
                </div>
              )}

              {resendError && (
                <div className="w-full bg-red-50 border border-red-300 text-red-800 p-3 mb-6 text-xs text-left">
                  {resendError}
                </div>
              )}

              {/* Resend form */}
              <form onSubmit={handleResend} className="w-full bg-espresso/5 border border-espresso/10 p-5 mb-6 text-left">
                <label className="block text-[10px] uppercase tracking-[0.2em] text-espresso/70 mb-2 font-medium">
                  Recevoir un nouveau lien d'activation :
                </label>
                <div className="flex flex-col sm:flex-row gap-2">
                  <input
                    type="email"
                    required
                    placeholder="Votre adresse email"
                    value={resendEmail}
                    onChange={(e) => setResendEmail(e.target.value)}
                    className="flex-1 bg-cream border border-espresso/20 px-3.5 py-2.5 text-xs text-espresso focus:outline-none focus:border-espresso rounded-none"
                  />
                  <button
                    type="submit"
                    disabled={countdown > 0 || resendLoading}
                    className="bg-espresso text-cream px-5 py-2.5 text-[10px] uppercase tracking-[0.2em] font-medium hover:bg-cognac transition-colors disabled:opacity-50 flex items-center justify-center gap-2 rounded-none whitespace-nowrap"
                  >
                    {resendLoading ? (
                      <RefreshCw size={12} className="animate-spin" />
                    ) : countdown > 0 ? (
                      <span>Attendre {countdown}s</span>
                    ) : (
                      <span>Renvoyer</span>
                    )}
                  </button>
                </div>
              </form>

              <div className="flex flex-col sm:flex-row gap-3 w-full">
                <Link
                  to="/login"
                  className="flex-1 border border-espresso/30 text-espresso py-3.5 px-6 text-[10px] uppercase tracking-[0.25em] font-medium hover:bg-espresso/5 transition-colors flex items-center justify-center rounded-none"
                >
                  <span>Aller à la connexion</span>
                </Link>
                <Link
                  to="/collection"
                  className="flex-1 bg-espresso/10 text-espresso py-3.5 px-6 text-[10px] uppercase tracking-[0.25em] font-medium hover:bg-espresso/15 transition-colors flex items-center justify-center rounded-none"
                >
                  <span>Visiter la boutique</span>
                </Link>
              </div>
            </div>
          )}

        </div>
      </main>
    </div>
  )
}
