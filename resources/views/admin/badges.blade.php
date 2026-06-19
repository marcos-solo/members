@extends('layouts.admin')

@section('title', 'Manage Badges')
@section('subtitle', 'Badge Management System')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Badge Management</h2>
        <p class="text-gray-600">Manage achievement badges and award them to members</p>
    </div>
    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
        <i class="fas fa-plus mr-2"></i>Create New Badge
    </button>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-id-badge text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Badge Types</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $badgeTypesCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-award text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Awarded Badges</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $totalBadges }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-star text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Badges</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $activeBadges }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Expiring Soon</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $expiringBadges }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Badge Awards -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Recent Badge Awards</h3>
                <div class="flex space-x-2">
                    <select class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option>All Types</option>
                        <option>Membership</option>
                        <option>Achievement</option>
                        <option>Training</option>
                    </select>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentBadges as $badge)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-300">
                        <div class="flex items-center space-x-4">
                            <div class="p-3 rounded-full bg-{{ $badge->color }}-100 text-{{ $badge->color }}-600">
                                <i class="fas fa-{{ $badge->icon }}"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $badge->name }}</h4>
                                <p class="text-sm text-gray-500">Awarded to {{ $badge->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $badge->awarded_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.badges.download', $badge->id) }}" 
                               class="text-blue-600 hover:text-blue-800 transition duration-300" title="Download Badge">
                                <i class="fas fa-download"></i>
                            </a>
                            <a href="{{ route('admin.members.view', $badge->user_id) }}" 
                               class="text-green-600 hover:text-green-800 transition duration-300" title="View Member">
                                <i class="fas fa-eye"></i>
                            </a>
                            <button class="text-red-600 hover:text-red-800 transition duration-300" title="Revoke Badge">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-award text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No badges awarded yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Badge Types -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6 space-y-4">
                <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-200 transition duration-300">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-plus-circle text-blue-600"></i>
                        <span class="font-medium text-gray-700">Create New Badge</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </button>

                <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-green-50 hover:border-green-200 transition duration-300">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-user-check text-green-600"></i>
                        <span class="font-medium text-gray-700">Award Badge to Member</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </button>

                <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-200 transition duration-300">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-download text-purple-600"></i>
                        <span class="font-medium text-gray-700">Export Badge Data</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </button>
            </div>
        </div>

        <!-- Badge Types Distribution -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Badge Types</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($badgeTypes as $type => $count)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 rounded-full bg-{{ 
                                $type == 'membership' ? 'blue' : 
                                ($type == 'achievement' ? 'green' : 
                                ($type == 'training' ? 'purple' : 'orange')) 
                            }}-500"></div>
                            <span class="text-sm font-medium text-gray-700 capitalize">{{ $type }}</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-{{ 
                            $type == 'membership' ? 'blue' : 
                            ($type == 'achievement' ? 'green' : 
                            ($type == 'training' ? 'purple' : 'orange')) 
                        }}-500 h-2 rounded-full" style="width: {{ $totalBadges > 0 ? ($count / $totalBadges * 100) : 0 }}%"></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- All Badges Table -->
<div class="mt-8 bg-white rounded-lg shadow-sm">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">All Badges</h3>
    </div>
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Badge</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Awarded</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expires</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($allBadges as $badge)
                    <tr class="hover:bg-gray-50 transition duration-300">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="p-2 rounded-full bg-{{ $badge->color }}-100 text-{{ $badge->color }}-600 mr-3">
                                    <i class="fas fa-{{ $badge->icon }}"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $badge->name }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($badge->description, 50) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $badge->user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $badge->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 capitalize">
                                {{ $badge->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $badge->awarded_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($badge->expires_at)
                                {{ $badge->expires_at->format('M d, Y') }}
                                @if($badge->expires_at->isPast())
                                    <div class="text-xs text-red-600">Expired</div>
                                @elseif($badge->expires_at->diffInDays(now()) <= 30)
                                    <div class="text-xs text-orange-600">{{ $badge->expires_at->diffInDays(now()) }} days left</div>
                                @endif
                            @else
                                <span class="text-gray-400">Never</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $badge->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $badge->isActive() ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.badges.download', $badge->id) }}" 
                                   class="text-blue-600 hover:text-blue-900 transition duration-300" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="{{ route('admin.members.view', $badge->user_id) }}" 
                                   class="text-green-600 hover:text-green-900 transition duration-300" title="View Member">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if($badge->isActive())
                                <button class="text-red-600 hover:text-red-900 transition duration-300" title="Revoke">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                            <i class="fas fa-award text-4xl text-gray-300 mb-2 block"></i>
                            No badges found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($allBadges->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing {{ $allBadges->firstItem() }} to {{ $allBadges->lastItem() }} of {{ $allBadges->total() }} results
                </div>
                <div class="flex space-x-2">
                    @if($allBadges->onFirstPage())
                    <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                        Previous
                    </span>
                    @else
                    <a href="{{ $allBadges->previousPageUrl() }}" class="px-3 py-1 text-blue-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Previous
                    </a>
                    @endif

                    @if($allBadges->hasMorePages())
                    <a href="{{ $allBadges->nextPageUrl() }}" class="px-3 py-1 text-blue-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Next
                    </a>
                    @else
                    <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                        Next
                    </span>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- JavaScript for download functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle badge downloads
    const downloadLinks = document.querySelectorAll('a[href*="download"]');
    downloadLinks.forEach(link => {
        link.addEventListener('click', async function(e) {
            e.preventDefault();
            const url = this.href;
            
            try {
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    // Create a downloadable JSON file (in production, this would be a PDF/image)
                    const blob = new Blob([JSON.stringify(data, null, 2)], { type: 'application/json' });
                    const downloadUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.href = downloadUrl;
                    a.download = `badge-${data.badge.certificate_number}.json`;
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    window.URL.revokeObjectURL(downloadUrl);
                    
                    // Show success message
                    alert('Badge data downloaded successfully! In production, this would be a PDF file.');
                }
            } catch (error) {
                console.error('Download failed:', error);
                alert('Failed to download badge.');
            }
        });
    });
});
</script>
@endsection