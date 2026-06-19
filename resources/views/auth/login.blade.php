@extends('layouts.welcome')

@section('title', 'Login - SOFSREA')

@section('content')

@php
    $theme = 'green';
@endphp

<div class="min-h-screen flex items-center justify-center py-12 px-4">
    <div class="max-w-4xl w-full">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">Welcome Back to SOFSREA</h2>
            <p class="text-gray-600 mt-2">Sign in to access your membership benefits</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Login Form -->
            <div class="bg-white rounded-xl shadow-lg p-8">
                <!-- Session Status -->
                @if (session('status'))
                    <div class="mb-4 p-3 bg-{{$theme}}-100 border border-{{$theme}}-200 text-{{$theme}}-700 rounded-lg">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" 
                               class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-{{$theme}}-500 focus:border-transparent"
                               required autofocus autocomplete="username">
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
                               required autocomplete="current-password">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-6">
                        <div class="flex items-center">
                            <input id="remember_me" type="checkbox" name="remember"
                                   class="h-4 w-4 text-{{$theme}}-600 focus:ring-{{$theme}}-500 border-gray-300 rounded">
                            <label for="remember_me" class="ml-2 text-sm text-gray-600">
                                Remember me
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" 
                               class="text-sm text-{{$theme}}-600 hover:text-{{$theme}}-800 font-medium">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" 
                            class="w-full bg-{{$theme}}-600 text-white p-3 rounded-lg font-semibold hover:bg-{{$theme}}-700 transition-colors duration-300 mb-4">
                        Sign In
                    </button>

                    <div class="text-center">
                        <p class="text-gray-600 text-sm">
                            Don't have an account? 
                            <a href="{{ route('register') }}" class="text-{{$theme}}-600 hover:text-{{$theme}}-800 font-medium">
                                Register here
                            </a>
                        </p>
                    </div>
                </form>
            </div>

            <!-- Benefits Sidebar -->
            <div class="space-y-6">
                <!-- Membership Benefits -->
                <div class="bg-{{$theme}}-50 border border-{{$theme}}-200 rounded-xl p-6">
                    <h3 class="text-xl font-bold text-{{$theme}}-700 mb-4">Your Membership Benefits</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-newspaper text-{{$theme}}-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Research Access</h4>
                                <p class="text-gray-600 text-sm">Access latest forensic research publications</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-calendar-alt text-{{$theme}}-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Events & Webinars</h4>
                                <p class="text-gray-600 text-sm">Join exclusive member-only events</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-users text-{{$theme}}-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Professional Network</h4>
                                <p class="text-gray-600 text-sm">Connect with forensic experts</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-certificate text-{{$theme}}-600 mt-1 mr-3"></i>
                            <div>
                                <h4 class="font-semibold text-gray-800">Certification</h4>
                                <p class="text-gray-600 text-sm">Maintain professional certification status</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Member Testimonial -->
                <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
                    <div class="flex items-start mb-4">
                        <div class="bg-{{$theme}}-100 p-3 rounded-full mr-4">
                            <i class="fas fa-user-md text-{{$theme}}-600 text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">Dr. Jane Kamau</h4>
                            <p class="text-gray-500 text-sm">Forensic Pathologist, Fellow Member</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic">
                        "SOFSREA has been instrumental in advancing my career through research collaborations and professional networking opportunities."
                    </p>
                </div>

                <!-- Quick Stats -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-6">
                    <h4 class="font-bold text-gray-800 mb-4">Our Community</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-{{$theme}}-600">5,000+</div>
                            <div class="text-gray-600 text-sm">Members</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-{{$theme}}-600">50+</div>
                            <div class="text-gray-600 text-sm">Countries</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-{{$theme}}-600">200+</div>
                            <div class="text-gray-600 text-sm">Research Papers</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-{{$theme}}-600">10+</div>
                            <div class="text-gray-600 text-sm">Years</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection