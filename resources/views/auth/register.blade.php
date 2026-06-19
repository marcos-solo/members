@extends('layouts.welcome')

@section('title', 'Register - SOFSREA')

@section('content')

@php
    $theme = 'green';
@endphp

<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-4xl w-full">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Join SOFSREA</h2>
            <p class="text-gray-600 mt-2">Create your account and choose your membership</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Registration Form -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    @if(isset($membership) && isset($membershipType))
                        <div class="mb-6 p-4 bg-{{$theme}}-50 border border-{{$theme}}-200 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-{{$theme}}-800">Registering for: {{ ucfirst($membershipType) }} Membership</h3>
                                    <p class="text-{{$theme}}-600 text-sm">{{ $membership->description }}</p>
                                    @if($membership->price > 0)
                                        <p class="text-{{$theme}}-700 font-bold mt-2">
                                            Price: KSh {{ number_format($membership->price, 0) }} / 
                                            @if($membership->duration_days == 365)
                                                year
                                            @elseif($membership->duration_days == 730)
                                                2 years
                                            @else
                                                {{ $membership->duration_days }} days
                                            @endif
                                        </p>
                                    @else
                                        <p class="text-green-600 font-bold mt-2">Free Membership</p>
                                    @endif
                                </div>
                                <div class="text-{{$theme}}-600">
                                    @php
                                        $icons = [
                                            'student' => 'graduation-cap',
                                            'affiliate' => 'user-friends',
                                            'professional' => 'user-tie',
                                            'fellow' => 'award',
                                            'corporate' => 'building'
                                        ];
                                    @endphp
                                    <i class="fas fa-{{ $icons[$membershipType] ?? 'user' }} text-3xl"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden field for membership type -->
                        <input type="hidden" name="membership_type" value="{{ $membershipType }}">
                    @else
                        <!-- Membership Type Selection (if no type specified) -->
                        <div class="mb-6">
                            <label for="membership_type" class="block text-sm font-medium text-gray-700 mb-2">
                                Membership Type
                            </label>
                            <select id="membership_type" name="membership_type" 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{$theme}}-500 focus:border-transparent" required>
                                <option value="">Select Membership Type</option>
                                <option value="student">Student (KSh 1,500/year)</option>
                                <option value="affiliate">Affiliate (KSh 8,000/year)</option>
                                <option value="professional">Professional (KSh 5,000/year)</option>
                                <option value="fellow">Fellow (KSh 15,000/2 years)</option>
                                <option value="corporate">Corporate (KSh 30,000/year)</option>
                            </select>
                            @error('membership_type')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <!-- Name -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Full Name
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{$theme}}-500 focus:border-transparent"
                               required autofocus autocomplete="name">
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{$theme}}-500 focus:border-transparent"
                               required autocomplete="username">
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password
                        </label>
                        <input id="password" type="password" name="password" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{$theme}}-500 focus:border-transparent"
                               required autocomplete="new-password">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-6">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Confirm Password
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{$theme}}-500 focus:border-transparent"
                               required autocomplete="new-password">
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <a class="text-sm text-{{$theme}}-600 hover:text-{{$theme}}-800 font-medium" 
                           href="{{ route('login') }}">
                            Already have an account? Login here
                        </a>

                        <button type="submit" 
                                class="bg-{{$theme}}-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-{{$theme}}-700 transition-colors duration-300">
                            Create Account
                        </button>
                    </div>
                </form>
            </div>

            <!-- Membership Benefits Sidebar -->
            <div class="space-y-6">
                <div class="bg-{{$theme}}-50 border border-{{$theme}}-200 rounded-xl p-6">
                    <h3 class="text-xl font-bold text-{{$theme}}-700 mb-4">Why Join SOFSREA?</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-network-wired text-{{$theme}}-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Professional Network</h4>
                                <p class="text-gray-600 text-sm">Connect with forensic experts worldwide</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-graduation-cap text-{{$theme}}-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Continuous Learning</h4>
                                <p class="text-gray-600 text-sm">Access to latest research and training</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-certificate text-{{$theme}}-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Professional Recognition</h4>
                                <p class="text-gray-600 text-sm">Get certified and recognized in your field</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-hands-helping text-{{$theme}}-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Career Support</h4>
                                <p class="text-gray-600 text-sm">Mentorship and career advancement opportunities</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Need Help?</h3>
                    <p class="text-gray-600 text-sm mb-4">
                        If you have questions about membership types or registration, contact our support team.
                    </p>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center">
                            <i class="fas fa-envelope text-{{$theme}}-600 mr-2"></i>
                            <span>support@sofsrea.org</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-phone text-{{$theme}}-600 mr-2"></i>
                            <span>+254 700 123 456</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-clock text-{{$theme}}-600 mr-2"></i>
                            <span>Mon-Fri: 9:00 AM - 5:00 PM</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection