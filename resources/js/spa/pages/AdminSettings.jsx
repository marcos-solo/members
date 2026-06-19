export default function AdminSettings() {
    return (
        <div className="space-y-6">
            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 className="text-2xl font-bold text-slate-900">Admin Settings</h2>
                        <p className="mt-2 text-sm text-slate-500">
                            A simple admin control panel for account preferences and portal settings.
                        </p>
                    </div>
                    <div className="rounded-3xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700 border border-emerald-100">
                        Green portal theme active
                    </div>
                </div>
            </div>

            <div className="grid gap-4 sm:grid-cols-2">
                <div className="rounded-3xl border border-emerald-100 bg-emerald-50 p-5">
                    <h3 className="text-sm font-semibold text-emerald-700">Account access</h3>
                    <p className="mt-3 text-sm text-slate-600">Update your admin login details, email, and portal preferences in one place.</p>
                </div>
                <div className="rounded-3xl border border-slate-200 bg-white p-5">
                    <h3 className="text-sm font-semibold text-slate-900">Portal status</h3>
                    <p className="mt-3 text-sm text-slate-600">Your admin portal is styled to match the main user theme with a clean, bright layout.</p>
                </div>
            </div>

            <div className="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                <h3 className="text-lg font-semibold text-slate-900">Quick actions</h3>
                <div className="mt-4 grid gap-3 sm:grid-cols-3">
                    <div className="rounded-3xl border border-emerald-100 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">
                        Branding theme
                    </div>
                    <div className="rounded-3xl border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-900">
                        Notification settings
                    </div>
                    <div className="rounded-3xl border border-slate-200 bg-white p-4 text-sm font-semibold text-slate-900">
                        Session management
                    </div>
                </div>
            </div>
        </div>
    )
}
