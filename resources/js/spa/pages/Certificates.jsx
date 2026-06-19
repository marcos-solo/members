import React, { useEffect, useState } from 'react'

const fetchDashboardData = async () => {
    const response = await fetch('/api/dashboard', {
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
        },
    })
    if (!response.ok) {
        throw new Error('Unable to load certificates registry.')
    }
    return response.json()
}

export default function Certificates() {
    const [certificates, setCertificates] = useState([])
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState(null)
    const [activeCertificateModal, setActiveCertificateModal] = useState(null)

    const loadData = () => {
        setLoading(true)
        setError(null)
        fetchDashboardData()
            .then((payload) => {
                setCertificates(payload.certificates || [])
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

    if (loading) {
        return (
            <div className="flex flex-col items-center justify-center min-h-[400px] rounded-3xl border border-slate-100 bg-white p-12 text-center shadow-sm">
                <div className="relative flex h-16 w-16 items-center justify-center">
                    <div className="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></div>
                    <div className="relative inline-flex rounded-full h-10 w-10 bg-gradient-to-tr from-emerald-600 to-teal-600"></div>
                </div>
                <h3 className="mt-6 text-lg font-bold text-slate-800 tracking-tight">Syncing Certificates...</h3>
                <p className="mt-2 text-sm text-slate-400 max-w-xs">Fetching your official membership certificates and records.</p>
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
                    <h2 className="text-2xl font-black text-slate-900 tracking-tight">Official Certificates</h2>
                    <p className="mt-1 text-xs text-slate-400">Formal verifications and credentials issued directly by the Memba Registry.</p>
                </div>
                <span className="inline-flex items-center rounded-full bg-slate-50 border border-slate-100 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-500 self-start sm:self-center">
                    {certificates.length} Active Records
                </span>
            </div>

            <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                {certificates.length ? (
                    certificates.map((certificate) => (
                        <div 
                            key={certificate.id} 
                            onClick={() => setActiveCertificateModal(certificate)}
                            className="group relative flex flex-col justify-between rounded-2xl border border-slate-150 bg-white p-5 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-emerald-100 cursor-pointer"
                        >
                            <div>
                                <div className="flex items-center justify-between gap-4">
                                    <span className="rounded-full bg-emerald-50 border border-emerald-100 px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 uppercase tracking-wider">
                                        {certificate.status}
                                    </span>
                                    <span className="text-[10px] font-semibold text-slate-400 uppercase tracking-wider">
                                        {certificate.type}
                                    </span>
                                </div>
                                <div className="mt-4">
                                    <h3 className="font-bold text-slate-800 tracking-tight text-sm group-hover:text-emerald-600 transition-colors duration-200">
                                        {certificate.title}
                                    </h3>
                                    <p className="mt-1 text-xs text-slate-450 line-clamp-2 leading-relaxed">
                                        {certificate.description || 'Verification of membership details.'}
                                    </p>
                                </div>
                            </div>
                            <div className="mt-6 flex items-center justify-between border-t border-slate-50 pt-3 text-[11px] font-semibold text-slate-400">
                                <span>Issued: {certificate.issued_at ? new Date(certificate.issued_at).toLocaleDateString() : 'N/A'}</span>
                                <span className="flex items-center gap-1 text-emerald-600 group-hover:underline">
                                    Manage Details
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-3.5 h-3.5">
                                        <path fillRule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clipRule="evenodd" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    ))
                ) : (
                    <div className="col-span-full flex flex-col items-center justify-center rounded-3xl border-2 border-dashed border-slate-100 bg-slate-50/50 p-16 text-center">
                        <div className="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-6 h-6">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12" />
                            </svg>
                        </div>
                        <p className="mt-4 text-sm font-bold text-slate-800">No active certificates</p>
                        <p className="mt-1 text-xs text-slate-400 max-w-xs">Your official membership documents will generate here upon review approval.</p>
                    </div>
                )}
            </div>

            {/* Certificate Detail Modal Dialog */}
            {activeCertificateModal && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
                    <div className="relative w-full max-w-md rounded-2xl border border-slate-100 bg-white p-6 shadow-xl animate-in fade-in zoom-in-95 duration-200">
                        <button 
                            onClick={() => setActiveCertificateModal(null)}
                            className="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition-colors"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>
                        
                        <div className="flex flex-col items-center text-center">
                            <div className="flex h-16 w-16 items-center justify-center rounded-2xl text-white shadow-xl bg-gradient-to-tr from-emerald-500 to-teal-600 shadow-emerald-500/20">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-8 h-8">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A5.906 5.906 0 0 1 1.152 7.03L3.89 3.63a5.906 5.906 0 0 1 4.672-2.13h6.876a5.906 5.906 0 0 1 4.672 2.13l2.738 3.4a5.906 5.906 0 0 1-1.008 7.674 50.638 50.638 0 0 0-2.658.813m-15.482 0A50.71 50.71 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M12 13.489v-3.04" />
                                </svg>
                            </div>
                            <span className="mt-4 inline-flex items-center rounded-full bg-emerald-50 border border-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-700 uppercase tracking-wider">
                                {activeCertificateModal.type} Registry
                            </span>
                            <h3 className="mt-3 text-xl font-bold tracking-tight text-slate-800">{activeCertificateModal.title}</h3>
                            <p className="mt-2 text-sm text-slate-500 leading-relaxed">{activeCertificateModal.description}</p>
                        </div>
                        
                        <div className="mt-6 border-t border-slate-50 pt-4 space-y-2 text-xs text-slate-500 font-medium">
                            <div className="flex justify-between">
                                <span>Certificate Number</span>
                                <span className="font-semibold text-slate-700 uppercase">{activeCertificateModal.certificate_number || 'GEN-PENDING'}</span>
                            </div>
                            <div className="flex justify-between">
                                <span>Status</span>
                                <span className="font-semibold text-emerald-600 uppercase tracking-wider">{activeCertificateModal.status}</span>
                            </div>
                            <div className="flex justify-between">
                                <span>Issued Date</span>
                                <span className="font-semibold text-slate-700">
                                    {activeCertificateModal.issued_at ? new Date(activeCertificateModal.issued_at).toLocaleDateString(undefined, {month: 'long', day: 'numeric', year: 'numeric'}) : 'N/A'}
                                </span>
                            </div>
                            <div className="flex justify-between">
                                <span>Expiry Date</span>
                                <span className="font-semibold text-slate-700">
                                    {activeCertificateModal.expires_at ? new Date(activeCertificateModal.expires_at).toLocaleDateString(undefined, {month: 'long', day: 'numeric', year: 'numeric'}) : 'Never'}
                                </span>
                            </div>
                        </div>
                        
                        <div className="mt-6 grid grid-cols-2 gap-2">
                            <a 
                                href={`/member/certificates/preview/${activeCertificateModal.id}`}
                                target="_blank"
                                rel="noreferrer"
                                className="flex items-center justify-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-4.5 h-4.5 text-slate-400">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                </svg>
                                Preview
                            </a>
                            <a 
                                href={`/member/certificates/download/${activeCertificateModal.id}`}
                                className="flex items-center justify-center gap-1.5 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700 shadow-md shadow-emerald-600/10"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-4.5 h-4.5">
                                    <path strokeLinecap="round" strokeLinejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                PDF Download
                            </a>
                        </div>
                    </div>
                </div>
            )}
        </div>
    )
}
