import ReactDOM from 'react-dom/client'
import { RouterProvider } from '@tanstack/react-router'
import { createRouter } from './router'
import { Maintenance } from './components/Maintenance'
import './i18n'

const router = createRouter()

import { HelmetProvider } from 'react-helmet-async';

const rootElement = document.getElementById('app')!

if (!rootElement.innerHTML) {
  const root = ReactDOM.createRoot(rootElement)
  
  const checkMaintenance = async () => {
    let isMaintenance = import.meta.env.VITE_MAINTENANCE_MODE === 'true'
    const allowedIps = ['85.170.113.11', '176.140.192.39']

    const urlParams = new URLSearchParams(window.location.search)
    if (urlParams.get('bypass') === 'clear' || urlParams.get('lock') === 'true') {
      localStorage.removeItem('maintenance_bypass')
    } else if (urlParams.get('bypass') === 'admin') {
      localStorage.setItem('maintenance_bypass', 'true')
    }

    if (localStorage.getItem('maintenance_bypass') === 'true') {
      isMaintenance = false
    }

    if (isMaintenance) {
      try {
        const response = await fetch('https://api.ipify.org?format=json')
        const data = await response.json()
        if (allowedIps.includes(data.ip)) {
          isMaintenance = false
        }
      } catch (e) {
        console.error("Could not verify IP address", e)
      }
    }

    if (isMaintenance) {
      root.render(
        <HelmetProvider>
          <Maintenance />
        </HelmetProvider>
      )
    } else {
      root.render(
        <HelmetProvider>
          <RouterProvider router={router} />
        </HelmetProvider>
      )
    }
  }

  checkMaintenance()
}
