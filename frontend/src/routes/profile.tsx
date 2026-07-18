import { Outlet, createFileRoute, Link, redirect } from '@tanstack/react-router'
import { useAuthStore } from '@/store/auth'
import { User, Lock, MapPin, Package } from 'lucide-react'

export const Route = createFileRoute('/profile')({
  beforeLoad: () => {
    const { token } = useAuthStore.getState()
    if (!token) {
      throw redirect({
        to: '/login',
      })
    }
  },
  component: ProfileLayout,
})

function ProfileLayout() {
  const { user } = useAuthStore()

  return (
    <div className="min-h-screen pt-32 pb-20 px-6 md:px-10">
      <div className="max-w-[1200px] mx-auto">
        <h1 className="text-4xl font-serif mb-10 tracking-wide uppercase">Mon Compte</h1>
        
        <div className="grid grid-cols-1 md:grid-cols-4 gap-10">
          <aside className="md:col-span-1">
            <nav className="flex flex-col space-y-2">
              <Link 
                to="/profile" 
                className="flex items-center gap-3 px-4 py-3 rounded-md transition-colors [&.active]:bg-gray-100 [&.active]:font-medium text-gray-600 hover:text-black hover:bg-gray-50"
              >
                <User size={18} />
                Mes Informations
              </Link>
              <Link 
                to="/profile/security" 
                className="flex items-center gap-3 px-4 py-3 rounded-md transition-colors [&.active]:bg-gray-100 [&.active]:font-medium text-gray-600 hover:text-black hover:bg-gray-50"
              >
                <Lock size={18} />
                Sécurité
              </Link>
              <Link 
                to="/profile/addresses" 
                className="flex items-center gap-3 px-4 py-3 rounded-md transition-colors [&.active]:bg-gray-100 [&.active]:font-medium text-gray-600 hover:text-black hover:bg-gray-50"
              >
                <MapPin size={18} />
                Carnet d'adresses
              </Link>
              <Link 
                to="/profile/orders" 
                className="flex items-center gap-3 px-4 py-3 rounded-md transition-colors [&.active]:bg-gray-100 [&.active]:font-medium text-gray-600 hover:text-black hover:bg-gray-50"
              >
                <Package size={18} />
                Mes Commandes
              </Link>
            </nav>
          </aside>
          
          <main className="md:col-span-3 bg-white p-8 border border-gray-100 rounded-lg shadow-sm">
            <Outlet />
          </main>
        </div>
      </div>
    </div>
  )
}
