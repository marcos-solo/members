import { useState } from 'react'
import { useNavigate, useSearchParams } from 'react-router-dom'
import { csrfToken } from '../utils/http'

const MEMBERSHIPS = {
    student: { name: 'Student', price: 1500, description: 'Undergraduate/TVET in relevant discipline' },
    affiliate: { name: 'Affiliate', price: 8000, description: 'Advisory members or moving toward full membership' },
    professional: { name: 'Professional', price: 5000, description: '>= 3 years in relevant practice' },
    fellow: { name: 'Fellow', price: 15000, description: 'For established members with outstanding contributions', duration: '2 years' },
    corporate: { name: 'Corporate', price: 30000, description: 'Organizations aligned with SOFSREA\'s mandate' },
}

export default function Register() {
    const navigate = useNavigate()
    const [searchParams] = useSearchParams()
    const [name, setName] = useState('')
    const [email, setEmail] = useState('')
    const [password, setPassword] = useState('')
    const [passwordConfirmation, setPasswordConfirmation] = useState('')
    const [membershipType, setMembershipType] = useState(searchParams.get('type') || '')
    const [loading, setLoading] = useState(false)
    const [error, setError] = useState('')
    const [fieldErrors, setFieldErrors] = useState({})

    const handleSubmit = async (e) => {
        e.preventDefault()
        setError('')
        setFieldErrors({})
        setLoading(true)

        try {
            const response = await fetch('/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken(),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    name,
                    email,
                    password,
                    password_confirmation: passwordConfirmation,
                    membership_type: membershipType,
                })
            })

            if (response.ok) {
                window.location.href = '/dashboard'
            } else {
                const data = await response.json()
                if (data.errors) {
                    setFieldErrors(data.errors)
                } else {
                    setError(data.message || 'Registration failed. Please try again.')
                }
            }
        } catch (err) {
            setError('An error occurred. Please try again.')
            console.error(err)
        } finally {
            setLoading(false)
        }
    }

    const selectedMembership = membershipType ? MEMBERSHIPS[membershipType] : null

    return (
        <div className="min-h-screen flex items-center justify-center py-12 px-4">
            <div className="max-w-4xl w-full">
                <div className="text-center mb-8">
                    <h2 className="text-3xl font-bold text-gray-800">Join SOFSREA</h2>
                    <p className="text-gray-600 mt-2">Create your account and choose your membership</p>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    {/* Registration Form */}
                    <div className="bg-white rounded-xl shadow-lg p-8">
                        {error && (
                            <div className="mb-4 p-3 bg-red-100 border border-red-200 text-red-700 rounded-lg">
                                {error}
                            </div>
                        )}

                        <form onSubmit={handleSubmit}>
                            {selectedMembership && (
                                <div className="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                                    <div className="flex items-center justify-between">
                                        <div>
                                            <h3 className="text-lg font-semibold text-green-800">
                                                Registering for: {selectedMembership.name} Membership
                                            </h3>
                                            <p className="text-green-600 text-sm">{selectedMembership.description}</p>
                                            <p className="text-green-700 font-bold mt-2">
                                                Price: KSh {selectedMembership.price.toLocaleString()} /{' '}
                                                {selectedMembership.duration || 'year'}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            )}

                            {!selectedMembership && (
                                <div className="mb-6">
                                    <label htmlFor="membership_type" className="block text-sm font-medium text-gray-700 mb-2">
                                        Membership Type
                                    </label>
                                    <select
                                        id="membership_type"
                                        value={membershipType}
                                        onChange={(e) => setMembershipType(e.target.value)}
                                        className="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                        required
                                    >
                                        <option value="">Select Membership Type</option>
                                        {Object.entries(MEMBERSHIPS).map(([key, value]) => (
                                            <option key={key} value={key}>
                                                {value.name} (KSh {value.price.toLocaleString()}/{value.duration || 'year'})
                                            </option>
                                        ))}
                                    </select>
                                    {fieldErrors.membership_type && (
                                        <p className="text-red-500 text-sm mt-1">{fieldErrors.membership_type}</p>
                                    )}
                                </div>
                            )}

                            {/* Name */}
                            <div className="mb-6">
                                <label htmlFor="name" className="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name
                                </label>
                                <input
                                    id="name"
                                    type="text"
                                    value={name}
                                    onChange={(e) => setName(e.target.value)}
                                    className="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    required
                                    autoFocus
                                    autoComplete="name"
                                />
                                {fieldErrors.name && (
                                    <p className="text-red-500 text-sm mt-1">{fieldErrors.name}</p>
                                )}
                            </div>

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
                                    autoComplete="username"
                                />
                                {fieldErrors.email && (
                                    <p className="text-red-500 text-sm mt-1">{fieldErrors.email}</p>
                                )}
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
                                    autoComplete="new-password"
                                />
                                {fieldErrors.password && (
                                    <p className="text-red-500 text-sm mt-1">{fieldErrors.password}</p>
                                )}
                            </div>

                            {/* Confirm Password */}
                            <div className="mb-6">
                                <label htmlFor="password_confirmation" className="block text-sm font-medium text-gray-700 mb-2">
                                    Confirm Password
                                </label>
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    value={passwordConfirmation}
                                    onChange={(e) => setPasswordConfirmation(e.target.value)}
                                    className="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                    required
                                    autoComplete="new-password"
                                />
                            </div>

                            <div className="flex items-center justify-between mt-6">
                                <a
                                    href="/login"
                                    className="text-sm text-green-600 hover:text-green-800 font-medium"
                                >
                                    Already have an account? Login here
                                </a>

                                <button
                                    type="submit"
                                    disabled={loading}
                                    className="bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition-colors duration-300 disabled:bg-gray-400"
                                >
                                    {loading ? 'Creating...' : 'Create Account'}
                                </button>
                            </div>
                        </form>
                    </div>

                    {/* Membership Benefits Sidebar */}
                    <div className="space-y-6">
                        <div className="bg-green-50 border border-green-200 rounded-xl p-6">
                            <h3 className="text-xl font-bold text-green-700 mb-4">Why Join SOFSREA?</h3>
                            <div className="space-y-4">
                                <div className="flex items-start">
                                    <svg className="w-5 h-5 text-green-600 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
                                    </svg>
                                    <div>
                                        <h4 className="font-semibold text-gray-800">Professional Network</h4>
                                        <p className="text-gray-600 text-sm">Connect with forensic experts worldwide</p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <svg className="w-5 h-5 text-green-600 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10.5 1.5H5.75A2.25 2.25 0 003.5 3.75v12.5A2.25 2.25 0 005.75 18.5h8.5a2.25 2.25 0 002.25-2.25V6.5m-11-2h5m0 5h-5m7-5v5m2 6.5h3" />
                                    </svg>
                                    <div>
                                        <h4 className="font-semibold text-gray-800">Continuous Learning</h4>
                                        <p className="text-gray-600 text-sm">Access to latest research and training</p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <svg className="w-5 h-5 text-green-600 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                    <div>
                                        <h4 className="font-semibold text-gray-800">Professional Recognition</h4>
                                        <p className="text-gray-600 text-sm">Get certified and recognized in your field</p>
                                    </div>
                                </div>
                                <div className="flex items-start">
                                    <svg className="w-5 h-5 text-green-600 mr-3 mt-1 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M4.293 15.707a1 1 0 010-1.414l5-5a1 1 0 011.414 0l5 5a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414 0z" clipRule="evenodd" />
                                    </svg>
                                    <div>
                                        <h4 className="font-semibold text-gray-800">Career Support</h4>
                                        <p className="text-gray-600 text-sm">Mentorship and career advancement opportunities</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Quick Info */}
                        <div className="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                            <h3 className="text-lg font-bold text-gray-800 mb-4">Need Help?</h3>
                            <p className="text-gray-600 text-sm mb-4">
                                If you have questions about membership types or registration, contact our support team.
                            </p>
                            <div className="space-y-2 text-sm">
                                <div className="flex items-center">
                                    <svg className="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z" />
                                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z" />
                                    </svg>
                                    <span>support@sofsrea.org</span>
                                </div>
                                <div className="flex items-center">
                                    <svg className="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773c.346.854.847 1.64 1.479 2.27.632.632 1.417 1.133 2.27 1.479l.773-1.548a1 1 0 011.06-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2.693A7.993 7.993 0 013 9.307V6a1 1 0 01-1-1z" />
                                    </svg>
                                    <span>+254 700 123 456</span>
                                </div>
                                <div className="flex items-center">
                                    <svg className="w-5 h-5 text-green-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z" clipRule="evenodd" />
                                    </svg>
                                    <span>Mon-Fri: 9:00 AM - 5:00 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    )
}
