import React, { useEffect, useState } from 'react'
import BadgeCard from '../components/BadgeCard'

const fetchDashboardData = async () => {
    const response = await fetch('/api/dashboard', {
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
    })
    if (!response.ok) {
        throw new Error('Unable to load badges registry.')
    }
    return response.json()
}

export default function Badges() {
    const [badges, setBadges] = useState([])
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState(null)
    const [activeBadgeModal, setActiveBadgeModal] = useState(null)
    const [copied, setCopied] = useState(false)

    const loadData = () => {
        setLoading(true)
        setError(null)
        fetchDashboardData()
            .then((payload) => {
                setBadges(payload.badges || [])
                setLoading(false)
            })
            .catch((err) => {
                setError(err.message)
                setLoading(false)
            })
    }

    useEffect(() => {
        loadData()
    }, [])

    const handleCopyLink = (badgeId) => {
        const verifyUrl = `${window.location.origin}/verify/${badgeId}`
        navigator.clipboard.writeText(verifyUrl)
        setCopied(true)
        setTimeout(() => setCopied(false), 2000)
    }

    if (loading) {
        return (
            <div className="flex flex-col items-center justify-center min-h-[400px] rounded-3xl border border-slate-100 bg-white p-12 text-center shadow-sm">
                <div className="relative flex h-16 w-16 items-center justify-center">
                    <div className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></div>
                    <div className="relative inline-flex rounded-full h-10 w-10 bg-gradient-to-tr from-emerald-600 to-teal-600"></div>
                </div>
                <h3 className="mt-6 text-lg font-bold text-slate-800 tracking-tight">Syncing Badge Collection...</h3>
                <p className="mt-2 text-sm text-slate-400 max-w-xs">Fetching your active digital verifications and awards.</p>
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
                <button 
                    onClick={loadData}
                    className="mt-6 inline-flex items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-rose-700 shadow-md"
                >
                    Retry Connection
                </button>
            </div>
        )
    }

    return (
        <div className="space-y-6">
            <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 className="text-2xl font-black text-slate-900 tracking-tight">My Badge Collection</h2>
                    <p className="mt-1 text-xs text-slate-400">Interactive accomplishments and verified credentials assigned to your profile.</p>
                </div>
                <span className="inline-flex items-center rounded-full bg-slate-50 border border-slate-100 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-500 self-start sm:self-center">
                    {badges.length} Active Badges
                </span>
            </div>

            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                {badges.length ? (
                    badges.map((badge) => (
                        <BadgeCard 
                            key={badge.id} 
                            badge={badge} 
                            onClick={(b) => setActiveBadgeModal(b)}
                        />
                    ))
                ) : (
                    <div className="sm:col-span-3 flex flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-100 bg-slate-50/50 p-16 text-center">
                        <div className="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-6 h-6">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-6.75a1.125 1.125 0 0 0-1.125 1.125v3.375m9 0h-9" />
                            </svg>
                        </div>
                        <p className="mt-4 text-sm font-bold text-slate-800">No active badges awarded</p>
                        <p className="mt-1 text-xs text-slate-400 max-w-xs">Your system badges will populate once the administrative verification process is completed.</p>
                    </div>
                )}
            </div>

            {/* Badge Detail Modal Dialog with Social Share Options */}
            {activeBadgeModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
                    <div className="relative w-full max-w-md rounded-2xl border border-slate-100 bg-white p-6 shadow-xl animate-in fade-in zoom-in-95 duration-200">
                        <button 
                            onClick={() => setActiveBadgeModal(null)}
                            className="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition-colors"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                        
                        <div className="flex flex-col items-center text-center">
                            <div className={`flex h-16 w-16 items-center justify-center rounded-2xl text-white shadow-xl bg-gradient-to-tr ${
                                activeBadgeModal.color === 'green' ? 'from-emerald-500 to-teal-600 shadow-emerald-500/20' :
                                activeBadgeModal.color === 'blue' ? 'from-indigo-500 to-blue-600 shadow-indigo-500/20' :
                                activeBadgeModal.color === 'purple' ? 'from-purple-500 to-indigo-600 shadow-purple-500/20' :
                                activeBadgeModal.color === 'orange' ? 'from-amber-500 to-orange-600 shadow-amber-500/20' :
                                'from-slate-500 to-slate-600 shadow-slate-500/20'
                            }`}>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-8 h-8">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-6.75a1.125 1.125 0 0 0-1.125 1.125v3.375m9 0h-9M9 10.5H8.25c-.621 0-1.125-.504-1.125-1.125v-1.5c0-.621.504-1.125 1.125-1.125H9M15 10.5h.75c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H15M3 5.625c0-.621.504-1.125 1.125-1.125h15.75c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 0 1 3 7.125v-1.5Z" />
                                </svg>
                            </div>
                            <span className={`mt-4 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider ${
                                activeBadgeModal.color === 'green' ? 'bg-emerald-50 text-emerald-700' :
                                activeBadgeModal.color === 'blue' ? 'bg-sky-50 text-sky-700' :
                                activeBadgeModal.color === 'purple' ? 'bg-purple-50 text-purple-700' :
                                activeBadgeModal.color === 'orange' ? 'bg-amber-50 text-amber-800' :
                                'bg-slate-50 text-slate-700'
                            }`}>
                                {activeBadgeModal.type} Category
                            </span>
                            <h3 className="mt-3 text-xl font-bold tracking-tight text-slate-800">{activeBadgeModal.name}</h3>
                            <p className="mt-2 text-sm text-slate-500 leading-relaxed">{activeBadgeModal.description}</p>
                        </div>
                        
                        <div className="mt-6 border-t border-slate-50 pt-4 space-y-2 text-xs text-slate-500 font-medium">
                            <div className="flex justify-between">
                                <span>Verification Status</span>
                                <span className="font-semibold text-emerald-600 flex items-center gap-1">
                                    <span className="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                    {activeBadgeModal.status.toUpperCase()}
                                </span>
                            </div>
                            <div className="flex justify-between">
                                <span>Award Date</span>
                                <span className="font-semibold text-slate-700">
                                    {activeBadgeModal.awarded_at ? new Date(activeBadgeModal.awarded_at).toLocaleDateString(undefined, {month: 'long', day: 'numeric', year: 'numeric'}) : 'N/A'}
                                </span>
                            </div>
                        </div>

                        {/* Social Media Share Section */}
                        <div className="mt-6 border-t border-slate-50 pt-4">
                            <p className="text-center text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Share verification badge</p>
                            <div className="grid grid-cols-2 gap-2.5">
                                <a 
                                    href={`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(`${window.location.origin}/verify/${activeBadgeModal.id}`)}`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors"
                                >
                                    <svg className="w-4 h-4 fill-slate-700" viewBox="0 0 24 24">
                                        <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                                    </svg>
                                    LinkedIn
                                </a>
                                <a 
                                    href={`https://twitter.com/intent/tweet?text=${encodeURIComponent(`I am proud to display my verified ${activeBadgeModal.name} badge from Memba! Verify here: ${window.location.origin}/verify/${activeBadgeModal.id}`)}`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors"
                                >
                                    <svg className="w-3.5 h-3.5 fill-slate-700" viewBox="0 0 24 24">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                    Twitter / X
                                </a>
                                <a 
                                    href={`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(`${window.location.origin}/verify/${activeBadgeModal.id}`)}`}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    className="flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors"
                                >
                                    <svg className="w-4 h-4 fill-slate-700" viewBox="0 0 24 24">
                                        <path d="M9 8H7v3h2v9h3v-9h3l.5-3H12V6c0-.88.39-1 1-1h2V2h-3c-2.9 0-5 1.55-5 4.5V8z"/>
                                    </svg>
                                    Facebook
                                </a>
                                <button 
                                    onClick={() => handleCopyLink(activeBadgeModal.id)}
                                    className="flex items-center justify-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:bg-slate-50 transition-colors"
                                >
                                    {copied ? (
                                        <span className="text-emerald-600 flex items-center gap-1 font-bold">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-4 h-4">
                                                <path fillRule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143z" clipRule="evenodd" />
                                            </svg>
                                            Copied!
                                        </span>
                                    ) : (
                                        <>
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-4 h-4 text-slate-500">
                                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.03 0 1.9.693 2.166 1.638m-7.377 12.408.097.007c.077.005.156.008.236.008H18.75m0 0V18a2.25 2.25 0 0 1-2.25 2.25H5.25A2.25 2.25 0 0 1 3 18v-2.25h12.75V16.5z" />
                                            </svg>
                                            Copy Link
                                        </>
                                    )}
                                </button>
                            </div>
                        </div>

                        <div className="mt-6">
                            <button 
                                onClick={() => setActiveBadgeModal(null)}
                                className="w-full justify-center rounded-xl bg-slate-100 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-200"
                            >
                                Close Details
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    )
}
