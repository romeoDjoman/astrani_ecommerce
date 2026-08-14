import { createFileRoute, useNavigate } from '@tanstack/react-router'
import { useEffect } from 'react'
import { useAuthStore } from '@/store/auth'
import { Loader2 } from 'lucide-react'
import { API_URL } from '../../lib/api';


export const Route = createFileRoute('/auth/callback')({
  component: AuthCallback,
})

function AuthCallback() {
  const navigate = useNavigate()
  const search = Route.useSearch<{ token?: string }>()
  const setToken = useAuthStore((state) => state.setToken)
  const setUser = useAuthStore((state) => state.setUser)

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
            'Accept': 'application/json'
          }
        })
        
        if (res.ok) {
          const user = await res.json()
          setToken(search.token)
          setUser(user)
          
          if (!user.phone || !user.address || !user.city || !user.postal_code || !user.country) {
            navigate({ to: '/auth/complete-profile' })
          } else {
            navigate({ to: '/' })
          }
        } else {
          throw new Error('Impossible de récupérer le profil')
        }
      } catch (err) {
        console.error(err)
        navigate({ to: '/login', search: { error: 'google_login_failed' } })
      }
    }

    fetchUser()
  }, [search.token, navigate, setToken, setUser])

  return (
    <div className="min-h-screen bg-cream flex flex-col items-center justify-center">
      <Loader2 className="w-10 h-10 animate-spin text-cognac mb-4" />
      <p className="text-[10px] uppercase tracking-[0.2em] text-espresso/60 font-medium">Connexion en cours...</p>
    </div>
  )
}
