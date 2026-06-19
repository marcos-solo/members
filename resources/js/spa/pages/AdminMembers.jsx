import React, { useEffect, useState } from 'react'
import { fetchJson, csrfToken } from '../utils/http'

export default function AdminMembers() {
    const [members, setMembers] = useState([])
    const [membersPage, setMembersPage] = useState(1)
    const [membersTotalPages, setMembersTotalPages] = useState(1)
    const [membersTotalCount, setMembersTotalCount] = useState(0)
    const [loadingMembers, setLoadingMembers] = useState(false)
    const [memberSearch, setMemberSearch] = useState('')
    const [memberFilter, setMemberFilter] = useState('all') // 'all', 'approved', 'pending'

    // Selected member slide-over details state
    const [selectedMemberId, setSelectedMemberId] = useState(null)
    const [memberDetails, setMemberDetails] = useState(null)
    const [loadingDetails, setLoadingDetails] = useState(false)
    const [updatingMember, setUpdatingMember] = useState(false)
    const [actionMessage, setActionMessage] = useState({ type: '', text: '' })
    
    // Details panel editing state
    const [editForm, setEditForm] = useState({
        name: '',
        email: '',
        membership_type: 'student',
        is_approved: false,
        is_admin: false
    })

    const getMembers = (page = 1) => {
        setLoadingMembers(true)
        fetch(`/api/admin/members?page=${page}`, {
            credentials: 'same-origin',
            headers: { Accept: 'application/json' },
        })
            .then((res) => {
                if (!res.ok) throw new Error('Failed to load members.')
                return res.json()
            })
            .then((payload) => {
                setMembers(payload.data || [])
                setMembersPage(payload.current_page || 1)
                setMembersTotalPages(payload.last_page || 1)
                setMembersTotalCount(payload.total || 0)
                setLoadingMembers(false)
            })
            .catch(() => {
                setLoadingMembers(false)
            })
    }

    useEffect(() => {
        getMembers(1)
    }, [])

    // Load selected member details
    useEffect(() => {
        if (!selectedMemberId) {
            setMemberDetails(null)
            return
        }

        setLoadingDetails(true)
        setActionMessage({ type: '', text: '' })
        fetchJson(`/api/admin/members/${selectedMemberId}`)
            .then((result) => {
                setMemberDetails(result)
                setEditForm({
                    name: result.user.name || '',
                    email: result.user.email || '',
                    membership_type: result.user.membership_type || 'student',
                    is_approved: !!result.user.is_approved,
                    is_admin: !!result.user.is_admin
                })
                setLoadingDetails(false)
            })
            .catch((err) => {
                setActionMessage({ type: 'error', text: err.message })
                setLoadingDetails(false)
            })
    }, [selectedMemberId])

    // Perform Member Approval Action
    const handleApproveMember = async (id) => {
        setUpdatingMember(true)
        setActionMessage({ type: '', text: '' })
        try {
            const response = await fetchJson(`/api/admin/members/${id}/approve`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken() }
            })
            setActionMessage({ type: 'success', text: response.message || 'Member approved successfully!' })
            
            // Reload user details & list views
            const refreshed = await fetchJson(`/api/admin/members/${id}`)
            setMemberDetails(refreshed)
            setEditForm(prev => ({ ...prev, is_approved: true }))
            
            // Sync lists
            getMembers(membersPage)
        } catch (err) {
            setActionMessage({ type: 'error', text: err.message })
        } finally {
            setUpdatingMember(false)
        }
    }

    // Perform Membership Renewal Action
    const handleRenewMembership = async (id) => {
        setUpdatingMember(true)
        setActionMessage({ type: '', text: '' })
        try {
            const response = await fetchJson(`/api/admin/members/${id}/renew`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken() }
            })
            setActionMessage({ type: 'success', text: response.message || 'Membership extended successfully!' })
            
            // Reload details
            const refreshed = await fetchJson(`/api/admin/members/${id}`)
            setMemberDetails(refreshed)
            
            getMembers(membersPage)
        } catch (err) {
            setActionMessage({ type: 'error', text: err.message })
        } finally {
            setUpdatingMember(false)
        }
    }

    // Save edited profile details
    const handleSaveProfile = async (event) => {
        event.preventDefault()
        setUpdatingMember(true)
        setActionMessage({ type: '', text: '' })
        try {
            const response = await fetchJson(`/api/admin/members/${selectedMemberId}`, {
                method: 'PUT',
                headers: { 'X-CSRF-TOKEN': csrfToken() },
                body: JSON.stringify(editForm)
            })
            setActionMessage({ type: 'success', text: response.message || 'Profile saved successfully!' })
            
            // Refresh
            const refreshed = await fetchJson(`/api/admin/members/${selectedMemberId}`)
            setMemberDetails(refreshed)
            
            getMembers(membersPage)
        } catch (err) {
            setActionMessage({ type: 'error', text: err.message })
        } finally {
            setUpdatingMember(false)
        }
    }

    const filteredMembers = members.filter(member => {
        const matchesSearch = member.name.toLowerCase().includes(memberSearch.toLowerCase()) || 
                              member.email.toLowerCase().includes(memberSearch.toLowerCase())
        if (memberFilter === 'approved') return matchesSearch && member.is_approved
        if (memberFilter === 'pending') return matchesSearch && !member.is_approved
        return matchesSearch
    })

    return (
        <div className="space-y-6">
            <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 className="text-2xl font-black text-slate-900 tracking-tight">Members Registry</h2>
                    <p className="mt-1 text-xs text-slate-400">Search members, renew memberships, approve signups, and edit roles.</p>
                </div>
                <span className="inline-flex items-center rounded-full bg-slate-50 border border-slate-100 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-slate-500 self-start sm:self-center">
                    {membersTotalCount} Accounts
                </span>
            </div>

            <div className="rounded-3xl border border-slate-100 bg-white p-6 shadow-sm">
                {/* Interactive search and status filter bar */}
                <div className="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div className="relative max-w-md w-full">
                        <span className="absolute inset-y-0 left-3 flex items-center text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.602 10.602Z" />
                            </svg>
                        </span>
                        <input 
                            type="text" 
                            placeholder="Search by name, email..." 
                            value={memberSearch}
                            onChange={(e) => setMemberSearch(e.target.value)}
                            className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 text-sm focus:border-slate-450 focus:outline-none transition-all duration-200"
                        />
                    </div>
                    <div className="flex items-center gap-2">
                        <button 
                            onClick={() => setMemberFilter('all')} 
                            className={`px-3.5 py-2 text-xs font-bold rounded-xl border transition-all duration-305 ${
                                memberFilter === 'all' 
                                    ? 'bg-slate-900 border-slate-900 text-white shadow-md shadow-slate-900/10' 
                                    : 'bg-white border-slate-200 text-slate-500 hover:bg-slate-50'
                            }`}
                        >
                            All
                        </button>
                        <button 
                            onClick={() => setMemberFilter('approved')} 
                            className={`px-3.5 py-2 text-xs font-bold rounded-xl border transition-all duration-305 ${
                                memberFilter === 'approved' 
                                    ? 'bg-emerald-600 border-emerald-600 text-white shadow-md shadow-emerald-500/10' 
                                    : 'bg-white border-slate-200 text-slate-500 hover:bg-slate-50'
                            }`}
                        >
                            Approved
                        </button>
                        <button 
                            onClick={() => setMemberFilter('pending')} 
                            className={`px-3.5 py-2 text-xs font-bold rounded-xl border transition-all duration-305 ${
                                memberFilter === 'pending' 
                                    ? 'bg-amber-600 border-amber-600 text-white shadow-md shadow-amber-500/10' 
                                    : 'bg-white border-slate-200 text-slate-500 hover:bg-slate-50'
                            }`}
                        >
                            Pending Review
                        </button>
                    </div>
                </div>

                {/* Members Directory Table */}
                <div className="mt-6 overflow-x-auto">
                    <table className="w-full text-left border-collapse">
                        <thead>
                            <tr className="border-b border-slate-100 text-[10px] uppercase font-bold tracking-widest text-slate-400">
                                <th className="py-3 px-4">Member Info</th>
                                <th className="py-3 px-4">Type</th>
                                <th className="py-3 px-4">Registry Approved</th>
                                <th className="py-3 px-4">Role</th>
                                <th className="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-50 text-sm">
                            {loadingMembers ? (
                                <tr>
                                    <td colSpan="5" className="py-8 text-center text-slate-400">Loading directory...</td>
                                </tr>
                            ) : filteredMembers.length ? filteredMembers.map((member) => (
                                <tr key={member.id} className="hover:bg-slate-50/50 transition-colors">
                                    <td className="py-4 px-4">
                                        <p className="font-bold text-slate-800">{member.name}</p>
                                        <p className="text-xs text-slate-400 font-medium">{member.email}</p>
                                    </td>
                                    <td className="py-4 px-4 uppercase text-xs font-bold text-slate-650">
                                        {member.membership_type || 'None'}
                                    </td>
                                    <td className="py-4 px-4">
                                        {member.is_approved ? (
                                            <span className="inline-flex items-center gap-1 text-xs font-bold text-emerald-600">
                                                <span className="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Approved
                                            </span>
                                        ) : (
                                            <span className="inline-flex items-center gap-1 text-xs font-bold text-amber-600">
                                                <span className="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Pending Review
                                            </span>
                                        )}
                                    </td>
                                    <td className="py-4 px-4 font-semibold text-xs text-slate-500">
                                        {member.is_admin ? 'Admin' : 'Member'}
                                    </td>
                                    <td className="py-4 px-4 text-right">
                                        <button 
                                            onClick={() => setSelectedMemberId(member.id)}
                                            className="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:text-emerald-800 transition"
                                        >
                                            Manage Details
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" className="w-4 h-4">
                                                <path fillRule="evenodd" d="M7.21 14.77a.75.75 0 0 1 .02-1.06L11.168 10 7.23 6.29a.75.75 0 1 1 1.04-1.08l4.5 4.25a.75.75 0 0 1 0 1.08l-4.5 4.25a.75.75 0 0 1-1.06-.02Z" clipRule="evenodd" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            )) : (
                                <tr>
                                    <td colSpan="5" className="py-8 text-center text-slate-400">No members match your criteria.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>

                {/* Pagination control footer */}
                {membersTotalPages > 1 && (
                    <div className="mt-6 flex items-center justify-between border-t border-slate-50 pt-4 text-xs font-bold text-slate-405">
                        <span>Showing {filteredMembers.length} of {membersTotalCount} registrations</span>
                        <div className="flex gap-2">
                            <button 
                                disabled={membersPage === 1}
                                onClick={() => getMembers(membersPage - 1)}
                                className="px-3 py-1.5 rounded-lg border border-slate-200 bg-white transition hover:bg-slate-50 disabled:opacity-50 disabled:hover:bg-white"
                            >
                                Prev
                            </button>
                            <button 
                                disabled={membersPage === membersTotalPages}
                                onClick={() => getMembers(membersPage + 1)}
                                className="px-3 py-1.5 rounded-lg border border-slate-200 bg-white transition hover:bg-slate-50 disabled:opacity-50 disabled:hover:bg-white"
                            >
                                Next
                            </button>
                        </div>
                    </div>
                )}
            </div>

            {/* MEMBER SLIDE-OVER DETAIL SIDE-PANEL WORKSPACE */}
            {selectedMemberId && (
                <div className="fixed inset-0 z-50 flex justify-end bg-slate-900/40 backdrop-blur-xs transition-opacity duration-300">
                    <div onClick={() => setSelectedMemberId(null)} className="absolute inset-0 cursor-pointer"></div>
                    
                    <div className="relative w-full max-w-lg bg-white h-full shadow-2xl p-6 overflow-y-auto flex flex-col justify-between border-l border-slate-100 animate-in slide-in-from-right duration-300">
                        <button 
                            onClick={() => setSelectedMemberId(null)}
                            className="absolute top-4 right-4 text-slate-400 hover:text-slate-600 transition"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M6 18 18 6M6 6l12 12" />
                            </svg>
                        </button>

                        <div className="space-y-6">
                            <div>
                                <h3 className="text-xl font-black text-slate-900 tracking-tight">Member Workspace</h3>
                                <p className="text-xs text-slate-400 mt-1">Review profiles, edit database attributes, and perform security approvals.</p>
                            </div>

                            {actionMessage.text && (
                                <div className={`rounded-xl p-3 text-xs font-bold border ${
                                    actionMessage.type === 'success' 
                                        ? 'bg-emerald-50 border-emerald-100 text-emerald-700' 
                                        : 'bg-rose-50 border-rose-100 text-rose-700'
                                }`}>
                                    {actionMessage.text}
                                </div>
                            )}

                            {loadingDetails ? (
                                <div className="py-12 text-center text-xs text-slate-400 font-bold">Synchronizing member details...</div>
                            ) : memberDetails ? (
                                <div className="space-y-6">
                                    {/* Verification Status Banner alert */}
                                    {!memberDetails.user.is_approved && (
                                        <div className="rounded-2xl bg-amber-50 border border-amber-100 p-4">
                                            <div className="flex gap-2">
                                                <svg xmlns="http://www.w3.org/2050/svg" viewBox="0 0 20 20" fill="currentColor" className="w-5 h-5 text-amber-600 shrink-0">
                                                    <path fillRule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-7.5-3.5a.75.75 0 1 1 1.5 0v3.75a.75.75 0 1 1-1.5 0V6.5Zm.75 7a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z" clipRule="evenodd" />
                                                </svg>
                                                <div>
                                                    <p className="text-xs font-bold text-amber-800">Pending Administrative Approval</p>
                                                    <p className="text-[10px] text-amber-600 mt-0.5 font-semibold">Verify this account to automatically issue default badges and release member certificates.</p>
                                                    <button 
                                                        onClick={() => handleApproveMember(memberDetails.user.id)}
                                                        disabled={updatingMember}
                                                        className="mt-3 inline-flex justify-center items-center rounded-xl bg-amber-600 text-white px-3 py-1.5 text-[11px] font-extrabold shadow-sm shadow-amber-500/20 hover:bg-amber-700 transition"
                                                    >
                                                        Approve & Verify Member
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    )}

                                    {/* Interactive Edit Form */}
                                    <form onSubmit={handleSaveProfile} className="space-y-4">
                                        <div>
                                            <label className="block text-[10px] uppercase tracking-wider font-extrabold text-slate-400">Full Name</label>
                                            <input 
                                                type="text" 
                                                value={editForm.name}
                                                onChange={(e) => setEditForm({ ...editForm, name: e.target.value })}
                                                className="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none transition"
                                                required
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-[10px] uppercase tracking-wider font-extrabold text-slate-400">Email Address</label>
                                            <input 
                                                type="email" 
                                                value={editForm.email}
                                                onChange={(e) => setEditForm({ ...editForm, email: e.target.value })}
                                                className="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none transition"
                                                required
                                            />
                                        </div>
                                        <div className="grid grid-cols-2 gap-4">
                                            <div>
                                                <label className="block text-[10px] uppercase tracking-wider font-extrabold text-slate-400">Membership Type</label>
                                                <select 
                                                    value={editForm.membership_type}
                                                    onChange={(e) => setEditForm({ ...editForm, membership_type: e.target.value })}
                                                    className="mt-1 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 focus:border-slate-400 focus:outline-none transition"
                                                >
                                                    <option value="student">Student</option>
                                                    <option value="professional">Professional</option>
                                                    <option value="fellow">Fellow</option>
                                                    <option value="lifetime">Lifetime</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label className="block text-[10px] uppercase tracking-wider font-extrabold text-slate-400">Renewal Option</label>
                                                <div className="mt-1.5 flex flex-col gap-1">
                                                    {memberDetails.user.membership_expires_at ? (
                                                        <span className="text-xs font-bold text-slate-700">
                                                            Expires: {new Date(memberDetails.user.membership_expires_at).toLocaleDateString()}
                                                        </span>
                                                    ) : (
                                                        <span className="text-xs font-bold text-slate-404">No Active Expire Date</span>
                                                    )}
                                                    {memberDetails.user.membership_type && (
                                                        <button 
                                                            type="button"
                                                            onClick={() => handleRenewMembership(memberDetails.user.id)}
                                                            disabled={updatingMember}
                                                            className="text-left text-xs font-bold text-emerald-600 hover:underline"
                                                        >
                                                            Extend Duration (Renew)
                                                        </button>
                                                    )}
                                                </div>
                                            </div>
                                        </div>
                                        <div className="flex gap-4">
                                            <label className="flex items-center gap-2 cursor-pointer select-none">
                                                <input 
                                                    type="checkbox" 
                                                    checked={editForm.is_approved}
                                                    onChange={(e) => setEditForm({ ...editForm, is_approved: e.target.checked })}
                                                    className="rounded border-slate-300 text-emerald-650 focus:ring-emerald-500"
                                                />
                                                <span className="text-xs font-bold text-slate-600">Approved Profile</span>
                                            </label>
                                            <label className="flex items-center gap-2 cursor-pointer select-none">
                                                <input 
                                                    type="checkbox" 
                                                    checked={editForm.is_admin}
                                                    onChange={(e) => setEditForm({ ...editForm, is_admin: e.target.checked })}
                                                    className="rounded border-slate-300 text-emerald-650 focus:ring-emerald-500"
                                                />
                                                <span className="text-xs font-bold text-slate-600">Administrator Role</span>
                                            </label>
                                        </div>

                                        <button 
                                            type="submit"
                                            disabled={updatingMember}
                                            className="w-full justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-805 transition shadow-md shadow-slate-900/10"
                                        >
                                            {updatingMember ? 'Saving profile settings...' : 'Update Member Profile'}
                                        </button>
                                    </form>

                                    {/* Member Badges log */}
                                    <div className="border-t border-slate-100 pt-6">
                                        <h4 className="text-xs font-bold uppercase tracking-wider text-slate-400">Awarded Badges</h4>
                                        <div className="mt-3 grid gap-2.5">
                                            {memberDetails.user.badges?.length ? memberDetails.user.badges.map(badge => (
                                                <div key={badge.id} className="flex justify-between items-center bg-slate-50 rounded-xl px-3.5 py-2.5 text-xs">
                                                    <div>
                                                        <span className="font-bold text-slate-800">{badge.name}</span>
                                                        <p className="text-[10px] text-slate-400 uppercase font-semibold">{badge.type}</p>
                                                    </div>
                                                    <span className="text-[10px] font-bold text-slate-400">{badge.awarded_at ? new Date(badge.awarded_at).toLocaleDateString() : ''}</span>
                                                </div>
                                            )) : <p className="text-[11px] font-semibold text-slate-400 p-2 italic">No badges awarded yet.</p>}
                                        </div>
                                    </div>

                                    {/* Member Certificates log */}
                                    <div className="border-t border-slate-100 pt-6">
                                        <h4 className="text-xs font-bold uppercase tracking-wider text-slate-400">Generated Certificates</h4>
                                        <div className="mt-3 grid gap-2.5">
                                            {memberDetails.user.certificates?.length ? memberDetails.user.certificates.map(cert => (
                                                <div key={cert.id} className="flex justify-between items-center bg-slate-50 rounded-xl px-3.5 py-2.5 text-xs">
                                                    <div>
                                                        <span className="font-bold text-slate-800">{cert.title}</span>
                                                        <p className="text-[10px] text-emerald-500 font-bold uppercase">{cert.status}</p>
                                                    </div>
                                                    <a 
                                                        href={`/admin/certificates/${cert.id}/preview`} 
                                                        target="_blank"
                                                        rel="noreferrer"
                                                        className="text-[10px] font-bold text-emerald-600 hover:underline"
                                                    >
                                                        Preview
                                                    </a>
                                                </div>
                                            )) : <p className="text-[11px] font-semibold text-slate-400 p-2 italic">No certificates issued yet.</p>}
                                        </div>
                                    </div>
                                </div>
                            ) : null}
                        </div>

                        <div className="mt-8 border-t border-slate-100 pt-4">
                            <button 
                                onClick={() => setSelectedMemberId(null)}
                                className="w-full justify-center rounded-xl bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100"
                            >
                                Close Panel Workspace
                            </button>
                        </div>
                    </div>
                </div>
            )}
        </div>
    )
}
