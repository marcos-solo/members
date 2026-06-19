import { Link } from 'react-router-dom'

export default function NotFound() {
    return (
        <div className="min-h-screen flex items-center justify-center px-4 py-20">
            <div className="rounded-3xl border border-slate-200 bg-white p-8 text-center shadow-sm max-w-md">
                <div className="text-6xl font-bold text-slate-900 mb-4">404</div>
                <h2 className="text-2xl font-semibold text-slate-900">Page Not Found</h2>
                <p className="mt-3 text-sm text-slate-500">The page you're looking for doesn't exist. It might have been moved or deleted.</p>
                <div className="flex gap-4 mt-8 justify-center flex-wrap">
                    <Link to="/" className="inline-flex rounded-lg bg-slate-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                        Go Home
                    </Link>
                    <Link to="/dashboard" className="inline-flex rounded-lg bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                        Go to Dashboard
                    </Link>
                </div>
            </div>
        </div>
    )
}
