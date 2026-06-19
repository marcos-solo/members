import React, { useEffect, useState } from 'react'
import { useLocation, useNavigate } from 'react-router-dom'
import StatCard from '../components/StatCard'
import Payment from './Payment'

const fetchDashboard = async () => {
    const response = await fetch('/api/dashboard', {
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
    })

    if (!response.ok) {
        throw new Error('Unable to load dashboard data.')
    }

    return response.json()
}

export default function Dashboard() {
    const [data, setData] = useState(null)
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState(null)
    const [showAdminError, setShowAdminError] = useState(false)

    const location = useLocation()
    const navigate = useNavigate()

    useEffect(() => {
        if (location.state?.adminError) {
            setShowAdminError(true)
            // Clear navigation state so the error modal does not reappear on refresh
            navigate(location.pathname, { replace: true, state: {} })
        }
    }, [location, navigate])

    useEffect(() => {
        fetchDashboard()
            .then((payload) => {
                setData(payload)
                setLoading(false)
            })
            .catch((err) => {
                setError(err.message)
                setLoading(false)
            })
    }, [])

    if (loading) {
        return (
            <div className="flex flex-col items-center justify-center min-h-[400px] rounded-3xl border border-slate-100 bg-white p-12 text-center shadow-sm">
                <div className="relative flex h-16 w-16 items-center justify-center">
                    <div className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></div>
                    <div className="relative inline-flex rounded-full h-10 w-10 bg-gradient-to-tr from-emerald-600 to-teal-600"></div>
                </div>
                <h3 className="mt-6 text-lg font-bold text-slate-800 tracking-tight">Syncing Portal Data...</h3>
                <p className="mt-2 text-sm text-slate-400 max-w-xs">Fetching your active badges, membership certificates, and profile information.</p>
            </div>
        )
    }

    if (error) {
        return (
            <div className="rounded-3xl border border-rose-100 bg-rose-50/50 p-8 text-center shadow-sm max-w-2xl mx-auto my-8">
                <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-6 h-6">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
                <h3 className="mt-4 text-lg font-bold text-rose-900">{error}</h3>
                <p className="mt-2 text-sm text-rose-600">Please check your network connection, refresh the page, or verify your session.</p>
                <button 
                    onClick={() => { setLoading(true); setError(null); fetchDashboard().then(setData).then(() => setLoading(false)).catch(err => setError(err.message)) }}
                    className="mt-6 inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700 shadow-md"
                >
                    Retry Connection
                </button>
            </div>
        )
    }

    const { user, badges, certificates } = data
    const membershipLabel = user.has_active_membership ? 'Active' : 'Expired'
    const badgeCount = badges.length
    const certCount = certificates.length

    return (
        <div className="space-y-8">
            {/* Elegant Welcome Hero Banner */}
            <section className="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-600 via-emerald-500 to-teal-500 p-8 shadow-xl shadow-emerald-500/20 text-white">
                <div className="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(236,253,245,0.35),transparent_40%)]"></div>
                <div className="absolute -right-10 -bottom-10 h-40 w-40 rounded-full bg-emerald-300/20 blur-3xl"></div>
                
                <div className="relative flex flex-col gap-8 lg:flex-row lg:items-center lg:justify-between">
                    <div className="max-w-2xl">
                        <div className="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-white/90 border border-white/20">
                            Member Portal
                        </div>
                        <h1 className="mt-5 text-3xl font-bold tracking-tight text-white sm:text-4xl">
                            Welcome back, {user.name}
                        </h1>
                        <p className="mt-3 max-w-xl text-sm leading-relaxed text-white/80">
                            A clean view of your membership status, badges, and certificates in one place.
                        </p>
                    </div>

                    <div className="grid gap-4 sm:grid-cols-2 shrink-0">
                        {/* Membership Card */}
                        <div className="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                            <p className="text-[10px] font-bold uppercase tracking-widest text-emerald-100">Membership</p>
                            <p className="mt-3 text-2xl font-black tracking-tight text-white">{membershipLabel}</p>
                            <p className="mt-2 text-xs text-emerald-100">
                                {user.membership_expires_at 
                                    ? `Renewal Date: ${new Date(user.membership_expires_at).toLocaleDateString(undefined, {month: 'short', day: 'numeric', year: 'numeric'})}`
                                    : 'Lifetime Validity'}
                            </p>
                        </div>
                        {/* Approval Status Card */}
                        <div className="rounded-3xl border border-white/10 bg-white/10 p-5 backdrop-blur-sm">
                            <p className="text-[10px] font-bold uppercase tracking-widest text-emerald-100">Approval</p>
                            <p className="mt-3 text-2xl font-black tracking-tight text-white">{user.is_approved ? 'Verified' : 'Pending'}</p>
                            <p className="mt-2 text-xs text-emerald-100">
                                Portal Access: {user.is_admin ? 'Administrator' : 'General'}
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {/* Payment Section - Show if user hasn't paid or not approved */}
            {(!user.has_paid || !user.is_approved) && (
                <Payment user={user} onPaymentComplete={() => window.location.reload()} />
            )}

            {/* Main Stats Counters Grid */}
            <section className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <StatCard 
                    title="Granted Badges" 
                    value={badgeCount} 
                    label="Badges Issued" 
                    accent="bg-gradient-to-tr from-emerald-500 to-teal-600"
                    icon={(
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-6.75a1.125 1.125 0 0 0-1.125 1.125v3.375m9 0h-9M9 10.5H8.25c-.621 0-1.125-.504-1.125-1.125v-1.5c0-.621.504-1.125 1.125-1.125H9M15 10.5h.75c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H15M3 5.625c0-.621.504-1.125 1.125-1.125h15.75c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 0 1 3 7.125v-1.5Z" />
                        </svg>
                    )}
                />
                <StatCard 
                    title="Active Certificates" 
                    value={certCount} 
                    label="Verification Forms" 
                    accent="bg-gradient-to-tr from-emerald-500 to-teal-600"
                    icon={(
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A5.906 5.906 0 0 1 1.152 7.03L3.89 3.63a5.906 5.906 0 0 1 4.672-2.13h6.876a5.906 5.906 0 0 1 4.672 2.13l2.738 3.4a5.906 5.906 0 0 1-1.008 7.674 50.638 50.638 0 0 0-2.658.813m-15.482 0A50.71 50.71 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M12 13.489v-3.04" />
                        </svg>
                    )}
                />
                {/* Premium Account Status widget */}
                <div className="group relative rounded-3xl border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">
                    <div className="flex items-center justify-between">
                        <div>
                            <p className="text-xs font-bold uppercase tracking-wider text-slate-400">Verification Rank</p>
                            <p className="mt-3 text-3xl font-extrabold text-slate-800 tracking-tight">{user.is_approved ? 'Verified Member' : 'Pending Rank'}</p>
                        </div>
                        <div className={`flex h-12 w-12 items-center justify-center rounded-xl text-white shadow-md bg-gradient-to-tr ${user.is_approved ? 'from-emerald-500 to-teal-600' : 'from-amber-400 to-orange-500'}`}>
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                        </div>
                    </div>
                    <div className="mt-4 flex items-center justify-between border-t border-slate-50 pt-3">
                        <span className="text-[11px] font-bold text-slate-400">Class Type</span>
                        <span className="text-xs font-extrabold text-slate-700">{user.membership_type ? user.membership_type.toUpperCase() : 'NONE'}</span>
                    </div>
                </div>
            </section>

            {/* Quick Links Portal */}
            <section className="grid gap-6 md:grid-cols-2">
                <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                    <h2 className="text-lg font-bold text-slate-800 tracking-tight">Quick Actions</h2>
                    <p className="mt-1 text-xs text-slate-400">Easily navigate to your digital credentials and certificates.</p>
                    <div className="mt-6 grid gap-3">
                        <button 
                            onClick={() => navigate('/badges')} 
                            className="group flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-emerald-650 hover:border-emerald-100"
                        >
                            <span className="flex items-center gap-3">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-655">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-4 h-4">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-6.75a1.125 1.125 0 0 0-1.125 1.125v3.375m9 0h-9" />
                                    </svg>
                                </span>
                                View My Badge Collection
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-5 h-5 text-slate-350 group-hover:text-emerald-600 transition-colors">
                                <path fillRule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clipRule="evenodd" />
                            </svg>
                        </button>
                        
                        <button 
                            onClick={() => navigate('/certificates')} 
                            className="group flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-emerald-655 hover:border-emerald-100"
                        >
                            <span className="flex items-center gap-3">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-655">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-4 h-4">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12" />
                                    </svg>
                                </span>
                                View My Certificates
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-5 h-5 text-slate-350 group-hover:text-emerald-600 transition-colors">
                                <path fillRule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clipRule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                    <h2 className="text-lg font-bold text-slate-800 tracking-tight">Account Management</h2>
                    <p className="mt-1 text-xs text-slate-400">Update your profile parameters or edit settings.</p>
                    <div className="mt-6 grid gap-3">
                        <button 
                            onClick={() => navigate('/profile')} 
                            className="group flex items-center justify-between rounded-2xl border border-slate-100 px-4 py-3.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 hover:text-emerald-655 hover:border-emerald-100"
                        >
                            <span className="flex items-center gap-3">
                                <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-655">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-4 h-4">
                                        <path strokeLinecap="round" strokeLinejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </span>
                                Edit Profile Settings
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-5 h-5 text-slate-350 group-hover:text-emerald-600 transition-colors">
                                <path fillRule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clipRule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </section>

            {/* Unauthorized Non-Admin Access Popup Warning Modal */}
            {showAdminError && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
                    <div className="relative w-full max-w-md rounded-2xl border border-red-100 bg-white p-6 shadow-xl animate-in fade-in zoom-in-95 duration-200">
                        <button 
                            onClick={() => setShowAdminError(false)}
                            className="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition-colors"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                        
                        <div className="flex flex-col items-center text-center">
                            <div className="flex h-16 w-16 items-center justify-center rounded-2xl text-red-650 bg-red-50 shadow-md shadow-red-200/50">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-8 h-8">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v3.75m0-10.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.75c0 5.592 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.57-.598-3.75h-.152c-3.196 0-6.1-1.249-8.25-3.286Zm0 13.036h.008v.008H12v-.008Z" />
                                </svg>
                            </div>
                            <h3 className="mt-5 text-xl font-bold tracking-tight text-slate-800">Administrative Privilege Required</h3>
                            <p className="mt-2 text-sm text-slate-500 leading-relaxed">
                                You are not an administrator. Access to the requested panel is restricted to authorized personnel.
                            </p>
                        </div>
                        
                        <div className="mt-6">
                            <button 
                                onClick={() => setShowAdminError(false)}
                                className="w-full justify-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 shadow-md shadow-red-500/20"
                            >
                                Dismiss Warning
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    )
}
