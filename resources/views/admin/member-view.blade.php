@extends('layouts.admin')

@section('title', 'View Member - ' . $user->name)

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Member Details</h1>
                    <p class="text-gray-600">Viewing profile of {{ $user->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.members.edit', $user->id) }}" 
                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-edit mr-2"></i>Edit Member
                    </a>
                    <a href="{{ route('admin.members') }}" 
                       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Members
                    </a>
                </div>
            </div>
        </div>

        <!-- Member Information -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <!-- Header Section -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-700 px-6 py-8 text-white">
                <div class="flex items-center space-x-6">
                    <div class="h-20 w-20 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                        <i class="fas fa-user text-3xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold">{{ $user->name }}</h2>
                        <p class="text-blue-100">{{ $user->email }}</p>
                        <div class="flex space-x-2 mt-2">
                            @if($user->is_admin)
                            <span class="px-2 py-1 text-xs font-semibold bg-red-500 rounded-full">Admin</span>
                            @endif
                            @if($user->is_approved)
                            <span class="px-2 py-1 text-xs font-semibold bg-green-500 rounded-full">Approved</span>
                            @else
                            <span class="px-2 py-1 text-xs font-semibold bg-orange-500 rounded-full">Pending Approval</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Details Section -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Personal Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Full Name</label>
                                <p class="text-gray-900">{{ $user->name }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Email Address</label>
                                <p class="text-gray-900">{{ $user->email }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Email Verification</label>
                                <p class="text-gray-900">
                                    @if($user->email_verified_at)
                                        <span class="text-green-600">Verified on {{ $user->email_verified_at->format('M d, Y') }}</span>
                                    @else
                                        <span class="text-orange-600">Not Verified</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Registration Date</label>
                                <p class="text-gray-900">{{ $user->created_at->format('F d, Y \a\t h:i A') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Membership Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Membership Information</h3>
                        <div class="space-y-3">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Membership Type</label>
                                <p class="text-gray-900">
                                    @if($user->membership_type)
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-{{ 
                                            $user->membership_type == 'student' ? 'green' : 
                                            ($user->membership_type == 'professional' ? 'blue' : 
                                            ($user->membership_type == 'fellow' ? 'purple' : 'orange')) 
                                        }}-100 text-{{ 
                                            $user->membership_type == 'student' ? 'green' : 
                                            ($user->membership_type == 'professional' ? 'blue' : 
                                            ($user->membership_type == 'fellow' ? 'purple' : 'orange')) 
                                        }}-800">
                                            {{ ucfirst($user->membership_type) }}
                                        </span>
                                    @else
                                        <span class="text-gray-500">Not assigned</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Membership Status</label>
                                <p class="text-gray-900">
                                    @if($user->hasActiveMembership())
                                        <span class="text-green-600 font-semibold">Active</span>
                                    @elseif($user->membership_expires_at && $user->membership_expires_at->isPast())
                                        <span class="text-red-600 font-semibold">Expired</span>
                                    @else
                                        <span class="text-gray-600 font-semibold">Inactive</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Expiration Date</label>
                                <p class="text-gray-900">
                                    @if($user->membership_expires_at)
                                        {{ $user->membership_expires_at->format('F d, Y') }}
                                        @if($user->membership_expires_at->isPast())
                                            <span class="text-red-600 text-sm ml-2">(Expired {{ $user->membership_expires_at->diffForHumans() }})</span>
                                        @elseif($user->membership_expires_at->diffInDays(now()) <= 30)
                                            <span class="text-orange-600 text-sm ml-2">(Expires in {{ $user->membership_expires_at->diffInDays(now()) }} days)</span>
                                        @else
                                            <span class="text-green-600 text-sm ml-2">(Active)</span>
                                        @endif
                                    @else
                                        <span class="text-gray-500">Not set</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Account Status</label>
                                <p class="text-gray-900">
                                    @if($user->is_approved)
                                        <span class="text-green-600 font-semibold">Approved</span>
                                    @else
                                        <span class="text-orange-600 font-semibold">Pending Approval</span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <div class="flex flex-wrap gap-3">
                        @if(!$user->is_approved)
                        <form action="{{ route('admin.members.approve', $user->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition duration-300">
                                <i class="fas fa-check mr-2"></i>Approve Member
                            </button>
                        </form>
                        @endif

                        @if($user->membership_type && (!$user->membership_expires_at || $user->membership_expires_at->isPast() || $user->membership_expires_at->diffInDays(now()) <= 30))
                        <form action="{{ route('admin.members.renew', $user->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition duration-300">
                                <i class="fas fa-sync-alt mr-2"></i>Renew Membership
                            </button>
                        </form>
                        @endif

                        @if(!$user->is_admin)
                        <form action="{{ route('admin.members.delete', $user->id) }}" method="POST" class="inline" 
                              onsubmit="return confirm('Are you sure you want to delete this member? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition duration-300">
                                <i class="fas fa-trash mr-2"></i>Delete Member
                            </button>
                        </form>
                        @endif

                        <a href="{{ route('admin.members.edit', $user->id) }}" 
                           class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-edit mr-2"></i>Edit Member
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection