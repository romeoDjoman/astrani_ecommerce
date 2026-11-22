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
      '85.171.86.29',   // New allowed IP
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
    } else if (
      bypassParam === 'admin' || 
      bypassParam === 'true' || 
      bypassParam === 'dev' || 
      bypassParam === '1' || 
      bypassParam === 'astrani' ||
      urlParams.has('admin') || 
      urlParams.has('bypass')
    ) {
      localStorage.setItem('maintenance_bypass', 'true')
    }

    if (localStorage.getItem('maintenance_bypass') === 'true') {
      isMaintenance = false
    }

    if (isMaintenance) {
      try {
        let detectedIp: string | null = null

        // Try IP detection with multiple robust providers in case adblockers block ipify
        try {
          const controller = new AbortController()
          const tid = setTimeout(() => controller.abort(), 2500)
          const r1 = await fetch('https://api64.ipify.org?format=json', { signal: controller.signal })
          clearTimeout(tid)
          const d1 = await r1.json()
          detectedIp = d1?.ip?.toLowerCase()?.trim()
        } catch {}

        if (!detectedIp) {
          try {
            const controller = new AbortController()
            const tid = setTimeout(() => controller.abort(), 2500)
            const r2 = await fetch('https://api.ipify.org?format=json', { signal: controller.signal })
            clearTimeout(tid)
            const d2 = await r2.json()
            detectedIp = d2?.ip?.toLowerCase()?.trim()
          } catch {}
        }

        if (!detectedIp) {
          try {
            const controller = new AbortController()
            const tid = setTimeout(() => controller.abort(), 2500)
            const r3 = await fetch('https://ipapi.co/json/', { signal: controller.signal })
            clearTimeout(tid)
            const d3 = await r3.json()
            detectedIp = d3?.ip?.toLowerCase()?.trim()
          } catch {}
        }

        if (detectedIp) {
          console.log("[Astrani Security] Client IP detected:", detectedIp)
          if (allowedIps.includes(detectedIp)) {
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
