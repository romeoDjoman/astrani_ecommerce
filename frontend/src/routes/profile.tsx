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
    <div className="min-h-screen pt-32 pb-24 px-6 md:px-10 bg-background">
      <div className="max-w-[1200px] mx-auto">
        <h1 className="text-4xl md:text-5xl font-serif mb-16 text-center">Mon Compte</h1>
        
        <div className="grid grid-cols-1 md:grid-cols-4 gap-12">
          <aside className="md:col-span-1 border-r border-border/50 pr-8 hidden md:block">
            <nav className="flex flex-col space-y-6">
              <Link 
                to="/profile" 
                className="flex items-center gap-4 text-xs uppercase tracking-[0.2em] text-muted-foreground hover:text-foreground transition-colors [&.active]:text-foreground [&.active]:font-medium group"
              >
                <User size={16} className="group-hover:text-accent transition-colors" />
                Informations
              </Link>
              <Link 
                to="/profile/security" 
                className="flex items-center gap-4 text-xs uppercase tracking-[0.2em] text-muted-foreground hover:text-foreground transition-colors [&.active]:text-foreground [&.active]:font-medium group"
              >
                <Lock size={16} className="group-hover:text-accent transition-colors" />
                Sécurité
              </Link>
              <Link 
                to="/profile/addresses" 
                className="flex items-center gap-4 text-xs uppercase tracking-[0.2em] text-muted-foreground hover:text-foreground transition-colors [&.active]:text-foreground [&.active]:font-medium group"
              >
                <MapPin size={16} className="group-hover:text-accent transition-colors" />
                Adresses
              </Link>
              <Link 
                to="/profile/orders" 
                className="flex items-center gap-4 text-xs uppercase tracking-[0.2em] text-muted-foreground hover:text-foreground transition-colors [&.active]:text-foreground [&.active]:font-medium group"
              >
                <Package size={16} className="group-hover:text-accent transition-colors" />
                Commandes
              </Link>
            </nav>
          </aside>
          
          {/* Mobile nav */}
          <aside className="md:hidden border-b border-border/50 pb-8 mb-8">
            <nav className="flex overflow-x-auto gap-8 pb-2 scrollbar-hide">
              <Link 
                to="/profile" 
                className="whitespace-nowrap flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-muted-foreground hover:text-foreground transition-colors [&.active]:text-foreground [&.active]:border-b [&.active]:border-accent pb-2"
              >
                Informations
              </Link>
              <Link 
                to="/profile/security" 
                className="whitespace-nowrap flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-muted-foreground hover:text-foreground transition-colors [&.active]:text-foreground [&.active]:border-b [&.active]:border-accent pb-2"
              >
                Sécurité
              </Link>
              <Link 
                to="/profile/addresses" 
                className="whitespace-nowrap flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-muted-foreground hover:text-foreground transition-colors [&.active]:text-foreground [&.active]:border-b [&.active]:border-accent pb-2"
              >
                Adresses
              </Link>
              <Link 
                to="/profile/orders" 
                className="whitespace-nowrap flex items-center gap-2 text-[10px] uppercase tracking-[0.2em] text-muted-foreground hover:text-foreground transition-colors [&.active]:text-foreground [&.active]:border-b [&.active]:border-accent pb-2"
              >
                Commandes
              </Link>
            </nav>
          </aside>
          
          <main className="md:col-span-3 bg-secondary/10 p-8 md:p-12">
            <Outlet />
          </main>
        </div>
      </div>
    </div>
  )
}
