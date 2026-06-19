import React, { useEffect, useState } from 'react'
import { useNavigate } from 'react-router-dom'
import StatCard from '../components/StatCard'
import { csrfToken } from '../utils/http'

export default function AdminDashboard() {
    const [dashboardData, setDashboardData] = useState(null)
    const [loadingDashboard, setLoadingDashboard] = useState(true)
    const [dashboardError, setDashboardError] = useState(null)
    const navigate = useNavigate()

    const getDashboard = () => {
        setLoadingDashboard(true)
        fetch('/api/admin/dashboard', {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
        })
            .then((res) => {
                if (!res.ok) throw new Error(`Fetch failed: ${res.statusText}`)
                return res.json()
            })
            .then((payload) => {
                setDashboardData(payload)
                setLoadingDashboard(false)
            })
            .catch((err) => {
                setDashboardError(err.message)
                setLoadingDashboard(false)
            })
    }

    useEffect(() => {
        getDashboard()
    }, [])

    if (loadingDashboard && !dashboardData) {
        return (
            <div className="flex flex-col items-center justify-center min-h-[400px] rounded-3xl border border-slate-100 bg-white p-12 text-center shadow-lg">
                <div className="relative flex h-16 w-16 items-center justify-center">
                    <div className="animate-ping absolute inline-flex h-full w-full rounded-full bg-slate-400 opacity-75"></div>
                    <div className="relative inline-flex rounded-full h-10 w-10 bg-slate-800"></div>
                </div>
                <h3 className="mt-6 text-lg font-bold text-slate-800 tracking-tight">Syncing Administration Suite...</h3>
                <p className="mt-2 text-sm text-slate-400 max-w-xs">Loading members registry statistics, registrations, and badges data.</p>
            </div>
        )
    }

    if (dashboardError) {
        const isForbidden = dashboardError.toLowerCase().includes('forbidden') || 
                            dashboardError.toLowerCase().includes('403') || 
                            dashboardError.toLowerCase().includes('unauthorized')

        if (isForbidden) {
            return (
                <div className="rounded-3xl border border-amber-100 bg-amber-50/40 p-12 text-center shadow-lg max-w-2xl mx-auto my-8 animate-in fade-in zoom-in-95 duration-200">
                    <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-100 text-amber-600 shadow-md shadow-amber-500/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-8 h-8">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                    </div>
                    <h3 className="mt-6 text-xl font-black text-slate-800 tracking-tight">Administrator Privileges Required</h3>
                    <p className="mt-3 text-sm text-slate-500 leading-relaxed max-w-md mx-auto">
                        Access to the Administration Suite is restricted to verified system controllers. It appears your account does not have the necessary permissions to view this workspace.
                    </p>
                    <div className="mt-8 flex flex-col sm:flex-row items-center justify-center gap-3">
                        <a 
                            href="/dashboard"
                            className="w-full sm:w-auto inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white shadow-md shadow-slate-900/10 hover:bg-slate-800 transition duration-200"
                        >
                            Return to Dashboard
                        </a>
                        <button 
                            onClick={async () => {
                                try {
                                    const response = await fetch('/logout', {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': csrfToken(),
                                            'Accept': 'application/json',
                                        }
                                    })
                                    if (response.ok || response.status === 204) {
                                        window.location.href = '/login'
                                    }
                                } catch (err) {
                                    window.location.href = '/login'
                                }
                            }}
                            className="w-full sm:w-auto inline-flex items-center justify-center rounded-xl bg-white border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition duration-200"
                        >
                            Sign Out & Switch Account
                        </button>
                    </div>
                </div>
            )
        }

        return (
            <div className="rounded-3xl border border-rose-100 bg-rose-50/50 p-8 text-center shadow-sm max-w-2xl mx-auto my-8">
                <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-rose-100 text-rose-600">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-6 h-6">
                        <path strokeLinecap="round" strokeLinejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                </div>
                <h3 className="mt-4 text-lg font-bold text-rose-900">Administration Fetch Error</h3>
                <p className="mt-2 text-sm text-rose-600">{dashboardError}</p>
                <button 
                    onClick={getDashboard}
                    className="mt-6 inline-flex items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
                >
                    Retry Connection
                </button>
            </div>
        )
    }

    const { stats, recentMembers, recentBadgeAwards, recentCertificateIssues } = dashboardData

    return (
        <div className="space-y-8 animate-in fade-in duration-200">
            {/* Header section */}
            <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <h2 className="text-2xl font-black text-slate-900 tracking-tight">Admin Suite</h2>
                    <p className="mt-1 text-xs text-slate-400">Portal analytics and overview of system records.</p>
                </div>
            </div>

            {/* Stats Counters Grid */}
            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <StatCard title="Total members" value={stats.totalMembers} label="Total Users Registered" accent="bg-slate-800" />
                <StatCard title="Approved members" value={stats.approvedMembers} label="Verified Members" accent="bg-gradient-to-tr from-emerald-500 to-teal-600" />
                <StatCard title="Pending approvals" value={stats.pendingApprovals} label="Requires Attention" accent="bg-gradient-to-tr from-amber-500 to-orange-500" />
                <StatCard title="Active badges" value={stats.activeBadges} label="Badges Live" accent="bg-gradient-to-tr from-emerald-500 to-teal-600" />
                <StatCard title="Active certificates" value={stats.activeCertificates} label="Certificates Signed" accent="bg-gradient-to-tr from-cyan-500 to-blue-600" />
                <StatCard title="Expiring soon" value={stats.expiringSoonMemberships + stats.expiringSoonCertificates} label="Needs Action" accent="bg-gradient-to-tr from-rose-500 to-pink-600" />
            </div>

            {/* Timeline Activity and Registrations split */}
            <div className="grid gap-8 xl:grid-cols-[0.8fr_1.2fr]">
                {/* Recent members list */}
                <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div className="flex items-center justify-between gap-4">
                        <div>
                            <h3 className="text-lg font-bold text-slate-800 tracking-tight">Recent Registrations</h3>
                            <p className="text-xs text-slate-400 mt-1">Newly registered accounts waiting for review.</p>
                        </div>
                        <button 
                            onClick={() => navigate('/admin/members')}
                            className="text-xs font-bold text-emerald-600 hover:underline"
                        >
                            View Registry
                        </button>
                    </div>
                    <div className="mt-5 space-y-4">
                        {recentMembers.length ? recentMembers.map((member) => (
                            <div 
                                key={member.id} 
                                onClick={() => navigate('/admin/members')}
                                className="group flex items-center justify-between rounded-2xl border border-slate-50 bg-slate-50/50 p-4 transition-all duration-300 hover:shadow-md hover:border-slate-100 hover:bg-white cursor-pointer"
                            >
                                <div>
                                    <p className="font-bold text-slate-800 text-sm group-hover:text-emerald-600 transition-colors duration-200">{member.name}</p>
                                    <p className="mt-0.5 text-xs text-slate-400 font-medium">{member.email}</p>
                                </div>
                                <div className="flex flex-col items-end gap-1.5">
                                    <span className="inline-flex items-center rounded-full bg-slate-100 border border-slate-200 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wider text-slate-600">
                                        {member.membership_type || 'None'}
                                    </span>
                                    <span className="text-[10px] text-slate-400 font-semibold">{new Date(member.created_at).toLocaleDateString()}</span>
                                </div>
                            </div>
                        )) : <p className="text-xs text-slate-400 p-4 text-center">No recent members found.</p>}
                    </div>
                </div>

                {/* Recent Activity lists */}
                <div className="space-y-6">
                    <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div className="flex items-center justify-between gap-4">
                            <div>
                                <h3 className="text-lg font-bold text-slate-800 tracking-tight">Recent Badge Awards</h3>
                                <p className="text-xs text-slate-400 mt-1">Verify dynamic badge issues inside the portal.</p>
                            </div>
                            <button 
                                onClick={() => navigate('/admin/badges')}
                                className="text-xs font-bold text-emerald-600 hover:underline"
                            >
                                View Badges
                            </button>
                        </div>
                        <div className="mt-5 space-y-3">
                            {recentBadgeAwards.length ? recentBadgeAwards.map((badge) => (
                                <div key={badge.id} className="flex items-center justify-between gap-4 rounded-xl bg-slate-50/40 border border-slate-100/50 p-3.5">
                                    <div className="flex items-center gap-3">
                                        <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-6.75a1.125 1.125 0 0 0-1.125 1.125v3.375m9 0h-9" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p className="font-bold text-slate-800 text-xs">{badge.name}</p>
                                            <p className="mt-0.5 text-[10px] text-slate-400 font-medium">To {badge.user?.name || 'unknown member'}</p>
                                        </div>
                                    </div>
                                    <span className="text-[10px] text-slate-400 font-bold">{badge.awarded_at ? new Date(badge.awarded_at).toLocaleDateString() : ''}</span>
                                </div>
                            )) : <p className="text-xs text-slate-400 p-4 text-center">No recent badge awards.</p>}
                        </div>
                    </div>

                    <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                        <div className="flex items-center justify-between gap-4">
                            <div>
                                <h3 className="text-lg font-bold text-slate-800 tracking-tight">Recent Certificate Activity</h3>
                                <p className="text-xs text-slate-400 mt-1">Officially generated membership registry logs.</p>
                            </div>
                            <button 
                                onClick={() => navigate('/admin/certificates')}
                                className="text-xs font-bold text-emerald-600 hover:underline"
                            >
                                View Certificates
                            </button>
                        </div>
                        <div className="mt-5 space-y-3">
                            {recentCertificateIssues.length ? recentCertificateIssues.map((cert) => (
                                <div key={cert.id} className="flex items-center justify-between gap-4 rounded-xl bg-slate-50/40 border border-slate-100/50 p-3.5">
                                    <div className="flex items-center gap-3">
                                        <div className="flex h-9 w-9 items-center justify-center rounded-lg bg-cyan-50 text-cyan-600">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p className="font-bold text-slate-800 text-xs">{cert.title}</p>
                                            <p className="mt-0.5 text-[10px] text-slate-400 font-medium">To {cert.user?.name || 'unknown member'}</p>
                                        </div>
                                    </div>
                                    <span className="text-[10px] text-slate-400 font-bold">{cert.issued_at ? new Date(cert.issued_at).toLocaleDateString() : ''}</span>
                                </div>
                            )) : <p className="text-xs text-slate-400 p-4 text-center">No recent certificates.</p>}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    )
}
