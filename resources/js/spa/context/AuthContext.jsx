import React, { createContext, useContext, useState, useEffect } from 'react'
import { fetchJson } from '../utils/http'

const AuthContext = createContext(null)

export function AuthProvider({ children }) {
    const [user, setUser] = useState(null)
    const [loading, setLoading] = useState(true)

    const fetchUserProfile = async () => {
        try {
            const data = await fetchJson('/api/profile')
            setUser(data.user)
        } catch (err) {
            setUser(null)
        } finally {
            setLoading(false)
        }
    }

    useEffect(() => {
        fetchUserProfile()
    }, [])

    const refreshUser = async () => {
        try {
            const data = await fetchJson('/api/profile')
            setUser(data.user)
            return data.user
        } catch (err) {
            setUser(null)
            return null
        }
    }

    return (
        <AuthContext.Provider value={{ user, setUser, loading, refreshUser }}>
            {children}
        </AuthContext.Provider>
    )
}

export function useAuth() {
    return useContext(AuthContext)
}
