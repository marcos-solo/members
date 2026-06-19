@extends('layouts.app')

@section('content')
<div class="py-8 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-600 mt-2">Welcome back, {{ auth()->user()->name }}</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Membership Status -->
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg {{ auth()->user()->is_approved ? 'bg-green-100' : 'bg-yellow-100' }} mr-4">
                        <i class="fas {{ auth()->user()->is_approved ? 'fa-check-circle' : 'fa-clock' }} {{ auth()->user()->is_approved ? 'text-green-600' : 'text-yellow-600' }}"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Status</p>
                        <p class="text-lg font-semibold {{ auth()->user()->is_approved ? 'text-green-700' : 'text-yellow-700' }}">
                            {{ auth()->user()->is_approved ? 'Approved' : 'Pending' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Certificates Count -->
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-blue-100 mr-4">
                        <i class="fas fa-certificate text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Certificates</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $certificates->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Badges Count -->
            <div class="bg-white rounded-xl shadow p-6">
                <div class="flex items-center">
                    <div class="p-3 rounded-lg bg-green-100 mr-4">
                        <i class="fas fa-award text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Badges</p>
                        <p class="text-lg font-semibold text-gray-900">{{ $badges->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Certificates Section -->
        <div class="bg-white rounded-xl shadow mb-8">
            <div class="px-6 py-4 border-b">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">My Certificates</h3>
                        <p class="text-gray-600 text-sm">Download or preview your certificates</p>
                    </div>
                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-3 py-1 rounded-full">
                        {{ $certificates->count() }} total
                    </span>
                </div>
            </div>
            
            <div class="p-6">
                @if($certificates->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($certificates as $certificate)
                            @php
                                $isExpired = $certificate->expires_at && $certificate->expires_at->isPast();
                                $isExpiringSoon = $certificate->expires_at && $certificate->expires_at->isFuture() && $certificate->expires_at->diffInDays(now()) <= 30;
                                $statusColor = $isExpired ? 'red' : ($isExpiringSoon ? 'yellow' : 'blue');
                            @endphp
                            
                            <div class="border rounded-lg p-5 hover:shadow-md transition {{ $isExpired ? 'border-red-200 bg-red-50' : ($isExpiringSoon ? 'border-yellow-200 bg-yellow-50' : 'border-gray-200') }}">
                                <!-- Status Badge -->
                                @if($isExpired || $isExpiringSoon)
                                    <div class="mb-3">
                                        <span class="inline-block px-3 py-1 text-xs font-medium rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                                            {{ $isExpired ? 'Expired' : 'Expiring Soon' }}
                                        </span>
                                    </div>
                                @endif

                                <!-- Certificate Icon -->
                                <div class="text-center mb-4">
                                    <div class="inline-block p-4 rounded-full bg-{{ $statusColor }}-100 text-{{ $statusColor }}-600">
                                        <i class="fas fa-certificate text-2xl"></i>
                                    </div>
                                </div>

                                <!-- Certificate Details -->
                                <h4 class="font-semibold text-gray-900 text-center mb-2">{{ $certificate->title }}</h4>
                                <p class="text-sm text-gray-600 text-center mb-4">{{ $certificate->description }}</p>
                                
                                <div class="space-y-2 text-sm text-gray-600 mb-4">
                                    <div class="flex justify-between">
                                        <span>Type:</span>
                                        <span class="font-medium">{{ $certificate->type }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Issued:</span>
                                        <span class="font-medium">{{ $certificate->issued_at->format('M d, Y') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Expires:</span>
                                        <span class="font-medium {{ $isExpired ? 'text-red-600' : ($isExpiringSoon ? 'text-yellow-600' : 'text-gray-600') }}">
                                            {{ $certificate->expires_at ? $certificate->expires_at->format('M d, Y') : 'Never' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>Status:</span>
                                        <span class="font-medium {{ $certificate->isActive() ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $certificate->isActive() ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="flex space-x-2">
                                    <a href="{{ route('member.certificates.download', $certificate->id) }}" 
                                       class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition text-sm disabled:opacity-50 disabled:cursor-not-allowed"
                                       @if($isExpired) disabled @endif>
                                        <i class="fas fa-download mr-1"></i> Download
                                    </a>
                                    <a href="{{ route('member.certificates.preview', $certificate->id) }}" 
                                       class="flex-1 bg-gray-600 text-white text-center py-2 px-4 rounded-lg hover:bg-gray-700 transition text-sm"
                                       target="_blank">
                                        <i class="fas fa-eye mr-1"></i> Preview
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12">
                        <i class="fas fa-certificate text-5xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-semibold text-gray-500 mb-2">No Certificates Yet</h3>
                        <p class="text-gray-400">
                            @if(!auth()->user()->is_approved)
                                Your account is pending approval. Certificates will be issued once approved.
                            @else
                                Your certificates will appear here once issued.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Badges Section -->
        <div class="bg-white rounded-xl shadow">
            <div class="px-6 py-4 border-b">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">My Badges</h3>
                        <p class="text-gray-600 text-sm">Your achievement badges</p>
                    </div>
                    <span class="bg-green-100 text-green-800 text-xs font-medium px-3 py-1 rounded-full">
                        {{ $badges->count() }} total
                    </span>
                </div>
            </div>
            
            <div class="p-6">
                @if($badges->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                        @foreach($badges as $badge)
                            @php
                                $isExpired = $badge->expires_at && $badge->expires_at->isPast();
                            @endphp
                            
                            <div class="relative group">
                                <div class="border rounded-lg p-4 text-center hover:shadow-md transition {{ $isExpired ? 'bg-gray-50 border-gray-200' : 'border-gray-200' }}">
                                    <!-- Expired Badge -->
                                    @if($isExpired)
                                        <div class="absolute top-2 right-2">
                                            <span class="text-xs font-medium text-gray-500">EXP</span>
                                        </div>
                                    @endif
                                    
                                    <!-- Badge Icon -->
                                    <div class="p-3 rounded-full bg-{{ $badge->color }}-100 text-{{ $badge->color }}-600 inline-block mb-2">
                                        <i class="fas fa-{{ $badge->icon }} text-xl"></i>
                                    </div>
                                    
                                    <!-- Badge Info -->
                                    <h4 class="font-semibold text-gray-900 text-sm mb-1">{{ $badge->name }}</h4>
                                    <p class="text-xs text-gray-600 mb-2">{{ $badge->type }}</p>
                                    
                                    @if($badge->awarded_at)
                                        <p class="text-xs text-gray-500">Awarded: {{ $badge->awarded_at->format('M d, Y') }}</p>
                                    @endif
                                    
                                    @if($badge->expires_at)
                                        <p class="text-xs {{ $isExpired ? 'text-red-500' : 'text-gray-500' }}">
                                            Expires: {{ $badge->expires_at->format('M d, Y') }}
                                        </p>
                                    @endif
                                    
                                    <!-- Download Button (Hidden until hover) -->
                                    <div class="mt-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                        <button onclick="downloadBadge('{{ $badge->id }}', '{{ $badge->name }}', '{{ $badge->color }}', '{{ $badge->icon }}')"
                                                class="w-full py-1.5 bg-{{ $badge->color }}-600 text-white text-xs rounded hover:bg-{{ $badge->color }}-700 transition">
                                            <i class="fas fa-download mr-1"></i> Download
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-award text-4xl text-gray-300 mb-3"></i>
                        <h3 class="text-lg font-semibold text-gray-500 mb-2">No Badges Yet</h3>
                        <p class="text-gray-400">
                            @if(!auth()->user()->is_approved)
                                Your account is pending approval. Badges will be awarded once approved.
                            @else
                                Your badges will appear here once they are awarded.
                            @endif
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function downloadBadge(badgeId, badgeName, badgeColor, badgeIcon) {
    // Create a canvas for the badge
    const canvas = document.createElement('canvas');
    canvas.width = 400;
    canvas.height = 400;
    const ctx = canvas.getContext('2d');
    
    // Color mapping for canvas
    const colorMap = {
        'blue': '#3b82f6',
        'green': '#10b981',
        'red': '#ef4444',
        'yellow': '#f59e0b',
        'purple': '#8b5cf6',
        'pink': '#ec4899',
        'indigo': '#6366f1',
        'teal': '#14b8a6',
        'gray': '#6b7280'
    };
    
    const badgeColorHex = colorMap[badgeColor] || '#3b82f6';
    
    // Draw badge background
    ctx.fillStyle = badgeColorHex;
    ctx.beginPath();
    ctx.arc(200, 200, 180, 0, Math.PI * 2);
    ctx.fill();
    
    // Draw inner circle
    ctx.fillStyle = '#ffffff';
    ctx.beginPath();
    ctx.arc(200, 200, 150, 0, Math.PI * 2);
    ctx.fill();
    
    // Add badge name
    ctx.fillStyle = '#1f2937';
    ctx.font = 'bold 24px Arial';
    ctx.textAlign = 'center';
    
    // Split badge name if too long
    const words = badgeName.split(' ');
    if (words.length > 2) {
        ctx.fillText(words.slice(0, 2).join(' '), 200, 150);
        ctx.fillText(words.slice(2).join(' '), 200, 180);
    } else {
        ctx.fillText(badgeName, 200, 165);
    }
    
    // Add SOFSREA text
    ctx.fillStyle = '#6b7280';
    ctx.font = '16px Arial';
    ctx.fillText('SOFSREA', 200, 250);
    
    // Add issue date
    ctx.font = '14px Arial';
    ctx.fillText('Issued: ' + new Date().toLocaleDateString(), 200, 280);
    
    // Add verification text
    ctx.font = '12px Arial';
    ctx.fillStyle = '#9ca3af';
    ctx.fillText('Verify at sofsrea.org', 200, 320);
    
    // Create download link
    const link = document.createElement('a');
    link.download = `SOFSREA-Badge-${badgeName.replace(/\s+/g, '-')}.png`;
    link.href = canvas.toDataURL('image/png');
    link.click();
    
    // Show notification
    showNotification(`Downloading ${badgeName} badge...`, 'success');
}

function showNotification(message, type = 'info') {
    // Remove existing notification
    const existing = document.querySelector('.badge-notification');
    if (existing) existing.remove();
    
    // Create notification
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-4 py-3 rounded-lg shadow-lg z-50 badge-notification ${
        type === 'success' ? 'bg-green-100 text-green-800 border border-green-200' :
        'bg-blue-100 text-blue-800 border border-blue-200'
    }`;
    notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'} mr-2"></i>
            <span class="text-sm">${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => notification.remove(), 3000);
}
</script>

<style>
/* Simple hover effects */
.hover\:shadow-md {
    transition: box-shadow 0.2s ease;
}

.group:hover .group-hover\:opacity-100 {
    transition: opacity 0.2s ease;
}

/* Responsive grid */
@media (max-width: 640px) {
    .grid-cols-2 {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 768px) {
    .md\:grid-cols-3 {
        grid-template-columns: repeat(3, 1fr);
    }
}
</style>
@endsection