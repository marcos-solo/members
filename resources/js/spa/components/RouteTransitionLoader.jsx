import React, { useEffect, useState } from 'react'
import { useLocation } from 'react-router-dom'

export default function RouteTransitionLoader() {
    const location = useLocation()
    const [progress, setProgress] = useState(0)
    const [visible, setVisible] = useState(false)

    useEffect(() => {
        // Start transition loader
        setVisible(true)
        setProgress(15) // Initial jump

        const progressTimer = setTimeout(() => {
            setProgress(60) // Midpoint jump
        }, 100)

        const finishTimer = setTimeout(() => {
            setProgress(100)
            const hideTimer = setTimeout(() => {
                setVisible(false)
                setProgress(0)
            }, 200)
            return () => clearTimeout(hideTimer)
        }, 350)

        return () => {
            clearTimeout(progressTimer)
            clearTimeout(finishTimer)
        }
    }, [location.pathname])

    if (!visible) return null

    return (
        <div className="fixed top-0 left-0 right-0 z-50 h-1 bg-slate-100">
            <div 
                className="h-full bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-600 transition-all duration-300 ease-out shadow-sm shadow-emerald-500/20"
                style={{ width: `${progress}%` }}
            ></div>
        </div>
    )
}
