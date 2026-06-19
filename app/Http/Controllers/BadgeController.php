<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class BadgeController extends Controller
{
    /**
     * Download badge as PNG (placeholder)
     */
    public function downloadPNG($badgeId)
    {
        // In a real application, you would generate an actual PNG badge
        // For now, we'll return a placeholder
        
        $badges = [
            'research-excellence' => [
                'title' => 'Research Excellence',
                'description' => 'Awarded for significant contributions to forensic science research',
                'color' => '#3b82f6',
                'icon' => 'flask'
            ],
            'certified-expert' => [
                'title' => 'Certified Expert',
                'description' => 'Recognizes professional certification in forensic science specialties',
                'color' => '#10b981',
                'icon' => 'award'
            ],
            // Add other badges...
        ];
        
        $badge = $badges[$badgeId] ?? $badges['certified-expert'];
        
        // This would generate an actual PNG in a real application
        // For now, we'll return a JSON response with badge data
        return response()->json([
            'success' => true,
            'badge' => $badge,
            'download_url' => '#', // Placeholder
            'message' => 'PNG generation would happen here in production'
        ]);
    }
    
    /**
     * Download badge as PDF
     */
    public function downloadPDF($badgeId)
    {
        $badge = \App\Models\Badge::with('user')->findOrFail($badgeId);
        
        $pdf = Pdf::loadView('pdf.badge', compact('badge'));
        return $pdf->download("sofsrea-badge-{$badgeId}.pdf");
    }
    
    /**
     * Verify badge
     */
    public function verify($badgeId)
    {
        $badge = \App\Models\Badge::with('user')->find($badgeId);
        
        return view('badges.verify', [
            'badge' => $badge,
            'valid' => $badge ? $badge->isActive() : false,
            'message' => ($badge && $badge->isActive()) 
                ? 'This badge is valid and officially issued by SOFSREA.' 
                : 'This badge is invalid, inactive, or expired.'
        ]);
    }
}