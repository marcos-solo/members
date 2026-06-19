<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Membership;
use Carbon\Carbon;

class CustomRegisterController extends Controller  // Changed from RegisterController
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $membershipType = $request->type ?? 'student';
        $membership = Membership::where('type', $membershipType)->first();
        
        // If membership type doesn't exist, default to student
        if (!$membership) {
            $membershipType = 'student';
            $membership = Membership::where('type', 'student')->first();
        }
        
        return view('auth.register', [
            'membershipType' => $membershipType,
            'membership' => $membership
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'membership_type' => ['required', 'string', 'in:student,affiliate,professional,fellow,corporate'],
        ]);

        // Get the selected membership
        $membership = Membership::where('type', $request->membership_type)->firstOrFail();
        
        // Calculate expiration date
        $expiresAt = Carbon::now()->addDays($membership->duration_days);
        
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'membership_type' => $request->membership_type,
            'membership_expires_at' => $expiresAt,
            'is_approved' => false, // User starts as not approved
        ]);

        event(new Registered($user));

        Auth::login($user);

        // Redirect to payment page instead of dashboard
        return redirect('/dashboard?showPayment=true');
    }
}