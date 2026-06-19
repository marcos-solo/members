import React, { useEffect, useState } from 'react'

export default function AdminCertificates() {
    const [certificates, setCertificates] = useState([])
    const [certificatesPage, setCertificatesPage] = useState(1)
    const [certificatesTotalPages, setCertificatesTotalPages] = useState(1)
    const [loadingCertificates, setLoadingCertificates] = useState(false)
    const [certificateSearch, setCertificateSearch] = useState('')

    const getCertificates = (page = 1) => {
        setLoadingCertificates(true)
        fetch(`/api/admin/certificates?page=${page}`, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
        })
            .then((res) => {
                if (!res.ok) throw new Error('Failed to load certificates.')
                return res.json()
            })
            .then((payload) => {
                setCertificates(payload.data || [])
                setCertificatesPage(payload.current_page || 1)
                setCertificatesTotalPages(payload.last_page || 1)
                setLoadingCertificates(false)
            })
            .catch(() => {
                setLoadingCertificates(false)
            })
    }

    useEffect(() => {
        getCertificates(1)
    }, [])

    const filteredCertificates = certificates.filter(c => {
        return c.title.toLowerCase().includes(certificateSearch.toLowerCase()) || 
               c.user?.name.toLowerCase().includes(certificateSearch.toLowerCase()) ||
               c.certificate_number?.toLowerCase().includes(certificateSearch.toLowerCase())
    })

    return (
        <div className="space-y-6">
            <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 className="text-2xl font-black text-slate-900 tracking-tight">Certificates Registry</h2>
                    <p className="mt-1 text-xs text-slate-405">View, preview, and download generated official membership certificates.</p>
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
                            placeholder="Search by title, number, user name..." 
                            value={certificateSearch}
                            onChange={(e) => setCertificateSearch(e.target.value)}
                            className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 text-sm focus:border-slate-405 focus:outline-none transition"
                        />
                    </div>
                </div>

                <div className="mt-6 overflow-x-auto">
                    <table className="w-full text-left border-collapse">
                        <thead>
                            <tr className="border-b border-slate-100 text-[10px] uppercase font-bold tracking-widest text-slate-404">
                                <th className="py-3 px-4">Certificate Number</th>
                                <th className="py-3 px-4">Title</th>
                                <th className="py-3 px-4">Recipient</th>
                                <th className="py-3 px-4">Issue Date</th>
                                <th className="py-3 px-4">Status</th>
                                <th className="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-50 text-sm">
                            {loadingCertificates ? (
                                <tr>
                                    <td colSpan="6" className="py-8 text-center text-slate-400">Loading certificates...</td>
                                </tr>
                            ) : filteredCertificates.length ? filteredCertificates.map((cert) => (
                                <tr key={cert.id} className="hover:bg-slate-50/50 transition">
                                    <td className="py-4 px-4 font-bold text-slate-850 uppercase tracking-tight">{cert.certificate_number || 'PENDING'}</td>
                                    <td className="py-4 px-4 font-semibold text-slate-800">{cert.title}</td>
                                    <td className="py-4 px-4 text-xs font-semibold text-slate-600">{cert.user?.name || 'Unknown'}</td>
                                    <td className="py-4 px-4 text-xs font-medium text-slate-400">
                                        {cert.issued_at ? new Date(cert.issued_at).toLocaleDateString() : 'N/A'}
                                    </td>
                                    <td className="py-4 px-4">
                                        <span className="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 bg-emerald-50 border border-emerald-100 px-2 py-0.5 rounded-full">
                                            {cert.status || 'Active'}
                                        </span>
                                    </td>
                                    <td className="py-4 px-4 text-right flex justify-end gap-2.5">
                                        <a 
                                            href={`/admin/certificates/${cert.id}/preview`} 
                                            target="_blank"
                                            rel="noreferrer"
                                            className="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:text-emerald-800 transition"
                                        >
                                            Preview
                                        </a>
                                        <span className="text-slate-200">|</span>
                                        <a 
                                            href={`/admin/certificates/${cert.id}/download`} 
                                            className="inline-flex items-center gap-1 text-xs font-bold text-slate-605 hover:text-slate-805 transition"
                                        >
                                            Download PDF
                                        </a>
                                    </td>
                                </tr>
                            )) : (
                                <tr>
                                    <td colSpan="6" className="py-8 text-center text-slate-400">No certificates matches.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Certificates Pagination */}
                {certificatesTotalPages > 1 && (
                    <div className="mt-6 flex items-center justify-end gap-2 text-xs font-bold text-slate-404">
                        <button 
                            disabled={certificatesPage === 1}
                            onClick={() => getCertificates(certificatesPage - 1)}
                            className="px-3 py-1.5 rounded-lg border border-slate-200 bg-white transition hover:bg-slate-50 disabled:opacity-50"
                        >
                            Prev
                        </button>
                        <button 
                            disabled={certificatesPage === certificatesTotalPages}
                            onClick={() => getCertificates(certificatesPage + 1)}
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
