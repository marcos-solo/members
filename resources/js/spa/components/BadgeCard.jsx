export default function BadgeCard({ badge, onClick }) {
    const colorThemes = {
        green: {
            bg: 'bg-emerald-50 text-emerald-700 border-emerald-100',
            badge: 'bg-gradient-to-tr from-emerald-500 to-teal-600 shadow-emerald-500/20',
            glow: 'group-hover:shadow-emerald-500/10',
            svg: (
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A5.906 5.906 0 0 1 1.152 7.03L3.89 3.63a5.906 5.906 0 0 1 4.672-2.13h6.876a5.906 5.906 0 0 1 4.672 2.13l2.738 3.4a5.906 5.906 0 0 1-1.008 7.674 50.638 50.638 0 0 0-2.658.813m-15.482 0A50.71 50.71 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M12 13.489v-3.04" />
                </svg>
            )
        },
        blue: {
            bg: 'bg-sky-50 text-sky-700 border-sky-100',
            badge: 'bg-gradient-to-tr from-indigo-500 to-blue-600 shadow-indigo-500/20',
            glow: 'group-hover:shadow-indigo-500/10',
            svg: (
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M20.25 14.15v4.25c0 .621-.504 1.125-1.125 1.125H4.875A1.125 1.125 0 0 1 3.75 18.399v-4.25m16.5 0V6a2.25 2.25 0 0 0-2.25-2.25H6A2.25 2.25 0 0 0 3.75 6v8.15m16.5 0-5.387-4.25a2.25 2.25 0 0 0-2.81 0L3.75 14.15m11.129-4.25L12 9.75M8.25 9.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM15.75 9.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z" />
                </svg>
            )
        },
        purple: {
            bg: 'bg-purple-50 text-purple-700 border-purple-100',
            badge: 'bg-gradient-to-tr from-purple-500 to-indigo-600 shadow-purple-500/20',
            glow: 'group-hover:shadow-purple-500/10',
            svg: (
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-6.75a1.125 1.125 0 0 0-1.125 1.125v3.375m9 0h-9M9 10.5H8.25c-.621 0-1.125-.504-1.125-1.125v-1.5c0-.621.504-1.125 1.125-1.125H9M15 10.5h.75c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H15M3 5.625c0-.621.504-1.125 1.125-1.125h15.75c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 0 1 3 7.125v-1.5Z" />
                </svg>
            )
        },
        orange: {
            bg: 'bg-amber-50 text-amber-800 border-amber-100',
            badge: 'bg-gradient-to-tr from-amber-500 to-orange-600 shadow-amber-500/20',
            glow: 'group-hover:shadow-amber-500/10',
            svg: (
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-1.958-.659-1.171-.879-1.171-2.303 0-3.182 1.172-.879 3.07-.879 4.242 0 .88.66.88 1.83 0 2.489L15 9.75" />
                </svg>
            )
        },
        default: {
            bg: 'bg-slate-50 text-slate-700 border-slate-100',
            badge: 'bg-gradient-to-tr from-slate-500 to-slate-600 shadow-slate-500/20',
            glow: 'group-hover:shadow-slate-500/10',
            svg: (
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2" stroke="currentColor" className="w-5 h-5">
                    <path strokeLinecap="round" strokeLinejoin="round" d="M11.48 3.499c.198-.39.613-.649 1.05-.649s.853.259 1.051.65l2.062 4.053 4.56.643c.433.061.78.368.895.776.115.408-.004.848-.309 1.144L17.51 13.4l.793 4.417c.075.42-.097.848-.445 1.096-.347.248-.8.272-1.172.062L12.5 16.9l-4.186 2.073c-.372.21-.825.186-1.172-.062-.348-.248-.52-.676-.445-1.096l.792-4.417-3.284-3.11c-.305-.296-.424-.736-.31-1.144.116-.408.463-.715.896-.776l4.56-.643 2.063-4.053Z" />
                </svg>
            )
        }
    }

    const theme = colorThemes[badge.color] || colorThemes.default

    return (
        <div 
            onClick={() => onClick && onClick(badge)}
            className={`group relative flex flex-col justify-between rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl ${theme.glow} cursor-pointer`}
        >
            <div>
                <div className="flex items-start justify-between gap-4">
                    <div className={`flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-white shadow-md ${theme.badge} transition-transform duration-300 group-hover:scale-110`}>
                        {theme.svg}
                    </div>
                    <span className={`inline-flex items-center rounded-full border px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider ${theme.bg}`}>
                        {badge.type}
                    </span>
                </div>

                <div className="mt-4">
                    <h3 className="font-bold text-slate-800 tracking-tight text-sm group-hover:text-emerald-600 transition-colors duration-200">{badge.name}</h3>
                    <p className="mt-1 text-xs text-slate-400 line-clamp-2 leading-relaxed">{badge.description}</p>
                </div>
            </div>

            <div className="mt-6 flex items-center justify-between border-t border-slate-50 pt-3 text-[11px] font-semibold text-slate-400">
                <span className="flex items-center gap-1">
                    <span className="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    {badge.status}
                </span>
                <span>{badge.awarded_at ? new Date(badge.awarded_at).toLocaleDateString(undefined, {month: 'short', day: 'numeric', year: 'numeric'}) : 'No date'}</span>
            </div>
        </div>
    )
}
