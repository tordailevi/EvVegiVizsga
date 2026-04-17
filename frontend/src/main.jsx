import React from 'react'
import ReactDOM from 'react-dom/client'
import App from './App.jsx'
import 'bootstrap/dist/css/bootstrap.min.css'
import { SzavakProvider } from './context/SzavakContext.jsx'


ReactDOM.createRoot(document.getElementById('root')).render(
  <SzavakProvider>
    <App />
  </SzavakProvider>
)