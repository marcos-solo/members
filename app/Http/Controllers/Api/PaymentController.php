<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    private $paystackUrl = 'https://api.paystack.co';
    private $paystackSecretKey;

    public function __construct()
    {
        $this->paystackSecretKey = config('services.paystack.secret_key');
    }

    /**
     * Initiate payment for membership
     */
    public function initiate(Request $request)
    {
        $request->validate([
            'membership_type' => 'required|string|in:student,affiliate,professional,fellow,corporate',
        ]);

        $user = auth()->user();
        
        // Check if user already has a successful payment
        $existingPayment = $user->payments()
            ->where('status', 'success')
            ->latest()
            ->first();

        if ($existingPayment && $existingPayment->isPaid()) {
            return response()->json([
                'message' => 'You have already completed payment. Awaiting admin approval.',
                'payment' => $existingPayment
            ], 422);
        }

        // Get membership details
        $membership = \App\Models\Membership::where('type', $request->membership_type)->firstOrFail();

        // Create payment record
        $reference = 'MEMBA_' . $user->id . '_' . Str::random(12) . '_' . time();
        
        $payment = Payment::create([
            'user_id' => $user->id,
            'amount' => $membership->price,
            'currency' => 'KES',
            'status' => 'pending',
            'reference' => $reference,
            'payment_method' => 'paystack',
        ]);

        // Initialize Paystack payment
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->paystackSecretKey,
            'Content-Type' => 'application/json',
        ])->post($this->paystackUrl . '/transaction/initialize', [
            'email' => $user->email,
            'amount' => $membership->price * 100, // Paystack uses kobo
            'reference' => $reference,
            'callback_url' => route('api.payment.callback'),
            'metadata' => [
                'user_id' => $user->id,
                'membership_type' => $request->membership_type,
                'payment_id' => $payment->id,
            ]
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            // Update payment with Paystack details
            $payment->update([
                'access_code' => $data['data']['access_code'],
                'authorization_url' => $data['data']['authorization_url'],
            ]);

            return response()->json([
                'message' => 'Payment initialized successfully',
                'authorization_url' => $data['data']['authorization_url'],
                'reference' => $reference,
                'payment' => $payment
            ]);
        }

        $payment->delete();
        return response()->json([
            'message' => 'Failed to initialize payment',
            'error' => $response->json()
        ], 500);
    }

    /**
     * Verify payment status
     */
    public function verify($reference)
    {
        $payment = Payment::where('reference', $reference)->firstOrFail();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->paystackSecretKey,
        ])->get($this->paystackUrl . '/transaction/verify/' . $reference);

        if ($response->successful()) {
            $data = $response->json();
            
            if ($data['data']['status'] === 'success') {
                $payment->update([
                    'status' => 'success',
                    'paid_at' => now(),
                ]);

                return response()->json([
                    'message' => 'Payment verified successfully',
                    'payment' => $payment,
                    'status' => 'success'
                ]);
            } else {
                $payment->update(['status' => 'failed']);
                return response()->json([
                    'message' => 'Payment verification failed',
                    'status' => 'failed'
                ], 422);
            }
        }

        return response()->json([
            'message' => 'Could not verify payment',
            'error' => $response->json()
        ], 500);
    }

    /**
     * Payment callback from Paystack
     */
    public function callback(Request $request)
    {
        $reference = $request->query('reference');

        if (!$reference) {
            return response()->json(['message' => 'Invalid callback'], 422);
        }

        $payment = Payment::where('reference', $reference)->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment record not found'], 404);
        }

        // Verify with Paystack
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->paystackSecretKey,
        ])->get($this->paystackUrl . '/transaction/verify/' . $reference);

        if ($response->successful()) {
            $data = $response->json();
            
            if ($data['data']['status'] === 'success') {
                $payment->update([
                    'status' => 'success',
                    'paid_at' => now(),
                ]);

                // Redirect to dashboard with success message
                return redirect('/dashboard?payment=success&reference=' . $reference);
            }
        }

        return redirect('/dashboard?payment=failed');
    }

    /**
     * Get user's payment history
     */
    public function history()
    {
        $user = auth()->user();
        $payments = $user->payments()->latest()->paginate(10);

        return response()->json($payments);
    }

    /**
     * Check if user has paid for membership
     */
    public function checkPaymentStatus()
    {
        $user = auth()->user();
        $payment = $user->lastPayment()->first();

        return response()->json([
            'has_paid' => $user->hasPaid(),
            'is_approved' => $user->is_approved,
            'payment' => $payment ? [
                'id' => $payment->id,
                'amount' => $payment->amount,
                'status' => $payment->status,
                'paid_at' => $payment->paid_at,
                'reference' => $payment->reference,
            ] : null
        ]);
    }
}

