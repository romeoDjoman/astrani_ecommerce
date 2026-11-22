import ReactDOM from 'react-dom/client'
import { RouterProvider } from '@tanstack/react-router'
import { createRouter } from './router'
import { HelmetProvider } from 'react-helmet-async'
import './i18n'

const router = createRouter()

const rootElement = document.getElementById('app')!

if (!rootElement.innerHTML) {
  const root = ReactDOM.createRoot(rootElement)
  root.render(
    <HelmetProvider>
      <RouterProvider router={router} />
    </HelmetProvider>
  )
}
