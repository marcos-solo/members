<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $user->load(['membership']);

        $badges = $user->activeBadges()->get();
        $certificates = $user->activeCertificates()->get();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => $user->is_admin,
                'is_approved' => $user->is_approved,
                'membership_type' => $user->membership_type,
                'membership_expires_at' => optional($user->membership_expires_at)?->toISOString(),
                'has_active_membership' => $user->hasActiveMembership(),
                'has_paid' => $user->hasPaid(),
                'membership' => $user->membership?->only(['type', 'name', 'duration_days', 'description', 'price']),
            ],
            'badges' => $badges->map(fn($badge) => [
                'id' => $badge->id,
                'name' => $badge->name,
                'type' => $badge->type,
                'description' => $badge->description,
                'icon' => $badge->icon,
                'color' => $badge->color,
                'awarded_at' => optional($badge->awarded_at)?->toISOString(),
                'expires_at' => optional($badge->expires_at)?->toISOString(),
                'status' => $badge->status,
            ]),
            'certificates' => $certificates->map(fn($certificate) => [
                'id' => $certificate->id,
                'certificate_number' => $certificate->certificate_number,
                'type' => $certificate->type,
                'title' => $certificate->title,
                'description' => $certificate->description,
                'issued_at' => optional($certificate->issued_at)?->toISOString(),
                'expires_at' => optional($certificate->expires_at)?->toISOString(),
                'status' => $certificate->status,
            ]),
        ]);
    }
}
