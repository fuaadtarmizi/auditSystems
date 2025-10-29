import React from "react"
import { createRoot } from "react-dom/client"

function App() { return <div>Hello React s</div> }
const el = document.getElementById('react-root')
if (el) createRoot(el).render(<App />)
