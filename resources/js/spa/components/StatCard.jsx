export default function StatCard({ title, value, label, accent = 'bg-emerald-500', icon }) {
    return (
        <div className="group relative rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-emerald-500/5">
            {/* Glowing Hover backdrop */}
            <div className="absolute inset-0 rounded-2xl bg-gradient-to-tr from-emerald-500/5 to-teal-500/5 opacity-0 transition-opacity duration-300 group-hover:opacity-100"></div>

            <div className="relative flex items-center justify-between">
                <div>
                    <p className="text-xs font-bold uppercase tracking-wider text-slate-400">{title}</p>
                    <p className="mt-3 text-4xl font-extrabold text-slate-800 tracking-tight">{value}</p>
                </div>
                <div className={`flex h-12 w-12 items-center justify-center rounded-xl text-white shadow-md ${accent} transition-transform duration-300 group-hover:scale-110`}>
                    {icon ? icon : (
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-6 h-6">
                            <path strokeLinecap="round" strokeLinejoin="round" d="M10.5 6a7.5 7.5 0 1 0 7.5 7.5h-7.5V6Z" />
                            <path strokeLinecap="round" strokeLinejoin="round" d="M13.5 10.5H21A7.5 7.5 0 0 0 13.5 3v7.5Z" />
                        </svg>
                    )}
                </div>
            </div>
            
            <div className="relative mt-4 flex items-center gap-2">
                <span className="inline-flex items-center rounded-full bg-slate-50 px-2.5 py-1 text-[11px] font-bold text-slate-500 border border-slate-100">
                    {label}
                </span>
            </div>
        </div>
    )
}
