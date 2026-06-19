import React, { useEffect, useState } from 'react'

export default function AdminBadges() {
    const [badges, setBadges] = useState([])
    const [badgesPage, setBadgesPage] = useState(1)
    const [badgesTotalPages, setBadgesTotalPages] = useState(1)
    const [loadingBadges, setLoadingBadges] = useState(false)
    const [badgeSearch, setBadgeSearch] = useState('')

    const getBadges = (page = 1) => {
        setLoadingBadges(true)
        fetch(`/api/admin/badges?page=${page}`, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
        })
            .then((res) => {
                if (!res.ok) throw new Error('Failed to load badges.')
                return res.json()
            })
            .then((payload) => {
                setBadges(payload.data || [])
                setBadgesPage(payload.current_page || 1)
                setBadgesTotalPages(payload.last_page || 1)
                setLoadingBadges(false)
            })
            .catch(() => {
                setLoadingBadges(false)
            })
    }

    useEffect(() => {
        getBadges(1)
    }, [])

    const filteredBadges = badges.filter(b => {
        return b.name.toLowerCase().includes(badgeSearch.toLowerCase()) || 
               b.user?.name.toLowerCase().includes(badgeSearch.toLowerCase()) ||
               b.type.toLowerCase().includes(badgeSearch.toLowerCase())
    })

    return (
        <div className="space-y-6">
            <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 className="text-2xl font-black text-slate-900 tracking-tight">Badges Registry</h2>
                    <p className="mt-1 text-xs text-slate-400">View and download dynamic badge awards assigned to system users.</p>
                </div>
            </div>

            <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                <div className="flex items-center justify-between gap-4">
                    <div className="relative max-w-md w-full">
                        <span className="absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                            </svg>
                        </span>
                        <input 
                            type="text" 
                            placeholder="Search by badge name, category..." 
                            value={badgeSearch}
                            onChange={(e) => setBadgeSearch(e.target.value)}
                            className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 text-sm focus:border-slate-400 focus:outline-none transition"
                        />
                    </div>
                </div>

                <div className="mt-6 overflow-x-auto">
                    <table className="w-full text-left border-collapse">
                        <thead>
                            <tr className="border-b border-slate-100 text-[10px] uppercase font-bold tracking-widest text-slate-400">
                                <th className="py-3 px-4">Badge Title</th>
                                <th className="py-3 px-4">Awarded To</th>
                                <th className="py-3 px-4">Type</th>
                                <th className="py-3 px-4">Issue Date</th>
                                <th className="py-3 px-4">Verification</th>
                                <th className="py-3 px-4 text-right">Certificate PDF</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-50 text-sm">
                            {loadingBadges ? (
                                <tr>
                                    <td colSpan="6" className="py-8 text-center text-slate-400">Loading badges...</td>
                                </tr>
                            ) : filteredBadges.length ? filteredBadges.map((badge) => (
                                <tr key={badge.id} className="hover:bg-slate-50/50 transition">
                                    <td className="py-4 px-4 font-bold text-slate-800">{badge.name}</td>
                                    <td className="py-4 px-4 text-xs font-semibold text-slate-605">{badge.user?.name || 'Unknown'}</td>
                                    <td className="py-4 px-4 uppercase text-xs font-bold text-slate-500">{badge.type}</td>
                                    <td className="py-4 px-4 text-xs font-medium text-slate-400">
                                        {badge.awarded_at ? new Date(badge.awarded_at).toLocaleDateString() : 'N/A'}
                                    </td>
                                    <td className="py-4 px-4">
                                        <span className="inline-flex items-center gap-1 text-xs font-bold text-emerald-600">
                                            <span className="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            {badge.status || 'Active'}
                                        </span>
                                    </td>
                                    <td className="py-4 px-4 text-right">
                                        <a 
                                            href={`/admin/badges/download/pdf/${badge.id}`} 
                                            target="_blank"
                                            rel="noreferrer"
                                            className="inline-flex items-center gap-1 text-xs font-bold text-emerald-650 hover:underline"
                                        >
                                            Download Verification
                                        </a>
                                    </td>
                                </tr>
                            )) : (
                                <tr>
                                    <td colSpan="6" className="py-8 text-center text-slate-400">No badges matches.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Badges Pagination */}
                {badgesTotalPages > 1 && (
                    <div className="mt-6 flex items-center justify-end gap-2 text-xs font-bold text-slate-400">
                        <button 
                            disabled={badgesPage === 1}
                            onClick={() => getBadges(badgesPage - 1)}
                            className="px-3 py-1.5 rounded-lg border border-slate-200 bg-white transition hover:bg-slate-50 disabled:opacity-50"
                        >
                            Prev
                        </button>
                        <button 
                            disabled={badgesPage === badgesTotalPages}
                            onClick={() => getBadges(badgesPage + 1)}
                            className="px-3 py-1.5 rounded-lg border border-slate-200 bg-white transition hover:bg-slate-50 disabled:opacity-50"
                        >
                            Next
                        </button>
                    </div>
                )}
            </div>
        </div>
    )
}
