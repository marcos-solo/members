<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Certificate;
use App\Models\Badge;
use Barryvdh\DomPDF\Facade\Pdf;

// This should be DashboardController, not AdminController
class DashboardController extends Controller  // FIXED: Changed from AdminController to DashboardController
{
    /**
     * Display the user's dashboard with their certificates and badges.
     */
    public function index()
    {
        // Get the authenticated user
        $user = Auth::user();
        
        // Eager load relationships to avoid N+1 queries
        $user->load(['certificates', 'badges']);
        
        // Get user's active certificates
        $certificates = $user->certificates()
                           ->where('status', 'active')
                           ->with('user')
                           ->latest()
                           ->get();
        
        // Get user's active badges
        $badges = $user->badges()
                  ->where('status', 'active')
                  ->latest()
                  ->get();

        // For SPA replacement, return the SPA bootstrap view. Data will be fetched via API.
        return view('spa');
    }

    /**
     * Download certificate for member (user-facing)
     * NOTE: These methods should probably be in AdminController, not DashboardController
     * If you need them here, keep them, otherwise move to AdminController
     */
    public function downloadMemberCertificate($id)
    {
        $certificate = Certificate::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        if ($certificate->expires_at && $certificate->expires_at->isPast()) {
            return redirect()->back()->with('error', 'This certificate has expired.');
        }

        $pdf = Pdf::loadView('certificates.pdf', compact('certificate'));
        
        return $pdf->download("certificate-{$certificate->certificate_number}.pdf");
    }

    /**
     * Preview certificate for member (user-facing)
     */
    public function previewMemberCertificate($id)
    {
        $certificate = Certificate::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'active')
            ->firstOrFail();

        if ($certificate->expires_at && $certificate->expires_at->isPast()) {
            return redirect()->back()->with('error', 'This certificate has expired.');
        }

        return view('certificates.preview', compact('certificate'));
    }
}