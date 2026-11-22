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
    const allowedIps = [
      '178.21.179.54',  // User current connection IP
      '85.170.113.155', // User IP
      '85.170.113.11',  // User IP (backup)
      '89.93.70.140',   // André IP
      '2001:4860:7:22c::fd', // Bill IPv6
      '176.140.192.39', // Backup IP
    ].map(ip => ip.toLowerCase().trim())

    const urlParams = new URLSearchParams(window.location.search)
    const bypassParam = urlParams.get('bypass')
    if (bypassParam === 'clear' || urlParams.get('lock') === 'true') {
      localStorage.removeItem('maintenance_bypass')
    } else if (bypassParam === 'admin' || bypassParam === 'true' || bypassParam === 'dev' || bypassParam === '1') {
      localStorage.setItem('maintenance_bypass', 'true')
    }

    if (localStorage.getItem('maintenance_bypass') === 'true') {
      isMaintenance = false
    }

    if (isMaintenance) {
      try {
        const controller = new AbortController()
        const timeoutId = setTimeout(() => controller.abort(), 4000)
        let response = await fetch('https://api64.ipify.org?format=json', { signal: controller.signal })
          .catch(() => fetch('https://api.ipify.org?format=json'))
        clearTimeout(timeoutId)

        if (response) {
          const data = await response.json()
          const detectedIp = data?.ip?.toLowerCase()?.trim()
          if (detectedIp && allowedIps.includes(detectedIp)) {
            isMaintenance = false
          }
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
