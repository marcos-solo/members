@extends('layouts.welcome')  <!-- Changed from layouts.app -->

@section('title', 'SOFSREA')

@section('content')

@php
    // theme color
    $theme = 'green';
@endphp

<!-- Membership Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">Choose Your Membership</h2>
            <p class="text-gray-600 mt-2">Select the membership level that fits your profile</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <!-- Student Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                <div class="p-8">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Student</h3>
                        <div class="text-{{$theme}}-600">
                            <span class="text-3xl font-bold">KSh 1,500</span>
                            <span class="text-gray-500"> / year</span>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">Undergraduate/TVET in relevant discipline</p>
                    </div>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Discounted courses</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Mentorship and labs</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Community events</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('register', ['type' => 'student']) }}"
                       class="block w-full bg-{{$theme}}-600 text-white py-3 rounded-lg font-semibold hover:bg-{{$theme}}-700 transition-colors duration-300 text-center">
                        Apply Now
                    </a>
                </div>
            </div>

            <!-- Affiliate Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                <div class="p-8">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Affiliate</h3>
                        <div class="text-{{$theme}}-600">
                            <span class="text-3xl font-bold">KSh 8,000</span>
                            <span class="text-gray-500"> / year</span>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">Advisory members or moving toward full membership</p>
                    </div>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Network access</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Events & briefings</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Learning materials</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('register', ['type' => 'affiliate']) }}"
                       class="block w-full bg-{{$theme}}-600 text-white py-3 rounded-lg font-semibold hover:bg-{{$theme}}-700 transition-colors duration-300 text-center">
                        Apply Now
                    </a>
                </div>
            </div>

            <!-- Professional Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                <div class="p-8">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Professional</h3>
                        <div class="text-{{$theme}}-600">
                            <span class="text-3xl font-bold">KSh 5,000</span>
                            <span class="text-gray-500"> / year</span>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">>= 3 years in relevant practice</p>
                    </div>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Member directory</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Standards working groups</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Preferential rates</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('register', ['type' => 'professional']) }}"
                       class="block w-full bg-{{$theme}}-600 text-white py-3 rounded-lg font-semibold hover:bg-{{$theme}}-700 transition-colors duration-300 text-center">
                        Apply Now
                    </a>
                </div>
            </div>

            <!-- Fellow Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                <div class="p-8">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Fellow</h3>
                        <div class="text-{{$theme}}-600">
                            <span class="text-2xl font-bold">KSh 15,000</span>
                            <span class="text-gray-500"> / 2 years</span>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">For established members with outstanding contributions</p>
                    </div>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Recognition & leadership</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Program governance</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Speaking opportunities</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('register', ['type' => 'fellow']) }}"
                       class="block w-full bg-{{$theme}}-600 text-white py-3 rounded-lg font-semibold hover:bg-{{$theme}}-700 transition-colors duration-300 text-center">
                        Apply Now
                    </a>
                </div>
            </div>

            <!-- Corporate Card -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                <div class="p-8">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-800 mb-2">Corporate</h3>
                        <div class="text-{{$theme}}-600">
                            <span class="text-3xl font-bold">KSh 30,000</span>
                            <span class="text-gray-500"> / year</span>
                        </div>
                        <p class="text-gray-600 text-sm mt-2">Organizations aligned with SOFSREA's mandate</p>
                    </div>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Staff training discounts</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Joint events & briefings</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-{{$theme}}-500 mr-3"></i>
                            <span class="text-gray-700">Visibility & collaboration</span>
                        </div>
                    </div>
                    
                    <a href="{{ route('register', ['type' => 'corporate']) }}"
                       class="block w-full bg-{{$theme}}-600 text-white py-3 rounded-lg font-semibold hover:bg-{{$theme}}-700 transition-colors duration-300 text-center">
                        Apply Now
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection