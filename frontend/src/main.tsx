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
    if (!isMaintenance) {
      root.render(
        <HelmetProvider>
          <RouterProvider router={router} />
        </HelmetProvider>
      )
      return
    }

    const allowedIps = [
      '85.171.86.29',   // User / client IP
      '176.173.33.249', // User current public IP
      '178.21.179.54',  // User current connection IP
      '85.170.113.155', // User IP
      '85.170.113.11',  // User IP (backup)
      '89.93.70.140',   // André IP
      '2001:4860:7:22c::fd', // Bill IPv6
      '176.140.192.39', // Backup IP
    ].map(ip => ip.toLowerCase().trim())

    const isAllowedIp = (ip: string) => {
      if (!ip) return false
      const cleanIp = ip.toLowerCase().trim()
      return allowedIps.some(allowed => {
        const cleanAllowed = allowed.toLowerCase().trim()
        if (cleanIp === cleanAllowed) return true
        if (cleanAllowed.includes('.') && cleanIp.includes('.')) {
          const allowedSubnet = cleanAllowed.substring(0, cleanAllowed.lastIndexOf('.'))
          const clientSubnet = cleanIp.substring(0, cleanIp.lastIndexOf('.'))
          if (allowedSubnet === clientSubnet) return true
        }
        return false
      })
    }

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
      urlParams.has('bypass') ||
      urlParams.has('astrani') ||
      window.location.hash.includes('admin') ||
      window.location.hash.includes('bypass')
    ) {
      localStorage.setItem('maintenance_bypass', 'true')
    }

    if (localStorage.getItem('maintenance_bypass') === 'true') {
      isMaintenance = false
    }

    if (isMaintenance) {
      try {
        let detectedIp: string | null = null

        // Fast parallel detection with immediate fallbacks
        const fetchIp = async (url: string) => {
          const ctrl = new AbortController()
          const tid = setTimeout(() => ctrl.abort(), 1500)
          try {
            const res = await fetch(url, { signal: ctrl.signal })
            clearTimeout(tid)
            const json = await res.json()
            return json?.ip?.toLowerCase()?.trim() || null
          } catch {
            clearTimeout(tid)
            return null
          }
        }

        detectedIp = await Promise.any([
          fetchIp('https://api.ipify.org?format=json'),
          fetchIp('https://api64.ipify.org?format=json'),
        ]).catch(() => null)

        if (!detectedIp) {
          detectedIp = await fetchIp('https://ipapi.co/json/')
        }

        if (detectedIp) {
          console.log("[Astrani Security] Client IP detected:", detectedIp)
          if (isAllowedIp(detectedIp)) {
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
