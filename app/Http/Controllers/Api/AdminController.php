<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Badge;
use App\Models\Certificate;
use App\Models\Membership;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalMembers = User::count();
        $pendingApprovals = User::where('is_approved', false)->count();
        $approvedMembers = User::where('is_approved', true)->count();
        $totalBadges = Badge::count();
        $activeBadges = Badge::where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })->count();
        $totalCertificates = Certificate::count();
        $activeCertificates = Certificate::where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })->count();
        $expiringSoonCertificates = Certificate::where('status', 'active')
            ->where('expires_at', '<=', now()->addDays(30))
            ->where('expires_at', '>', now())
            ->count();
        $expiringSoonMemberships = User::where('membership_expires_at', '<=', now()->addDays(30))
            ->where('membership_expires_at', '>', now())
            ->whereNotNull('membership_type')
            ->count();
        $recentMembers = User::latest()->take(5)->get(['id', 'name', 'email', 'membership_type', 'created_at']);
        $recentBadgeAwards = Badge::with('user')->latest()->take(5)->get();
        $recentCertificateIssues = Certificate::with('user')->latest()->take(5)->get();
        $badgeTypesCount = Badge::distinct('type')->count('type');
        $certificateTypesCount = Certificate::distinct('type')->count('type');

        return response()->json([
            'stats' => [
                'totalMembers' => $totalMembers,
                'pendingApprovals' => $pendingApprovals,
                'approvedMembers' => $approvedMembers,
                'totalBadges' => $totalBadges,
                'activeBadges' => $activeBadges,
                'totalCertificates' => $totalCertificates,
                'activeCertificates' => $activeCertificates,
                'expiringSoonCertificates' => $expiringSoonCertificates,
                'expiringSoonMemberships' => $expiringSoonMemberships,
                'badgeTypesCount' => $badgeTypesCount,
                'certificateTypesCount' => $certificateTypesCount,
            ],
            'recentMembers' => $recentMembers,
            'recentBadgeAwards' => $recentBadgeAwards->map(fn($badge) => [
                'id' => $badge->id,
                'name' => $badge->name,
                'type' => $badge->type,
                'user' => $badge->user?->only(['id', 'name', 'email']),
                'awarded_at' => optional($badge->awarded_at)?->toISOString(),
            ]),
            'recentCertificateIssues' => $recentCertificateIssues->map(fn($certificate) => [
                'id' => $certificate->id,
                'title' => $certificate->title,
                'type' => $certificate->type,
                'user' => $certificate->user?->only(['id', 'name', 'email']),
                'issued_at' => optional($certificate->issued_at)?->toISOString(),
            ]),
        ]);
    }

    public function members(Request $request)
    {
        $users = User::latest()->paginate(10);

        return response()->json($users);
    }

    public function member($id)
    {
        $user = User::with(['membership', 'badges', 'certificates'])->findOrFail($id);

        return response()->json([
            'user' => $user,
            'memberships' => Membership::all(),
        ]);
    }

    public function updateMember(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'membership_type' => 'required|in:student,professional,fellow,lifetime',
            'is_approved' => 'boolean',
            'is_admin' => 'boolean',
        ]);

        if ($request->membership_type !== $user->membership_type) {
            $membership = Membership::where('type', $request->membership_type)->first();
            $expiresAt = $membership ? now()->addDays($membership->duration_days) : $user->membership_expires_at;
        } else {
            $expiresAt = $user->membership_expires_at;
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'membership_type' => $request->membership_type,
            'membership_expires_at' => $expiresAt,
            'is_approved' => $request->has('is_approved') ? $request->boolean('is_approved') : $user->is_approved,
            'is_admin' => $request->has('is_admin') ? $request->boolean('is_admin') : $user->is_admin,
        ]);

        return response()->json(['message' => 'Member updated successfully.', 'user' => $user]);
    }

    public function renewMembership($id)
    {
        $user = User::findOrFail($id);

        if ($user->membership_type) {
            $membership = Membership::where('type', $user->membership_type)->first();

            if ($membership) {
                $user->update(['membership_expires_at' => now()->addDays($membership->duration_days)]);
                return response()->json(['message' => 'Membership renewed successfully.', 'membership_expires_at' => $user->membership_expires_at]);
            }
        }

        return response()->json(['message' => 'Cannot renew membership - no membership type set.'], 422);
    }

    public function approveMember($id)
    {
        $user = User::findOrFail($id);
        
        // Check if user has paid
        if (!$user->hasPaid()) {
            return response()->json([
                'message' => 'Cannot approve member: Payment not completed. User must complete payment before approval.'
            ], 422);
        }
        
        $user->update(['is_approved' => true]);

        $this->createMembershipBadge($user);
        $this->createMembershipCertificate($user);

        return response()->json(['message' => 'Member approved successfully. Badge and certificate created.']);
    }

    public function badges()
    {
        $badges = Badge::with('user')->latest()->paginate(15);

        return response()->json($badges);
    }

    public function certificates()
    {
        $certificates = Certificate::with('user')->latest()->paginate(15);

        return response()->json($certificates);
    }

    public function memberBadges($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user->badges()->latest()->get());
    }

    public function memberCertificates($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user->certificates()->latest()->get());
    }

    private function createMembershipBadge(User $user)
    {
        $badgeData = [
            'student' => [
                'name' => 'Student Member',
                'description' => 'SOFSRA Student Membership Badge',
                'icon' => 'graduation-cap',
                'color' => 'green',
            ],
            'professional' => [
                'name' => 'Professional Member',
                'description' => 'SOFSRA Professional Membership Badge',
                'icon' => 'user-tie',
                'color' => 'blue',
            ],
            'fellow' => [
                'name' => 'Fellow Member',
                'description' => 'SOFSRA Fellow Membership Badge',
                'icon' => 'award',
                'color' => 'purple',
            ],
            'lifetime' => [
                'name' => 'Lifetime Member',
                'description' => 'SOFSRA Lifetime Membership Badge',
                'icon' => 'crown',
                'color' => 'orange',
            ],
        ];

        $type = $user->membership_type ?? 'student';
        $badgeInfo = $badgeData[$type] ?? $badgeData['student'];

        Badge::create([
            'user_id' => $user->id,
            'name' => $badgeInfo['name'],
            'type' => $type,
            'description' => $badgeInfo['description'],
            'icon' => $badgeInfo['icon'],
            'color' => $badgeInfo['color'],
            'awarded_at' => now(),
            'status' => 'active',
        ]);
    }

    private function createMembershipCertificate(User $user)
    {
        $certificateData = [
            'student' => [
                'title' => 'Student Membership Certificate',
                'description' => 'Certificate for SOFSRA student membership.',
            ],
            'professional' => [
                'title' => 'Professional Membership Certificate',
                'description' => 'Certificate for SOFSRA professional membership.',
            ],
            'fellow' => [
                'title' => 'Fellow Membership Certificate',
                'description' => 'Certificate for SOFSRA fellow membership.',
            ],
            'lifetime' => [
                'title' => 'Lifetime Membership Certificate',
                'description' => 'Certificate for SOFSRA lifetime membership.',
            ],
        ];

        $type = $user->membership_type ?? 'student';
        $certificateInfo = $certificateData[$type] ?? $certificateData['student'];

        Certificate::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $certificateInfo['title'],
            'description' => $certificateInfo['description'],
            'issued_at' => now(),
            'status' => 'active',
        ]);
    }
}
