import { createFileRoute, Link } from '@tanstack/react-router'
import { useEffect, useState } from 'react'
import { SiteNav } from '@/components/site-nav'
import { useAuthStore } from '@/store/auth'
import { API_URL } from '../lib/api'
import { Mail, CheckCircle2, AlertCircle, RefreshCw, ArrowRight } from 'lucide-react'

export const Route = createFileRoute('/verify-email-notice')({
  component: VerifyEmailNotice,
})

function VerifyEmailNotice() {
  const search = Route.useSearch<{ email?: string; redirect?: string }>()
  const currentUser = useAuthStore((state) => state.user)
  const token = useAuthStore((state) => state.token)

  const emailToVerify = search.email || currentUser?.email || ''

  const [loading, setLoading] = useState(false)
  const [successMessage, setSuccessMessage] = useState('')
  const [errorMessage, setErrorMessage] = useState('')
  const [countdown, setCountdown] = useState(0)

  useEffect(() => {
    document.title = "Astrani | Activez votre compte"
  }, [])

  useEffect(() => {
    if (countdown > 0) {
      const timer = setTimeout(() => setCountdown((prev) => prev - 1), 1000)
      return () => clearTimeout(timer)
    }
  }, [countdown])

  const handleResend = async () => {
    if (countdown > 0 || loading) return

    setLoading(true)
    setSuccessMessage('')
    setErrorMessage('')

    try {
      const headers: Record<string, string> = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      }
      if (token) {
        headers['Authorization'] = `Bearer ${token}`
      }

      const res = await fetch(`${API_URL}/email/verification-notification`, {
        method: 'POST',
        headers,
        body: JSON.stringify({ email: emailToVerify }),
      })

      const data = await res.json()

      if (!res.ok) {
        throw new Error(data.message || "Impossible d'envoyer l'email pour le moment.")
      }

      setSuccessMessage(data.message || "Un nouvel email de vérification vous a été envoyé.")
      setCountdown(60) // 60s cooldown
    } catch (err: any) {
      setErrorMessage(err.message || "Une erreur est survenue lors de l'envoi.")
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-cream flex flex-col text-espresso">
      <SiteNav />
      <main className="flex-grow flex items-center justify-center pt-28 pb-20 px-4 sm:px-6">
        <div className="w-full max-w-lg bg-cream p-8 sm:p-12 border border-espresso/15 shadow-sm text-center">
          
          {/* Badge Icon */}
          <div className="w-16 h-16 mx-auto mb-6 rounded-full bg-espresso/5 border border-espresso/15 flex items-center justify-center text-espresso">
            <Mail size={28} strokeWidth={1.5} className="text-cognac" />
          </div>

          <p className="text-[10px] uppercase tracking-[0.35em] text-cognac font-medium mb-3">
            Inscription réussie
          </p>

          <h1 className="text-2xl sm:text-3xl font-serif text-espresso mb-4">
            Consultez votre boîte de réception
          </h1>

          <p className="text-xs sm:text-sm text-espresso/80 leading-relaxed mb-6 font-light">
            Votre compte a été créé avec succès. Pour l'activer et sécuriser votre accès, un email contenant un lien de confirmation vient de vous être envoyé
            {emailToVerify ? (
              <> à l'adresse : <br /><strong className="text-espresso font-medium break-all">{emailToVerify}</strong></>
            ) : (
              "."
            )}
          </p>

          {/* Feedback Alerts */}
          {successMessage && (
            <div className="bg-emerald-50/80 border border-emerald-300 text-emerald-800 p-3.5 mb-6 text-xs flex items-center gap-2.5 text-left">
              <CheckCircle2 size={16} className="text-emerald-600 flex-shrink-0" />
              <span>{successMessage}</span>
            </div>
          )}

          {errorMessage && (
            <div className="bg-red-50/80 border border-red-300 text-red-800 p-3.5 mb-6 text-xs flex items-center gap-2.5 text-left">
              <AlertCircle size={16} className="text-red-600 flex-shrink-0" />
              <span>{errorMessage}</span>
            </div>
          )}

          <div className="bg-espresso/5 border border-espresso/10 p-4 mb-8 text-[11px] text-espresso/70 leading-relaxed text-left">
            <p className="font-medium text-espresso mb-1">Important :</p>
            <p>Le lien d'activation est sécurisé et valable <strong>60 minutes</strong>. Si vous ne recevez rien d'ici 2 minutes, vérifiez votre dossier de <em>courriers indésirables (spams)</em>.</p>
          </div>

          {/* Actions */}
          <div className="flex flex-col gap-3">
            <button
              onClick={handleResend}
              disabled={countdown > 0 || loading}
              className="w-full bg-espresso text-cream py-3.5 px-6 text-[10px] uppercase tracking-[0.25em] font-medium hover:bg-cognac transition-colors disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2 rounded-none"
            >
              {loading ? (
                <>
                  <RefreshCw size={14} className="animate-spin" />
                  <span>Envoi en cours...</span>
                </>
              ) : countdown > 0 ? (
                <span>Renvoyer dans {countdown}s</span>
              ) : (
                <>
                  <RefreshCw size={14} />
                  <span>Renvoyer l'email de vérification</span>
                </>
              )}
            </button>

            <Link
              to="/login"
              className="w-full border border-espresso/30 text-espresso py-3.5 px-6 text-[10px] uppercase tracking-[0.25em] font-medium hover:bg-espresso/5 transition-colors flex items-center justify-center gap-2 rounded-none"
            >
              <span>Accéder à la connexion</span>
              <ArrowRight size={14} />
            </Link>
          </div>

          <div className="mt-8 pt-6 border-t border-espresso/10 text-[11px] text-espresso/50">
            Une question ? Contactez notre conciergerie à{" "}
            <a href="mailto:contact@group-astrani.com" className="text-espresso underline">contact@group-astrani.com</a>
          </div>

        </div>
      </main>
    </div>
  )
}
