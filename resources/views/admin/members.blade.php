@extends('layouts.admin')

@section('title', 'Manage Members')
@section('subtitle', 'Member Management')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Member Management</h2>
        <p class="text-gray-600">Manage all SOFSRA members and their profiles</p>
    </div>
    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
        <i class="fas fa-plus mr-2"></i>Add New Member
    </button>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-users text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Members</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $totalMembers }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-user-graduate text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Student Members</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $studentCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100 text-purple-600">
                    <i class="fas fa-user-tie text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Professional Members</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $professionalCount }}</p>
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
                    <p class="text-2xl font-semibold text-gray-900">{{ $expiringSoonCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100 text-yellow-600">
                    <i class="fas fa-user-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending Approval</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $pendingApprovalCount }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
<div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
</div>
@endif

<div class="bg-white rounded-lg shadow-sm">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900">All Members</h3>
            <div class="flex space-x-4">
                <input type="text" placeholder="Search members..." 
                       class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64">
                <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Types</option>
                    <option value="student">Student</option>
                    <option value="professional">Professional</option>
                    <option value="fellow">Fellow</option>
                    <option value="lifetime">Lifetime</option>
                </select>
            </div>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Member
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Membership Type
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Email
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Expires
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Registered
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50 transition duration-300">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                <div class="h-10 w-10 rounded-full bg-{{ $user->membership_type ? $membershipColors[$user->membership_type] : 'gray' }}-100 flex items-center justify-center">
                                    <i class="fas fa-{{ $user->membership_type ? $membershipIcons[$user->membership_type] : 'user' }} text-{{ $user->membership_type ? $membershipColors[$user->membership_type] : 'gray' }}-600"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $user->name }}
                                    @if($user->is_admin)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-100 text-red-800">
                                        Admin
                                    </span>
                                    @endif
                                    @if(!$user->is_approved)
                                    <span class="ml-2 inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                    @endif
                                </div>
                                <div class="text-sm text-gray-500">ID: {{ $user->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($user->membership_type)
                        <div class="flex items-center">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-{{ $membershipColors[$user->membership_type] }}-100 text-{{ $membershipColors[$user->membership_type] }}-800">
                                {{ ucfirst($user->membership_type) }}
                            </span>
                        </div>
                        @else
                        <span class="text-sm text-gray-500">Not assigned</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $user->email }}</div>
                        <div class="text-sm text-gray-500">
                            @if($user->email_verified_at)
                                <span class="text-green-600">Verified</span>
                            @else
                                <span class="text-orange-600">Unverified</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($user->hasActiveMembership())
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            Active
                        </span>
                        @elseif($user->membership_expires_at && $user->membership_expires_at->isPast())
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            Expired
                        </span>
                        @else
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                            Inactive
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @if($user->membership_expires_at)
                            @if($user->membership_expires_at->isPast())
                                <span class="text-red-600">Expired {{ $user->membership_expires_at->diffForHumans() }}</span>
                            @elseif($user->membership_expires_at->diffInDays(now()) <= 30)
                                <span class="text-orange-600">{{ $user->membership_expires_at->format('M d, Y') }}</span>
                                <div class="w-full bg-gray-200 rounded-full h-1 mt-1">
                                    <div class="bg-orange-600 h-1 rounded-full" style="width: {{ max(5, (30 - $user->membership_expires_at->diffInDays(now())) / 30 * 100) }}%"></div>
                                </div>
                            @else
                                <span class="text-gray-600">{{ $user->membership_expires_at->format('M d, Y') }}</span>
                            @endif
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $user->created_at->format('M d, Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <!-- View Action -->
                            <a href="{{ route('admin.members.view', $user->id) }}" 
                               class="text-blue-600 hover:text-blue-900 transition duration-300" title="View Profile">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            <!-- Edit Action -->
                            <a href="{{ route('admin.members.edit', $user->id) }}" 
                               class="text-green-600 hover:text-green-900 transition duration-300" title="Edit Member">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <!-- Renew Action -->
                            @if($user->membership_type && (!$user->membership_expires_at || $user->membership_expires_at->isPast() || $user->membership_expires_at->diffInDays(now()) <= 30))
                            <form action="{{ route('admin.members.renew', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-purple-600 hover:text-purple-900 transition duration-300" title="Renew Membership"
                                        onclick="return confirm('Renew membership for {{ $user->name }}?')">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </form>
                            @endif

                            <!-- Approve Action -->
                            @if(!$user->is_approved)
                            <form action="{{ route('admin.members.approve', $user->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900 transition duration-300" title="Approve Member"
                                        onclick="return confirm('Approve {{ $user->name }}?')">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            @endif

                            <!-- Delete Action -->
                            @if(!$user->is_admin)
                            <form action="{{ route('admin.members.delete', $user->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete {{ $user->name }}? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 transition duration-300" title="Delete Member">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                        <i class="fas fa-users text-4xl text-gray-300 mb-2 block"></i>
                        No members found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} results
            </div>
            <div class="flex space-x-2">
                @if($users->onFirstPage())
                <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                    Previous
                </span>
                @else
                <a href="{{ $users->previousPageUrl() }}" class="px-3 py-1 text-blue-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                    Previous
                </a>
                @endif

                @if($users->hasMorePages())
                <a href="{{ $users->nextPageUrl() }}" class="px-3 py-1 text-blue-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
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

<!-- Membership Distribution Chart -->
<div class="mt-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Membership Distribution</h3>
        <div class="space-y-4">
            @php
                $distribution = [
                    'student' => ['count' => $studentCount, 'color' => 'green', 'percentage' => $totalMembers > 0 ? round(($studentCount / $totalMembers) * 100, 1) : 0],
                    'professional' => ['count' => $professionalCount, 'color' => 'blue', 'percentage' => $totalMembers > 0 ? round(($professionalCount / $totalMembers) * 100, 1) : 0],
                    'fellow' => ['count' => $fellowCount, 'color' => 'purple', 'percentage' => $totalMembers > 0 ? round(($fellowCount / $totalMembers) * 100, 1) : 0],
                    'lifetime' => ['count' => $lifetimeCount, 'color' => 'orange', 'percentage' => $totalMembers > 0 ? round(($lifetimeCount / $totalMembers) * 100, 1) : 0],
                ];
            @endphp

            @foreach($distribution as $type => $data)
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-3 h-3 rounded-full bg-{{ $data['color'] }}-500"></div>
                    <span class="text-sm font-medium text-gray-700 capitalize">{{ $type }}</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-500">{{ $data['count'] }} members</span>
                    <span class="text-sm font-semibold text-{{ $data['color'] }}-600">{{ $data['percentage'] }}%</span>
                </div>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-{{ $data['color'] }}-500 h-2 rounded-full" style="width: {{ $data['percentage'] }}%"></div>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
        <div class="space-y-3">
            <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-200 transition duration-300">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-user-plus text-blue-600"></i>
                    <span class="font-medium text-gray-700">Add New Member</span>
                </div>
                <i class="fas fa-chevron-right text-gray-400"></i>
            </button>
            <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-green-50 hover:border-green-200 transition duration-300">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-file-export text-green-600"></i>
                    <span class="font-medium text-gray-700">Export Members List</span>
                </div>
                <i class="fas fa-chevron-right text-gray-400"></i>
            </button>
            <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-200 transition duration-300">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-envelope text-purple-600"></i>
                    <span class="font-medium text-gray-700">Send Bulk Email</span>
                </div>
                <i class="fas fa-chevron-right text-gray-400"></i>
            </button>
            <a href="{{ route('admin.members') }}?filter=pending" 
               class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-yellow-50 hover:border-yellow-200 transition duration-300">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-user-clock text-yellow-600"></i>
                    <span class="font-medium text-gray-700">View Pending Approvals</span>
                </div>
                <i class="fas fa-chevron-right text-gray-400"></i>
            </a>
        </div>
    </div>
</div>

<!-- JavaScript for confirmation dialogs -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add confirmation for all delete forms
    const deleteForms = document.querySelectorAll('form[onsubmit]');
    deleteForms.forEach(form => {
        form.onsubmit = function(e) {
            const message = this.getAttribute('onsubmit').match(/return confirm\('([^']+)'\)/)[1];
            if (!confirm(message)) {
                e.preventDefault();
            }
        };
    });
});
</script>
@endsection