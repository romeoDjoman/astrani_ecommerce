import { createFileRoute, useNavigate } from '@tanstack/react-router'
import { useEffect, useState } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2, CheckCircle2 } from 'lucide-react'
import { API_URL } from '../../lib/api'

export const Route = createFileRoute('/auth/callback')({
  component: AuthCallback,
})

function AuthCallback() {
  const navigate = useNavigate()
  const search = Route.useSearch<{ token?: string; is_new?: string }>()
  const setToken = useAuthStore((state) => state.setToken)
  const setUser = useAuthStore((state) => state.setUser)

  const [message, setMessage] = useState('Connexion en cours...')
  const [isSuccess, setIsSuccess] = useState(false)

  useEffect(() => {
    document.title = "Astrani | Authentification Google"
  }, [])

  useEffect(() => {
    const fetchUser = async () => {
      if (!search.token) {
        navigate({ to: '/login' })
        return
      }

      try {
        const res = await fetch(`${API_URL}/user`, {
          headers: {
            'Authorization': `Bearer ${search.token}`,
            'Accept': 'application/json',
          },
        })

        if (res.ok) {
          const user = await res.json()
          setToken(search.token)
          setUser(user)
          setIsSuccess(true)

          const isNew = search.is_new === '1'
          setMessage(
            isNew
              ? 'Votre compte a été créé avec succès avec Google. Bienvenue sur la plateforme !'
              : 'Connexion Google réussie. Heureux de vous revoir !'
          )

          // Short delay to let the user read the friendly confirmation
          setTimeout(() => {
            if (!user.phone || !user.address || !user.city || !user.postal_code || !user.country) {
              navigate({ to: '/auth/complete-profile' })
            } else {
              navigate({ to: '/' })
            }
          }, 1400)
        } else {
          throw new Error('Impossible de récupérer le profil')
        }
      } catch (err) {
        console.error(err)
        navigate({ to: '/login', search: { error: 'google_login_failed' } })
      }
    }

    fetchUser()
  }, [search.token, search.is_new, navigate, setToken, setUser])

  return (
    <div className="min-h-screen bg-cream flex flex-col items-center justify-center p-6 text-center">
      <div className="w-full max-w-md bg-cream border border-espresso/15 p-8 sm:p-12 shadow-sm flex flex-col items-center">
        {isSuccess ? (
          <CheckCircle2 className="w-12 h-12 text-emerald-700 mb-6" />
        ) : (
          <Loader2 className="w-10 h-10 animate-spin text-cognac mb-6" />
        )}
        <p className="text-[10px] uppercase tracking-[0.3em] text-cognac font-medium mb-3">Authentification Google</p>
        <h1 className="text-xl font-serif text-espresso mb-3">
          {isSuccess ? 'Authentification validée' : 'Vérification en cours...'}
        </h1>
        <p className="text-xs text-espresso/80 leading-relaxed font-light">{message}</p>
      </div>
    </div>
  )
}
