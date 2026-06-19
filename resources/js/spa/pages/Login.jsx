import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { csrfToken } from '../utils/http'

export default function Login() {
    const navigate = useNavigate()
    const [email, setEmail] = useState('')
    const [password, setPassword] = useState('')
    const [rememberMe, setRememberMe] = useState(false)
    const [loading, setLoading] = useState(false)
    const [error, setError] = useState('')

    const handleSubmit = async (e) => {
        e.preventDefault()
        setError('')
        setLoading(true)

        try {
            const response = await fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    email,
                    password,
                    remember: rememberMe,
                })
            })

            if (response.ok) {
                window.location.href = '/dashboard'
            } else {
                const data = await response.json()
                setError(data.message || 'Login failed. Please try again.')
            }
        } catch (err) {
            setError('An error occurred. Please try again.')
            console.error(err)
        } finally {
            setLoading(false)
        }
    }

    return (
        <div className="min-h-screen flex items-center justify-center py-12 px-4">
            <div className="max-w-4xl w-full">
                <div className="text-center mb-8">
                    <h2 className="text-3xl font-bold text-gray-800">Welcome Back to SOFSREA</h2>
                    <p className="text-gray-600 mt-2">Sign in to access your membership benefits</p>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {/* Login Form */}
                    <div className="bg-white rounded-xl shadow-lg p-8">
                        {error && (
                            <div className="mb-4 p-3 bg-red-100 border border-red-200 text-red-700 rounded-lg">
                                {error}
                            </div>
                        )}

                        <form onSubmit={handleSubmit}>
                            {/* Email Address */}
                            <div className="mb-6">
                                <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address
                                </label>
                                <input
                                    id="email"
                                    type="email"
                                    value={email}
                                    onChange={(e) => setEmail(e.target.value)}
                                    className="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    required
                                    autoFocus
                                    autoComplete="username"
                                />
                            </div>

                            {/* Password */}
                            <div className="mb-6">
                                <label htmlFor="password" className="block text-sm font-medium text-gray-700 mb-2">
                                    Password
                                </label>
                                <input
                                    id="password"
                                    type="password"
                                    value={password}
                                    onChange={(e) => setPassword(e.target.value)}
                                    className="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    required
                                    autoComplete="current-password"
                                />
                            </div>

                            {/* Remember Me & Forgot Password */}
                            <div className="flex items-center justify-between mb-6">
                                <div className="flex items-center">
                                    <input
                                        id="remember_me"
                                        type="checkbox"
                                        checked={rememberMe}
                                        onChange={(e) => setRememberMe(e.target.checked)}
                                        className="h-4 w-4 text-green-600 focus:ring-green-500 border-gray-300 rounded"
                                    />
                                    <label htmlFor="remember_me" className="ml-2 text-sm text-gray-600">
                                        Remember me
                                    </label>
                                </div>

                                <a
                                    href="/forgot-password"
                                    className="text-sm text-green-600 hover:text-green-800 font-medium"
                                >
                                    Forgot password?
                                </a>
                            </div>

                            <button
                                type="submit"
                                disabled={loading}
                                className="w-full bg-green-600 text-white p-3 rounded-lg font-semibold hover:bg-green-700 transition-colors duration-300 mb-4 disabled:bg-gray-400"
                            >
                                {loading ? 'Signing in...' : 'Sign In'}
                            </button>

                            <div className="text-center">
                                <p className="text-gray-600 text-sm">
                                    Don't have an account?{' '}
                                    <a href="/register" className="text-green-600 hover:text-green-800 font-medium">
                                        Register here
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>

                    {/* Benefits Sidebar */}
                    <div className="space-y-6">
                        {/* Membership Benefits */}
                        <div className="bg-green-50 border border-green-200 rounded-xl p-6">
                            <h3 className="text-xl font-bold text-green-700 mb-4">Your Membership Benefits</h3>
                            <div className="space-y-4">
                                <div className="flex items-start">
                                    <svg className="w-5 h-5 text-green-600 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clipRule="evenodd" />
                                    </svg>
                                    <div>
                                        <h4 className="font-semibold text-gray-800">Research Access</h4>
                                        <p className="text-gray-600 text-sm">Access latest forensic research publications</p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <svg className="w-5 h-5 text-green-600 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v2h16V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h.01a1 1 0 100-2H6zm4 0a1 1 0 000 2h.01a1 1 0 100-2h-.01zm4 0a1 1 0 000 2h.01a1 1 0 100-2h-.01zm2 8a1 1 0 100-2h.01a1 1 0 100 2H16zM2 17a2 2 0 002 2h12a2 2 0 002-2v-1H2v1z" />
                                    </svg>
                                    <div>
                                        <h4 className="font-semibold text-gray-800">Events & Webinars</h4>
                                        <p className="text-gray-600 text-sm">Join exclusive member-only events</p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <svg className="w-5 h-5 text-green-600 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                                    </svg>
                                    <div>
                                        <h4 className="font-semibold text-gray-800">Professional Network</h4>
                                        <p className="text-gray-600 text-sm">Connect with forensic experts</p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <svg className="w-5 h-5 text-green-600 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <div>
                                        <h4 className="font-semibold text-gray-800">Certification</h4>
                                        <p className="text-gray-600 text-sm">Maintain professional certification status</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Quick Stats */}
                        <div className="bg-gray-50 border border-gray-200 rounded-xl p-6">
                            <h4 className="font-bold text-gray-800 mb-4">Our Community</h4>
                            <div className="grid grid-cols-2 gap-4">
                                <div className="text-center">
                                    <div className="text-2xl font-bold text-green-600">5,000+</div>
                                    <div className="text-gray-600 text-sm">Members</div>
                                </div>
                                <div className="text-center">
                                    <div className="text-2xl font-bold text-green-600">50+</div>
                                    <div className="text-gray-600 text-sm">Countries</div>
                                </div>
                                <div className="text-center">
                                    <div className="text-2xl font-bold text-green-600">200+</div>
                                    <div className="text-gray-600 text-sm">Research Papers</div>
                                </div>
                                <div className="text-center">
                                    <div className="text-2xl font-bold text-green-600">10+</div>
                                    <div className="text-gray-600 text-sm">Years</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    )
}
