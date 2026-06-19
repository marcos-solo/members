import React, { useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { useAuth } from '../context/AuthContext'

export default function AdminRoute({ children }) {
    const { user, loading } = useAuth()
    const navigate = useNavigate()

    useEffect(() => {
        if (!loading && (!user || !user.is_admin)) {
            // Redirect to dashboard with administrative permission error state
            navigate('/dashboard', {
                replace: true,
                state: { adminError: 'You are not an administrator.' }
            })
        }
    }, [user, loading, navigate])

    if (loading) {
        return (
            <div className="flex h-screen flex-col items-center justify-center bg-slate-50">
                <div className="relative flex h-16 w-16 items-center justify-center">
                    <div className="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></div>
                    <div className="relative inline-flex rounded-full h-10 w-10 bg-indigo-600"></div>
                </div>
                <h3 className="mt-6 text-sm font-bold text-slate-750">Verifying security clearances...</h3>
            </div>
        )
    }

    if (!user || !user.is_admin) {
        return null
    }

    return children
}
