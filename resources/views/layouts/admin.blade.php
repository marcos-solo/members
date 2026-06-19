<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Admin - {{ config('app.name', 'SOFSRA') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        
        <!-- Styles -->
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <!-- Admin Sidebar and Top Navigation -->
        <div class="flex h-screen">
            <!-- Sidebar -->
            <div class="w-64 bg-blue-800 text-white shadow-lg">
                <!-- Logo -->
                <div class="p-6 border-b border-blue-700">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-microscope text-2xl text-blue-300"></i>
                        <div>
                            <h1 class="text-xl font-bold">SOFSRA</h1>
                            <p class="text-blue-300 text-xs">Admin Panel</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="mt-6">
                    <div class="px-4 space-y-2">
                        <a href="{{ route('admin.dashboard') }}" 
                           class="flex items-center px-4 py-3 text-white bg-blue-700 rounded-lg hover:bg-blue-600 transition duration-300">
                            <i class="fas fa-tachometer-alt mr-3"></i>
                            Dashboard
                        </a>
                        
                        <a href="{{ route('admin.members') }}" 
                           class="flex items-center px-4 py-3 text-blue-200 rounded-lg hover:bg-blue-700 hover:text-white transition duration-300">
                            <i class="fas fa-users mr-3"></i>
                            Members
                        </a>
                        
                        <a href="{{ route('admin.badges') }}" 
                           class="flex items-center px-4 py-3 text-blue-200 rounded-lg hover:bg-blue-700 hover:text-white transition duration-300">
                            <i class="fas fa-id-badge mr-3"></i>
                            Badges
                        </a>
                        
                        <a href="{{ route('admin.certificates') }}" 
                           class="flex items-center px-4 py-3 text-blue-200 rounded-lg hover:bg-blue-700 hover:text-white transition duration-300">
                            <i class="fas fa-certificate mr-3"></i>
                            Certificates
                        </a>

                        <!-- Divider -->
                        <div class="border-t border-blue-700 my-2"></div>

                        <a href="{{ route('dashboard') }}" 
                           class="flex items-center px-4 py-3 text-blue-200 rounded-lg hover:bg-blue-700 hover:text-white transition duration-300">
                            <i class="fas fa-user mr-3"></i>
                            User Dashboard
                        </a>
                        
                        <a href="{{ route('home') }}" 
                           class="flex items-center px-4 py-3 text-blue-200 rounded-lg hover:bg-blue-700 hover:text-white transition duration-300">
                            <i class="fas fa-home mr-3"></i>
                            Frontend
                        </a>
                    </div>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <!-- Top Header -->
                <header class="bg-white shadow-sm border-b border-gray-200">
                    <div class="flex justify-between items-center px-6 py-4">
                        <div>
                            <h1 class="text-2xl font-semibold text-gray-800">
                                @yield('title', 'Admin Dashboard')
                            </h1>
                            <p class="text-gray-600 text-sm">
                                @yield('subtitle', 'SOFSRA Management System')
                            </p>
                        </div>
                        
                        <div class="flex items-center space-x-4">
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-800">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-600">Administrator</p>
                            </div>
                            <div class="relative">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg transition duration-300">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto p-6">
                    <!-- Notifications -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Main Content -->
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>