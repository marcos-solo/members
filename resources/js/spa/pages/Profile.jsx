import { useEffect, useState } from 'react'
import { fetchJson, csrfToken } from '../utils/http'

export default function Profile() {
    const [user, setUser] = useState(null)
    const [loading, setLoading] = useState(true)
    const [error, setError] = useState(null)
    const [message, setMessage] = useState(null)
    const [form, setForm] = useState({ name: '', email: '' })

    useEffect(() => {
        fetchJson('/api/profile')
            .then((result) => {
                setUser(result.user)
                setForm({ name: result.user.name, email: result.user.email })
                setLoading(false)
            })
            .catch((err) => {
                setError(err.message)
                setLoading(false)
            })
    }, [])

    const submit = async (event) => {
        event.preventDefault()
        setMessage(null)
        setError(null)

        try {
            const payload = await fetchJson('/api/profile', {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': csrfToken(),
                },
                body: JSON.stringify(form),
            })

            setUser(payload.user)
            setMessage(payload.message)
        } catch (err) {
            setError(err.message)
        }
    }

    if (loading) {
        return <div className="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">Loading profile...</div>
    }

    return (
        <div className="space-y-6">
            <div className="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                <h2 className="text-2xl font-semibold text-slate-900">Profile</h2>
                <p className="mt-2 text-sm text-slate-500">Update your account details and membership information.</p>
            </div>

            <div className="grid gap-6 lg:grid-cols-[1.3fr_0.7fr]">
                <form onSubmit={submit} className="space-y-6 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    {message && <div className="rounded-2xl bg-emerald-50 p-4 text-sm text-emerald-700">{message}</div>}
                    {error && <div className="rounded-2xl bg-rose-50 p-4 text-sm text-rose-700">{error}</div>}
                     <div>
                        <label className="block text-sm font-medium text-slate-700">Name</label>
                        <input
                            value={form.name}
                            onChange={(event) => setForm({ ...form, name: event.target.value })}
                            className="mt-2 block w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                        />
                    </div>
                    <div>
                        <label className="block text-sm font-medium text-slate-700">Email</label>
                        <input
                            type="email"
                            value={form.email}
                            onChange={(event) => setForm({ ...form, email: event.target.value })}
                            className="mt-2 block w-full rounded-3xl border border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-100"
                        />
                    </div>
                    <button className="inline-flex items-center justify-center rounded-3xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Save changes
                    </button>
                </form>

                <div className="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm">
                    <p className="text-sm font-semibold text-slate-900">Account summary</p>
                    <div className="mt-4 space-y-3 text-sm text-slate-600">
                        <div className="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                            <span>Membership type</span>
                            <strong>{user.membership_type ?? 'None'}</strong>
                        </div>
                        <div className="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                            <span>Membership expires</span>
                            <strong>{user.membership_expires_at ? new Date(user.membership_expires_at).toLocaleDateString() : 'Never'}</strong>
                        </div>
                        <div className="flex items-center justify-between rounded-2xl bg-slate-50 p-4">
                            <span>Approved</span>
                            <strong>{user.is_approved ? 'Yes' : 'No'}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    )
}
