import { useState, useEffect } from 'react'
import axios from 'axios'

export default function Payment({ user, onPaymentComplete }) {
    const [loading, setLoading] = useState(false)
    const [error, setError] = useState(null)
    const [paymentStatus, setPaymentStatus] = useState(null)

    // Fetch payment status on mount
    useEffect(() => {
        checkPaymentStatus()
    }, [])

    const checkPaymentStatus = async () => {
        try {
            const response = await axios.get('/api/payment/status')
            setPaymentStatus(response.data)
        } catch (err) {
            console.error('Error checking payment status:', err)
        }
    }

    const initiatePayment = async () => {
        if (!user.membership_type) {
            setError('No membership type selected')
            return
        }

        setLoading(true)
        setError(null)

        try {
            const response = await axios.post('/api/payment/initiate', {
                membership_type: user.membership_type
            })

            if (response.data.authorization_url) {
                // Redirect to Paystack payment page
                window.location.href = response.data.authorization_url
            }
        } catch (err) {
            setError(err.response?.data?.message || 'Failed to initiate payment')
            setLoading(false)
        }
    }

    // If already paid, show success message
    if (paymentStatus?.has_paid && paymentStatus?.is_approved) {
        return (
            <div className="bg-green-50 border border-green-200 rounded-lg p-6">
                <div className="flex items-center gap-3 mb-4">
                    <svg className="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                    </svg>
                    <h3 className="text-lg font-semibold text-green-900">Payment Confirmed</h3>
                </div>
                <p className="text-green-700 mb-2">Your payment has been approved by admin.</p>
                <p className="text-sm text-green-600">Amount: KSh {paymentStatus.payment?.amount}</p>
            </div>
        )
    }

    if (paymentStatus?.has_paid && !paymentStatus?.is_approved) {
        return (
            <div className="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <div className="flex items-center gap-3 mb-4">
                    <svg className="w-6 h-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fillRule="evenodd" d="M18 5v8a2 2 0 01-2 2h-5l-5 4v-4H4a2 2 0 01-2-2V5a2 2 0 012-2h12a2 2 0 012 2zm-11-1a1 1 0 100-2 1 1 0 000 2zm3 1a1 1 0 11-2 0 1 1 0 012 0zm3-1a1 1 0 100-2 1 1 0 000 2z" clipRule="evenodd" />
                    </svg>
                    <h3 className="text-lg font-semibold text-blue-900">Payment Received</h3>
                </div>
                <p className="text-blue-700">Your payment has been received successfully!</p>
                <p className="text-blue-600 text-sm mt-2">Amount: KSh {paymentStatus.payment?.amount}</p>
                <p className="text-blue-600 text-sm">Reference: {paymentStatus.payment?.reference}</p>
                <p className="text-blue-700 mt-4 font-medium">Awaiting admin approval...</p>
            </div>
        )
    }

    // Show payment form
    return (
        <div className="bg-white rounded-lg border border-gray-200 p-6 max-w-md">
            <h3 className="text-xl font-bold text-gray-900 mb-2">Complete Payment</h3>
            <p className="text-gray-600 text-sm mb-6">
                To complete your registration and become a verified member, please complete the payment below.
            </p>

            {error && (
                <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                    {error}
                </div>
            )}

            <div className="bg-gray-50 rounded-lg p-4 mb-6">
                <div className="flex justify-between items-center mb-3">
                    <span className="text-gray-700 font-medium">Membership Type:</span>
                    <span className="text-gray-900 font-semibold capitalize">{user.membership_type}</span>
                </div>
                <div className="flex justify-between items-center border-t pt-3">
                    <span className="text-gray-700 font-medium">Amount to Pay:</span>
                    <span className="text-lg font-bold text-green-600">
                        KSh {user.membership?.price || 'Loading...'}
                    </span>
                </div>
            </div>

            <button
                onClick={initiatePayment}
                disabled={loading}
                className="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-3 rounded-lg font-semibold hover:shadow-lg hover:shadow-green-600/20 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
            >
                {loading ? 'Processing...' : 'Pay with Paystack'}
            </button>

            <p className="text-xs text-gray-500 text-center mt-4">
                Your payment is secured by Paystack. You will not be approved until payment is verified.
            </p>
        </div>
    )
}
