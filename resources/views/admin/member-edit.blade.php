@extends('layouts.admin')

@section('title', 'Edit Member - ' . $user->name)

@section('content')
<div class="py-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Edit Member</h1>
                    <p class="text-gray-600">Editing profile of {{ $user->name }}</p>
                </div>
                <div class="flex space-x-3">
                    <a href="{{ route('admin.members.view', $user->id) }}" 
                       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-300">
                        <i class="fas fa-eye mr-2"></i>View Member
                    </a>
                    <a href="{{ route('admin.members') }}" 
                       class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition duration-300">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Members
                    </a>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-lg shadow-sm overflow-hidden">
            <form action="{{ route('admin.members.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="p-6 space-y-6">
                    <!-- Personal Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                @error('name')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                @error('email')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Membership Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Membership Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="membership_type" class="block text-sm font-medium text-gray-700 mb-2">Membership Type</label>
                                <select id="membership_type" name="membership_type" 
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">Select Membership Type</option>
                                    @foreach($memberships as $membership)
                                        <option value="{{ $membership->type }}" 
                                                {{ old('membership_type', $user->membership_type) == $membership->type ? 'selected' : '' }}>
                                            {{ ucfirst($membership->type) }} - ${{ number_format($membership->price, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('membership_type')
                                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Current Expiration</label>
                                <p class="text-gray-900 py-2">
                                    @if($user->membership_expires_at)
                                        {{ $user->membership_expires_at->format('F d, Y') }}
                                    @else
                                        <span class="text-gray-500">Not set</span>
                                    @endif
                                </p>
                                <p class="text-sm text-gray-500">Changing membership type will reset expiration date</p>
                            </div>
                        </div>
                    </div>

                    <!-- Account Settings -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Settings</h3>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <input type="checkbox" id="is_approved" name="is_approved" value="1" 
                                       {{ old('is_approved', $user->is_approved) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_approved" class="ml-2 block text-sm text-gray-900">
                                    Approve this member
                                </label>
                            </div>
                            
                            @if(auth()->user()->id !== $user->id)
                            <div class="flex items-center">
                                <input type="checkbox" id="is_admin" name="is_admin" value="1" 
                                       {{ old('is_admin', $user->is_admin) ? 'checked' : '' }}
                                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label for="is_admin" class="ml-2 block text-sm text-gray-900">
                                    Grant administrator privileges
                                </label>
                            </div>
                            @else
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                <p class="text-blue-800 text-sm">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    You cannot modify your own admin privileges.
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end space-x-3">
                    <a href="{{ route('admin.members') }}" 
                       class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-300">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                        Update Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection