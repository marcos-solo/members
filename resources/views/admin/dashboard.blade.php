@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('subtitle', 'SOFSRA Management System')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Members</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalMembers) }}</p>
                    <p class="text-xs {{ $recentMembers > 0 ? 'text-green-600' : 'text-gray-500' }} mt-1">
                        @if($recentMembers > 0)
                            <i class="fas fa-arrow-up mr-1"></i>{{ $recentMembers }} new this week
                        @else
                            No new members this week
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full {{ $pendingApprovals > 0 ? 'bg-yellow-100 text-yellow-600' : 'bg-green-100 text-green-600' }}">
                    <i class="fas {{ $pendingApprovals > 0 ? 'fa-clock' : 'fa-check-circle' }} text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Approvals</p>
                    <p class="text-2xl font-semibold {{ $pendingApprovals > 0 ? 'text-yellow-600' : 'text-gray-900' }}">{{ $pendingApprovals }}</p>
                    <p class="text-xs {{ $pendingApprovals > 0 ? 'text-yellow-600' : 'text-green-600' }} mt-1">
                        @if($pendingApprovals > 0)
                            <i class="fas fa-exclamation-triangle mr-1"></i>Needs attention
                        @else
                            <i class="fas fa-check mr-1"></i>All approved
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-id-badge text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Badges</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalBadges) }}</p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $activeBadges }} active ({{ $totalBadges > 0 ? round(($activeBadges/$totalBadges)*100) : 0 }}%)
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-certificate text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Certificates</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ number_format($totalCertificates) }}</p>
                    <p class="text-xs {{ $expiringSoonCertificates > 0 ? 'text-red-600' : 'text-gray-500' }} mt-1">
                        @if($expiringSoonCertificates > 0)
                            <i class="fas fa-exclamation-triangle mr-1"></i>{{ $expiringSoonCertificates }} expiring soon
                        @else
                            {{ $activeCertificates }} active
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <a href="{{ route('admin.members') }}" 
       class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition duration-300 border-l-4 border-blue-500">
        <div class="p-6">
            <div class="flex items-center">
                <i class="fas fa-users text-blue-500 text-2xl"></i>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Manage Members</h3>
                    <p class="text-gray-600 text-sm">{{ number_format($totalMembers) }} total members</p>
                </div>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.badges') }}" 
       class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition duration-300 border-l-4 border-green-500">
        <div class="p-6">
            <div class="flex items-center">
                <i class="fas fa-id-badge text-green-500 text-2xl"></i>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Badge System</h3>
                    <p class="text-gray-600 text-sm">{{ number_format($totalBadges) }} badges in system</p>
                </div>
            </div>
        </div>
    </a>

    <a href="{{ route('admin.certificates') }}" 
       class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition duration-300 border-l-4 border-purple-500">
        <div class="p-6">
            <div class="flex items-center">
                <i class="fas fa-certificate text-purple-500 text-2xl"></i>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Certificates</h3>
                    <p class="text-gray-600 text-sm">{{ number_format($totalCertificates) }} certificates issued</p>
                </div>
            </div>
        </div>
    </a>

    <a href="#" 
       class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition duration-300 border-l-4 border-orange-500">
        <div class="p-6">
            <div class="flex items-center">
                <i class="fas fa-cog text-orange-500 text-2xl"></i>
                <div class="ml-4">
                    <h3 class="text-lg font-semibold text-gray-900">Reports</h3>
                    <p class="text-gray-600 text-sm">Generate system reports</p>
                </div>
            </div>
        </div>
    </a>
</div>

<!-- Recent Activity & Stats -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Recent Activity</h3>
        </div>
        <div class="p-6">
            @if($recentRegistrations->count() > 0 || $recentBadgeAwards->count() > 0 || $recentCertificateIssues->count() > 0)
                <div class="space-y-4">
                    <!-- Recent Registrations -->
                    @foreach($recentRegistrations as $user)
                        <div class="flex items-start space-x-4">
                            <div class="w-2 h-2 bg-blue-500 rounded-full mt-2"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">New member registration</p>
                                <p class="text-xs text-gray-500">{{ $user->name }} joined as {{ $user->membership_type ?? 'Member' }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $user->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                    
                    <!-- Recent Badge Awards -->
                    @foreach($recentBadgeAwards as $badge)
                        <div class="flex items-start space-x-4">
                            <div class="w-2 h-2 bg-green-500 rounded-full mt-2"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Badge awarded</p>
                                <p class="text-xs text-gray-500">{{ $badge->name }} awarded to {{ $badge->user->name ?? 'User' }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $badge->awarded_at ? $badge->awarded_at->diffForHumans() : $badge->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                    
                    <!-- Recent Certificate Issues -->
                    @foreach($recentCertificateIssues as $certificate)
                        <div class="flex items-start space-x-4">
                            <div class="w-2 h-2 bg-purple-500 rounded-full mt-2"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Certificate issued</p>
                                <p class="text-xs text-gray-500">{{ $certificate->title }} issued to {{ $certificate->user->name ?? 'User' }}</p>
                                <p class="text-xs text-gray-400 mt-1">{{ $certificate->issued_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @endforeach
                    
                    <!-- Expiring Memberships -->
                    @if($expiringSoonMemberships > 0)
                        <div class="flex items-start space-x-4">
                            <div class="w-2 h-2 bg-orange-500 rounded-full mt-2"></div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">Memberships expiring</p>
                                <p class="text-xs text-gray-500">{{ $expiringSoonMemberships }} memberships expiring within 30 days</p>
                                <p class="text-xs text-gray-400 mt-1">Today</p>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-history text-3xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">No recent activity found</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Membership Distribution -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Membership Distribution</h3>
        </div>
        <div class="p-6">
            @php
                $membershipTypes = [
                    'student' => ['color' => 'blue', 'label' => 'Student Members'],
                    'professional' => ['color' => 'green', 'label' => 'Professional Members'],
                    'fellow' => ['color' => 'purple', 'label' => 'Fellow Members'],
                    'lifetime' => ['color' => 'orange', 'label' => 'Lifetime Members'],
                ];
                
                // Calculate total members with membership type
                $totalWithMembership = 0;
                foreach ($membershipDistribution as $distribution) {
                    $totalWithMembership += $distribution->count;
                }
            @endphp
            
            @if($totalWithMembership > 0)
                <div class="space-y-4">
                    @foreach($membershipTypes as $type => $data)
                        @php
                            $count = $membershipDistribution[$type]->count ?? 0;
                            $percentage = $totalWithMembership > 0 ? round(($count/$totalWithMembership)*100) : 0;
                        @endphp
                        
                        @if($count > 0)
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium text-gray-700">{{ $data['label'] }}</span>
                                <span class="text-sm font-semibold text-{{ $data['color'] }}-600">
                                    {{ $count }} ({{ $percentage }}%)
                                </span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-{{ $data['color'] }}-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        @endif
                    @endforeach
                    
                    <!-- Unassigned members -->
                    @php
                        $unassigned = $totalMembers - $totalWithMembership;
                        $unassignedPercentage = $totalMembers > 0 ? round(($unassigned/$totalMembers)*100) : 0;
                    @endphp
                    
                    @if($unassigned > 0)
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-medium text-gray-700">Unassigned</span>
                            <span class="text-sm font-semibold text-gray-600">
                                {{ $unassigned }} ({{ $unassignedPercentage }}%)
                            </span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-gray-600 h-2 rounded-full" style="width: {{ $unassignedPercentage }}%"></div>
                        </div>
                    @endif
                </div>
                
                <!-- Summary -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="text-sm text-gray-600">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>
                        Total members with membership type: {{ $totalWithMembership }} of {{ $totalMembers }}
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-chart-pie text-3xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500">No membership data available</p>
                    <p class="text-gray-400 text-sm mt-1">Members need to be assigned membership types</p>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Additional Statistics -->
<div class="mt-8 bg-white rounded-lg shadow-sm">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">System Overview</h3>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Membership Status -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Membership Status</h4>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Approved Members</span>
                        <span class="text-sm font-medium text-green-600">{{ $approvedMembers }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Pending Approvals</span>
                        <span class="text-sm font-medium text-yellow-600">{{ $pendingApprovals }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Not Approved</span>
                        <span class="text-sm font-medium text-red-600">{{ $totalMembers - $approvedMembers }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Certificate Status -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Certificate Status</h4>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Active Certificates</span>
                        <span class="text-sm font-medium text-green-600">{{ $activeCertificates }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Expiring Soon (30 days)</span>
                        <span class="text-sm font-medium text-orange-600">{{ $expiringSoonCertificates }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Revoked/Expired</span>
                        <span class="text-sm font-medium text-red-600">{{ $totalCertificates - $activeCertificates }}</span>
                    </div>
                </div>
            </div>
            
            <!-- Badge Status -->
            <div class="bg-gray-50 rounded-lg p-4">
                <h4 class="text-sm font-semibold text-gray-700 mb-3">Badge Status</h4>
                <div class="space-y-2">
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Active Badges</span>
                        <span class="text-sm font-medium text-green-600">{{ $activeBadges }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Revoked/Expired</span>
                        <span class="text-sm font-medium text-red-600">{{ $totalBadges - $activeBadges }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-sm text-gray-600">Unique Badge Types</span>
                        <span class="text-sm font-medium text-blue-600">{{ $badgeTypesCount }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="mt-8">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Management</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="{{ route('admin.members') }}" class="bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition border border-gray-200">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg mr-3">
                    <i class="fas fa-user-plus text-blue-600"></i>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900">Add New Member</h4>
                    <p class="text-xs text-gray-500">Register a new member</p>
                </div>
            </div>
        </a>
        
        <a href="{{ route('admin.badges') }}" class="bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition border border-gray-200">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg mr-3">
                    <i class="fas fa-award text-green-600"></i>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900">Award Badge</h4>
                    <p class="text-xs text-gray-500">Assign badge to member</p>
                </div>
            </div>
        </a>
        
        <a href="{{ route('admin.certificates') }}" class="bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition border border-gray-200">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg mr-3">
                    <i class="fas fa-certificate text-purple-600"></i>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900">Issue Certificate</h4>
                    <p class="text-xs text-gray-500">Create new certificate</p>
                </div>
            </div>
        </a>
        
        <a href="{{ route('admin.members') }}?status=pending" class="bg-white p-4 rounded-lg shadow-sm hover:shadow-md transition border border-gray-200">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg mr-3">
                    <i class="fas fa-check-circle text-yellow-600"></i>
                </div>
                <div>
                    <h4 class="font-medium text-gray-900">Approve Members</h4>
                    <p class="text-xs text-gray-500">{{ $pendingApprovals }} pending</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection