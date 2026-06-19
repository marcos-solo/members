<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Membership;
use App\Models\Badge;
use App\Models\Certificate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Response;


class AdminController extends Controller
{
public function index()
{
    // Get real statistics from database
    $totalMembers = User::count();
    $pendingApprovals = User::where('is_approved', false)->count();
    
    // Use is_approved instead of is_active (since you don't have is_active column)
    $approvedMembers = User::where('is_approved', true)->count();
    
    $totalBadges = Badge::count();
    $activeBadges = Badge::where('status', 'active')
        ->where(function($query) {
            $query->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
        })->count();
    
    $totalCertificates = Certificate::count();
    $activeCertificates = Certificate::where('status', 'active')
        ->where(function($query) {
            $query->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
        })->count();
    
    // Get expiring certificates (within 30 days)
    $expiringSoonCertificates = Certificate::where('status', 'active')
        ->where('expires_at', '<=', now()->addDays(30))
        ->where('expires_at', '>', now())
        ->count();
    
    // Get expiring memberships (within 30 days)
    $expiringSoonMemberships = User::where('membership_expires_at', '<=', now()->addDays(30))
        ->where('membership_expires_at', '>', now())
        ->whereNotNull('membership_type')
        ->count();
    
    // Recent members (last 7 days)
    $recentMembers = User::where('created_at', '>=', now()->subDays(7))->count();
    
    // Membership distribution
    $membershipDistribution = User::select('membership_type', DB::raw('count(*) as count'))
        ->whereNotNull('membership_type')
        ->groupBy('membership_type')
        ->get()
        ->keyBy('membership_type');
    
    // Recent activities
    $recentRegistrations = User::latest()->take(5)->get();
    $recentBadgeAwards = Badge::with('user')->latest()->take(5)->get();
    $recentCertificateIssues = Certificate::with('user')->latest()->take(5)->get();
    
    // Badge types count
    $badgeTypesCount = Badge::distinct('type')->count('type');
    
    // Certificate types count
    $certificateTypesCount = Certificate::distinct('type')->count('type');
    
    return view('admin.dashboard', compact(
        'totalMembers',
        'pendingApprovals',
        'approvedMembers', // Changed from activeMembers
        'totalBadges',
        'activeBadges',
        'totalCertificates',
        'activeCertificates',
        'expiringSoonCertificates',
        'expiringSoonMemberships',
        'recentMembers',
        'membershipDistribution',
        'recentRegistrations',
        'recentBadgeAwards',
        'recentCertificateIssues',
        'badgeTypesCount',
        'certificateTypesCount'
    ));
}

    public function members()
    {
        // Get all users with pagination
        $users = User::latest()->paginate(10);
        
        // Count members by type
        $studentCount = User::where('membership_type', 'student')->count();
        $professionalCount = User::where('membership_type', 'professional')->count();
        $fellowCount = User::where('membership_type', 'fellow')->count();
        $lifetimeCount = User::where('membership_type', 'lifetime')->count();
        $totalMembers = User::whereNotNull('membership_type')->count();
        
        // Count members expiring soon (within 30 days)
        $expiringSoonCount = User::where('membership_expires_at', '<=', Carbon::now()->addDays(30))
                                ->where('membership_expires_at', '>', Carbon::now())
                                ->count();

        // Count pending approvals
        $pendingApprovalCount = User::where('is_approved', false)->count();

        // Membership icons and colors for display
        $membershipIcons = [
            'student' => 'graduation-cap',
            'professional' => 'user-tie',
            'fellow' => 'award',
            'lifetime' => 'crown'
        ];

        $membershipColors = [
            'student' => 'green',
            'professional' => 'blue',
            'fellow' => 'purple',
            'lifetime' => 'orange'
        ];

        return view('admin.members', compact(
            'users',
            'studentCount',
            'professionalCount',
            'fellowCount',
            'lifetimeCount',
            'totalMembers',
            'expiringSoonCount',
            'pendingApprovalCount',
            'membershipIcons',
            'membershipColors'
        ));
    }

    public function viewMember($id)
    {
        $user = User::findOrFail($id);
        $memberships = Membership::all();
        
        return view('admin.member-view', compact('user', 'memberships'));
    }

    public function editMember($id)
    {
        $user = User::findOrFail($id);
        $memberships = Membership::all();
        
        return view('admin.member-edit', compact('user', 'memberships'));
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

        // Calculate new expiration date if membership type changed
        if ($request->membership_type !== $user->membership_type) {
            $membership = Membership::where('type', $request->membership_type)->first();
            $expiresAt = Carbon::now()->addDays($membership->duration_days);
        } else {
            $expiresAt = $user->membership_expires_at;
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'membership_type' => $request->membership_type,
            'membership_expires_at' => $expiresAt,
            'is_approved' => $request->is_approved ?? $user->is_approved,
            'is_admin' => $request->is_admin ?? $user->is_admin,
        ]);

        return redirect()->route('admin.members')->with('success', 'Member updated successfully!');
    }

    public function renewMembership($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->membership_type) {
            $membership = Membership::where('type', $user->membership_type)->first();
            $newExpiry = Carbon::now()->addDays($membership->duration_days);
            
            $user->update([
                'membership_expires_at' => $newExpiry
            ]);
            
            return redirect()->route('admin.members')->with('success', 'Membership renewed successfully!');
        }
        
        return redirect()->route('admin.members')->with('error', 'Cannot renew membership - no membership type set.');
    }

    public function approveMember($id)
    {
        $user = User::findOrFail($id);
        
        // Update user approval status
        $user->update([
            'is_approved' => true
        ]);
        
        // Create membership badge
        $this->createMembershipBadge($user);
        
        // Create membership certificate
        $this->createMembershipCertificate($user);
        
        return redirect()->route('admin.members')->with('success', 'Member approved successfully! Badge and certificate created.');
    }

    private function createMembershipBadge(User $user)
    {
        $badgeData = [
            'student' => [
                'name' => 'Student Member',
                'description' => 'SOFSRA Student Membership Badge',
                'icon' => 'graduation-cap',
                'color' => 'green'
            ],
            'professional' => [
                'name' => 'Professional Member',
                'description' => 'SOFSRA Professional Membership Badge',
                'icon' => 'user-tie',
                'color' => 'blue'
            ],
            'fellow' => [
                'name' => 'Fellow Member',
                'description' => 'SOFSRA Fellow Membership Badge',
                'icon' => 'award',
                'color' => 'purple'
            ],
            'lifetime' => [
                'name' => 'Lifetime Member',
                'description' => 'SOFSRA Lifetime Membership Badge',
                'icon' => 'crown',
                'color' => 'orange'
            ]
        ];
        
        $type = $user->membership_type ?? 'student';
        $badgeInfo = $badgeData[$type] ?? $badgeData['student'];
        
        Badge::create([
            'user_id' => $user->id,
            'name' => $badgeInfo['name'],
            'type' => 'membership',
            'description' => $badgeInfo['description'],
            'icon' => $badgeInfo['icon'],
            'color' => $badgeInfo['color'],
            'awarded_at' => now(),
            'expires_at' => $user->membership_expires_at,
            'status' => 'active'
        ]);
    }

    private function createMembershipCertificate(User $user)
    {
        $certificateData = [
            'student' => [
                'title' => 'Student Membership Certificate',
                'description' => 'This certifies that the holder is a registered Student Member of the Society of Forensic Science and Researchers Association.'
            ],
            'professional' => [
                'title' => 'Professional Membership Certificate',
                'description' => 'This certifies that the holder is a registered Professional Member of the Society of Forensic Science and Researchers Association.'
            ],
            'fellow' => [
                'title' => 'Fellow Membership Certificate',
                'description' => 'This certifies that the holder is a registered Fellow Member of the Society of Forensic Science and Researchers Association.'
            ],
            'lifetime' => [
                'title' => 'Lifetime Membership Certificate',
                'description' => 'This certifies that the holder is a registered Lifetime Member of the Society of Forensic Science and Researchers Association.'
            ]
        ];
        
        $type = $user->membership_type ?? 'student';
        $certInfo = $certificateData[$type] ?? $certificateData['student'];
        
        Certificate::create([
            'user_id' => $user->id,
            'type' => 'membership',
            'title' => $certInfo['title'],
            'description' => $certInfo['description'],
            'issued_at' => now(),
            'expires_at' => $user->membership_expires_at,
            'status' => 'active'
        ]);
    }

    public function deleteMember($id)
    {
        $user = User::findOrFail($id);
        
        // Prevent deleting yourself or other admins
        if ($user->is_admin && $user->id === auth()->id()) {
            return redirect()->route('admin.members')->with('error', 'You cannot delete your own admin account.');
        }
        
        if ($user->is_admin) {
            return redirect()->route('admin.members')->with('error', 'Cannot delete admin accounts.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.members')->with('success', 'Member deleted successfully!');
    }

    public function badges()
    {
        // Get badge statistics
        $totalBadges = Badge::count();
        $activeBadges = Badge::where('status', 'active')
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })->count();
        
        $expiringBadges = Badge::where('status', 'active')
            ->where('expires_at', '<=', now()->addDays(30))
            ->where('expires_at', '>', now())
            ->count();
        
        // Get badge types count
        $badgeTypes = Badge::select('type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();
        
        $badgeTypesCount = count($badgeTypes);
        
        // Get recent badges
        $recentBadges = Badge::with('user')->latest()->take(5)->get();
        
        // Get all badges with pagination
        $allBadges = Badge::with('user')->latest()->paginate(10);

        return view('admin.badges', compact(
            'totalBadges',
            'activeBadges',
            'expiringBadges',
            'badgeTypesCount',
            'badgeTypes',
            'recentBadges',
            'allBadges'
        ));
    }

    public function certificates()
    {
        // Get certificate statistics
        $totalCertificates = Certificate::count();
        $activeCertificates = Certificate::where('status', 'active')
            ->where(function($query) {
                $query->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
            })->count();
        
        $expiringCertificates = Certificate::where('status', 'active')
            ->where('expires_at', '<=', now()->addDays(30))
            ->where('expires_at', '>', now())
            ->count();
        
        // Get certificate types count
        $certificateTypes = Certificate::select('type')
            ->selectRaw('COUNT(*) as count')
            ->groupBy('type')
            ->pluck('count', 'type')
            ->toArray();
        
        $certificateTypesCount = count($certificateTypes);
        
        // Get recent certificates
        $recentCertificates = Certificate::with('user')->latest()->take(5)->get();
        
        // Get all certificates with pagination
        $allCertificates = Certificate::with('user')->latest()->paginate(10);

        return view('admin.certificates', compact(
            'totalCertificates',
            'activeCertificates',
            'expiringCertificates',
            'certificateTypesCount',
            'certificateTypes',
            'recentCertificates',
            'allCertificates'
        ));
    }


public function downloadCertificate($id)
{
    $certificate = Certificate::with('user')->findOrFail($id);
    
    $pdf = Pdf::loadView('pdf.certificate', compact('certificate'));
    
    $pdf->setPaper('a4', 'landscape');
    $pdf->setOptions([
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled' => true,
        'dpi' => 150,
        'defaultFont' => 'sans-serif',
        'isPhpEnabled' => false,
        'isJavascriptEnabled' => false,
        'isFontSubsettingEnabled' => true,
        'chroot' => public_path()
    ]);
    
    $filename = "certificate-{$certificate->certificate_number}.pdf";
    
    return $pdf->download($filename);
}
    public function downloadBadge($id)
    {
        $badge = Badge::with('user')->findOrFail($id);
        
        // Generate PDF
        $pdf = Pdf::loadView('pdf.badge', compact('badge'));
        
        // Set PDF options
        $pdf->setPaper('A4', 'portrait');
        $pdf->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'dpi' => 300,
            'defaultFont' => 'dejavu sans'
        ]);
        
        $filename = "badge-{$badge->name}-" . str_pad($badge->id, 6, '0', STR_PAD_LEFT) . ".pdf";
        
        return $pdf->download($filename);
    }

    // Add preview methods as well
    public function previewCertificate($id)
    {
        $certificate = Certificate::with('user')->findOrFail($id);
        return view('pdf.certificate', compact('certificate'));
    }

    public function previewBadge($id)
    {
        $badge = Badge::with('user')->findOrFail($id);
        return view('pdf.badge', compact('badge'));
    }
    public function viewUserBadges($userId)
    {
        $user = User::findOrFail($userId);
        $badges = $user->badges()->latest()->get();
        
        return view('admin.user-badges', compact('user', 'badges'));
    }

    public function viewUserCertificates($userId)
    {
        $user = User::findOrFail($userId);
        $certificates = $user->certificates()->latest()->get();
        
        return view('admin.user-certificates', compact('user', 'certificates'));
    }

    public function createBadge(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'type' => 'required|in:membership,achievement,training,other',
            'description' => 'nullable|string',
            'icon' => 'required|string',
            'color' => 'required|string',
            'expires_at' => 'nullable|date'
        ]);

        Badge::create([
            'user_id' => $request->user_id,
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'icon' => $request->icon,
            'color' => $request->color,
            'awarded_at' => now(),
            'expires_at' => $request->expires_at,
            'status' => 'active'
        ]);

        return redirect()->route('admin.badges')->with('success', 'Badge created successfully!');
    }

    public function createCertificate(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:membership,training,achievement,other',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'expires_at' => 'nullable|date'
        ]);

        Certificate::create([
            'user_id' => $request->user_id,
            'type' => $request->type,
            'title' => $request->title,
            'description' => $request->description,
            'issued_at' => now(),
            'expires_at' => $request->expires_at,
            'status' => 'active'
        ]);

        return redirect()->route('admin.certificates')->with('success', 'Certificate created successfully!');
    }

    public function revokeBadge($id)
    {
        $badge = Badge::findOrFail($id);
        $badge->update(['status' => 'revoked']);

        return redirect()->route('admin.badges')->with('success', 'Badge revoked successfully!');
    }

    public function revokeCertificate($id)
    {
        $certificate = Certificate::findOrFail($id);
        $certificate->update(['status' => 'revoked']);

        return redirect()->route('admin.certificates')->with('success', 'Certificate revoked successfully!');
    }

    public function renewBadge($id)
    {
        $badge = Badge::findOrFail($id);
        
        if ($badge->expires_at) {
            $newExpiry = Carbon::now()->addYear();
            $badge->update([
                'expires_at' => $newExpiry,
                'status' => 'active'
            ]);

            return redirect()->route('admin.badges')->with('success', 'Badge renewed successfully!');
        }

        return redirect()->route('admin.badges')->with('error', 'Cannot renew badge - no expiration date set.');
    }

    public function renewCertificate($id)
    {
        $certificate = Certificate::findOrFail($id);
        
        if ($certificate->expires_at) {
            $newExpiry = Carbon::now()->addYear();
            $certificate->update([
                'expires_at' => $newExpiry,
                'status' => 'active'
            ]);

            return redirect()->route('admin.certificates')->with('success', 'Certificate renewed successfully!');
        }

        return redirect()->route('admin.certificates')->with('error', 'Cannot renew certificate - no expiration date set.');
    }
    /**
 * Download certificate for member (user-facing with authorization check)
 */
public function downloadMemberCertificate($id)
{
    $certificate = \App\Models\Certificate::with('user')->findOrFail($id);
    
    // Check if the certificate belongs to the authenticated user
    if ($certificate->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    // Generate PDF
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.certificate', compact('certificate'));
    
    // Set PDF options
    $pdf->setPaper('A4', 'landscape');
    $pdf->setOptions([
        'isHtml5ParserEnabled' => true,
        'isRemoteEnabled' => true,
        'dpi' => 300,
        'defaultFont' => 'dejavu sans'
    ]);
    
    $filename = "certificate-{$certificate->certificate_number}.pdf";
    
    return $pdf->download($filename);
}

/**
 * Preview certificate for member (user-facing with authorization check)
 */
public function previewMemberCertificate($id)
{
    $certificate = \App\Models\Certificate::with('user')->findOrFail($id);
    
    // Check if the certificate belongs to the authenticated user
    if ($certificate->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }
    
    return view('pdf.certificate', compact('certificate'));
}

}