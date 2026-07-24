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
  
  if (import.meta.env.VITE_MAINTENANCE_MODE === 'true') {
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
