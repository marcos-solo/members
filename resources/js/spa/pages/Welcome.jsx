import { Link } from 'react-router-dom'

const MEMBERSHIPS = [
    {
        type: 'student',
        name: 'Student',
        price: '1,500',
        description: 'Undergraduate/TVET in relevant discipline',
        benefits: ['Discounted courses', 'Mentorship and labs', 'Community events']
    },
    {
        type: 'affiliate',
        name: 'Affiliate',
        price: '8,000',
        description: 'Advisory members or moving toward full membership',
        benefits: ['Network access', 'Events & briefings', 'Learning materials']
    },
    {
        type: 'professional',
        name: 'Professional',
        price: '5,000',
        description: '>= 3 years in relevant practice',
        benefits: ['Member directory', 'Standards working groups', 'Preferential rates']
    },
    {
        type: 'fellow',
        name: 'Fellow',
        price: '15,000',
        period: '2 years',
        description: 'For established members with outstanding contributions',
        benefits: ['Recognition & leadership', 'Program governance', 'Speaking opportunities']
    },
    {
        type: 'corporate',
        name: 'Corporate',
        price: '30,000',
        description: 'Organizations aligned with SOFSREA\'s mandate',
        benefits: ['Staff training discounts', 'Joint events & briefings', 'Visibility & collaboration']
    }
]

export default function Welcome() {
    return (
        <div className="min-h-screen bg-gradient-to-b from-slate-50 to-white">
            {/* Header */}
            <header className="sticky top-0 z-50 border-b border-slate-100 bg-white/80 backdrop-blur-xl">
                <div className="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    {/* Logo */}
                    <div className="flex items-center gap-3">
                        <div className="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-tr from-green-600 to-emerald-600 text-white shadow-lg shadow-green-600/30">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" strokeWidth="2.5" stroke="currentColor" className="w-5 h-5">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                            </svg>
                        </div>
                        <div>
                            <h1 className="text-xl font-bold tracking-tight text-slate-900 flex items-center gap-1.5">
                                Memba <span className="h-2 w-2 rounded-full bg-emerald-600"></span>
                            </h1>
                            <p className="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Portal</p>
                        </div>
                    </div>

                    {/* Auth Buttons */}
                    <div className="flex items-center gap-3">
                        <Link
                            to="/login"
                            className="px-6 py-2.5 text-sm font-semibold text-slate-600 hover:text-slate-900 transition-colors"
                        >
                            Sign In
                        </Link>
                        <Link
                            to="/register"
                            className="px-6 py-2.5 rounded-lg bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold hover:shadow-lg hover:shadow-green-600/20 transition-all duration-300 text-sm"
                        >
                            Get Started
                        </Link>
                    </div>
                </div>
            </header>

            {/* Hero Section */}
            <section className="relative overflow-hidden py-20 sm:py-32 lg:py-40">
                {/* Decorative elements */}
                <div className="absolute top-0 left-1/4 -z-10 h-96 w-96 rounded-full bg-green-200/40 blur-3xl pointer-events-none"></div>
                <div className="absolute top-20 right-1/4 -z-10 h-96 w-96 rounded-full bg-emerald-200/30 blur-3xl pointer-events-none"></div>

                <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                    <div className="text-center max-w-3xl mx-auto">
                        <h2 className="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-slate-900 mb-6">
                            Welcome to SOFSREA
                        </h2>
                        <p className="text-lg sm:text-xl text-slate-600 mb-8">
                            The Society of Forensic Science and Forensic Anthropology of East Africa - Where innovation meets expertise in forensic excellence.
                        </p>
                        <div className="flex gap-4 justify-center flex-wrap">
                            <Link
                                to="/register"
                                className="px-8 py-3 rounded-lg bg-gradient-to-r from-green-600 to-emerald-600 text-white font-semibold hover:shadow-lg hover:shadow-green-600/20 transition-all duration-300"
                            >
                                Join as Member
                            </Link>
                            <button
                                onClick={() => document.getElementById('membership').scrollIntoView({ behavior: 'smooth' })}
                                className="px-8 py-3 rounded-lg border border-slate-300 text-slate-700 font-semibold hover:bg-slate-50 transition-all duration-300"
                            >
                                Learn More
                            </button>
                        </div>
                    </div>
                </div>
            </section>

            {/* Membership Section */}
            <section id="membership" className="py-16 bg-slate-50">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div className="text-center mb-12">
                        <h2 className="text-3xl font-bold text-gray-800">Choose Your Membership</h2>
                        <p className="text-gray-600 mt-2">Select the membership level that fits your profile</p>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        {MEMBERSHIPS.map((membership) => (
                            <div key={membership.type} className="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100 flex flex-col">
                                <div className="p-8 flex-1 flex flex-col">
                                    <div className="text-center mb-6 flex-1">
                                        <h3 className="text-2xl font-bold text-gray-800 mb-2">{membership.name}</h3>
                                        <div className="text-green-600">
                                            <span className="text-3xl font-bold">KSh {membership.price}</span>
                                            <span className="text-gray-500"> / {membership.period || 'year'}</span>
                                        </div>
                                        <p className="text-gray-600 text-sm mt-2">{membership.description}</p>
                                    </div>

                                    <div className="space-y-4 mb-8">
                                        {membership.benefits.map((benefit, i) => (
                                            <div key={i} className="flex items-center">
                                                <svg className="w-5 h-5 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fillRule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clipRule="evenodd" />
                                                </svg>
                                                <span className="text-gray-700">{benefit}</span>
                                            </div>
                                        ))}
                                    </div>

                                    <Link
                                        to={`/register?type=${membership.type}`}
                                        className="block w-full bg-green-600 text-white py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors duration-300 text-center"
                                    >
                                        Apply Now
                                    </Link>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </section>


        </div>
    )
}
