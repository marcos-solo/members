<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SOFSREA') }} - @yield('title', 'Dashboard')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js for dropdowns -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .dropdown-enter {
            opacity: 0;
            transform: translateY(-10px);
        }
        .dropdown-enter-active {
            opacity: 1;
            transform: translateY(0);
            transition: opacity 200ms, transform 200ms;
        }
        .dropdown-leave {
            opacity: 1;
            transform: translateY(0);
        }
        .dropdown-leave-active {
            opacity: 0;
            transform: translateY(-10px);
            transition: opacity 200ms, transform 200ms;
        }
    </style>
</head>

<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen flex flex-col">
        <!-- ========================= NAVIGATION ========================= -->
        <nav class="bg-green-700 text-white shadow-lg sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-4">
                    <!-- Logo + Title -->
                    <a href="{{ route('home') }}" class="flex items-center space-x-4 hover:opacity-90 transition">
                        <i class="fas fa-microscope text-3xl text-white"></i>
                        <div>
                            <h1 class="text-2xl font-extrabold tracking-wide">SOFSREA</h1>
                            <p class="text-green-200 text-sm">
                                Society of Forensic Science Researchers & Experts Association
                            </p>
                        </div>
                    </a>

                    <!-- Desktop Navigation Links -->
                    <div class="hidden md:flex space-x-6 items-center font-medium">
                        <a href="{{ route('home') }}"
                           class="hover:text-green-200 transition px-3 py-2 rounded {{ request()->routeIs('home') ? 'bg-green-800' : '' }}">
                            <i class="fas fa-home mr-2"></i> Home
                        </a>

                        @auth
                            <a href="{{ route('dashboard') }}" 
                               class="hover:text-green-200 transition px-3 py-2 rounded {{ request()->routeIs('dashboard') ? 'bg-green-800' : '' }}">
                                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                            </a>

                            @if(Auth::user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}"
                                   class="hover:text-green-200 transition px-3 py-2 rounded {{ request()->is('admin*') ? 'bg-green-800' : '' }}">
                                    <i class="fas fa-cog mr-2"></i> Admin
                                </a>
                            @endif

                            <!-- User Dropdown with Alpine.js -->
                            <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                                <button @click="open = !open" 
                                        class="flex items-center hover:text-green-200 transition px-3 py-2 rounded focus:outline-none">
                                    <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center mr-2">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <span class="mr-2">{{ Auth::user()->name }}</span>
                                    <i class="fas fa-chevron-down text-sm transition-transform" :class="{'rotate-180': open}"></i>
                                </button>

                                <!-- Dropdown Menu -->
                                <div x-show="open" 
                                     x-transition:enter="dropdown-enter"
                                     x-transition:enter-start="dropdown-enter"
                                     x-transition:enter-end="dropdown-enter-active"
                                     x-transition:leave="dropdown-leave"
                                     x-transition:leave-start="dropdown-leave"
                                     x-transition:leave-end="dropdown-leave-active"
                                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-1 z-50 border border-gray-200">
                                    <a href="{{ route('profile.edit') }}" 
                                       class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-user-circle mr-2"></i> Profile
                                    </a>
                                    <a href="{{ route('dashboard') }}" 
                                       class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                    </a>
                                    <div class="border-t border-gray-200 my-1"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100">
                                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                        </button>
                                    </form>
                                </div>
                            </div>

                        @else
                            <a href="{{ route('login') }}" 
                               class="hover:text-green-200 transition px-3 py-2 rounded {{ request()->routeIs('login') ? 'bg-green-800' : '' }}">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login
                            </a>

                            <a href="{{ route('register') }}" 
                               class="bg-white text-green-700 px-4 py-2 rounded-lg font-semibold hover:bg-green-50 transition">
                                <i class="fas fa-user-plus mr-2"></i> Register
                            </a>
                        @endauth
                    </div>

                    <!-- Mobile menu button -->
                    <button class="md:hidden text-white focus:outline-none" 
                            id="mobile-menu-button" 
                            aria-label="Toggle mobile menu">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>

                <!-- Mobile menu -->
                <div class="md:hidden hidden pt-4 pb-3 border-t border-green-600" id="mobile-menu">
                    <div class="space-y-2">
                        <a href="{{ route('home') }}" 
                           class="block px-3 py-2 rounded hover:bg-green-600 {{ request()->routeIs('home') ? 'bg-green-800' : '' }}">
                            <i class="fas fa-home mr-3"></i> Home
                        </a>
                        
                        @auth
                            <a href="{{ route('dashboard') }}" 
                               class="block px-3 py-2 rounded hover:bg-green-600 {{ request()->routeIs('dashboard') ? 'bg-green-800' : '' }}">
                                <i class="fas fa-tachometer-alt mr-3"></i> Dashboard
                            </a>
                            
                            @if(Auth::user()->is_admin)
                                <a href="{{ route('admin.dashboard') }}" 
                                   class="block px-3 py-2 rounded hover:bg-green-600 {{ request()->is('admin*') ? 'bg-green-800' : '' }}">
                                    <i class="fas fa-cog mr-3"></i> Admin
                                </a>
                            @endif
                            
                            <a href="{{ route('profile.edit') }}" 
                               class="block px-3 py-2 rounded hover:bg-green-600 {{ request()->routeIs('profile.edit') ? 'bg-green-800' : '' }}">
                                <i class="fas fa-user-circle mr-3"></i> Profile
                            </a>
                            
                            <div class="pt-2 border-t border-green-600">
                                <div class="px-3 py-2 text-green-200">
                                    <i class="fas fa-user mr-3"></i>
                                    {{ Auth::user()->name }}
                                </div>
                            </div>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" 
                                        class="w-full text-left px-3 py-2 rounded hover:bg-green-600 text-red-300">
                                    <i class="fas fa-sign-out-alt mr-3"></i> Logout
                                </button>
                            </form>
                            
                        @else
                            <a href="{{ route('login') }}" 
                               class="block px-3 py-2 rounded hover:bg-green-600 {{ request()->routeIs('login') ? 'bg-green-800' : '' }}">
                                <i class="fas fa-sign-in-alt mr-3"></i> Login
                            </a>
                            
                            <a href="{{ route('register') }}" 
                               class="block px-3 py-2 rounded hover:bg-green-600 {{ request()->routeIs('register') ? 'bg-green-800' : '' }}">
                                <i class="fas fa-user-plus mr-3"></i> Register
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <!-- ========================= PAGE CONTENT ========================= -->
        <main class="flex-grow">
            <!-- Page Heading -->
            @hasSection('header')
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        @yield('header')
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <div class="py-6">
                @yield('content')
            </div>
        </main>

        <!-- ========================= FOOTER ========================= -->
        <footer class="bg-green-800 text-white py-10 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                    <div>
                        <h3 class="text-lg font-bold mb-3">SOFSREA</h3>
                        <p class="text-green-200">
                            Society of Forensic Science Researchers and Experts Association —  
                            Advancing forensic science, ethical practice, and research excellence.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold mb-3">Quick Links</h3>
                        <ul class="space-y-2 text-green-200">
                            <li>
                                <a href="{{ route('dashboard') }}" class="hover:text-white transition">
                                    <i class="fas fa-arrow-right mr-2"></i> Dashboard
                                </a>
                            </li>
                            <li>
                                <a href="#" class="hover:text-white transition">
                                    <i class="fas fa-id-card mr-2"></i> Membership
                                </a>
                            </li>
                            <li>
                                <a href="#" class="hover:text-white transition">
                                    <i class="fas fa-award mr-2"></i> Badges
                                </a>
                            </li>
                            <li>
                                <a href="#" class="hover:text-white transition">
                                    <i class="fas fa-certificate mr-2"></i> Certificates
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold mb-3">Contact Info</h3>
                        <div class="space-y-2 text-green-200">
                            <p><i class="fas fa-envelope mr-3"></i> info@sofsrea.org</p>
                            <p><i class="fas fa-phone mr-3"></i> +254 700 123 456</p>
                            <p><i class="fas fa-map-marker-alt mr-3"></i> Nairobi, Kenya</p>
                        </div>
                    </div>
                </div>

                <div class="border-t border-green-700 mt-8 pt-6 text-center text-green-200">
                    <p>&copy; {{ date('Y') }} SOFSREA. All Rights Reserved.</p>
                    <p class="text-sm mt-2">Society of Forensic Science Researchers & Experts Association</p>
                </div>
            </div>
        </footer>
    </div>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');
            
            mobileMenuButton.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
                // Toggle icon between bars and times
                const icon = mobileMenuButton.querySelector('i');
                if (icon.classList.contains('fa-bars')) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            });

            // Close mobile menu when clicking a link
            mobileMenu.querySelectorAll('a').forEach(link => {
                link.addEventListener('click', () => {
                    mobileMenu.classList.add('hidden');
                    mobileMenuButton.querySelector('i').classList.remove('fa-times');
                    mobileMenuButton.querySelector('i').classList.add('fa-bars');
                });
            });

            // Handle active states for mobile
            const currentPath = window.location.pathname;
            mobileMenu.querySelectorAll('a').forEach(link => {
                if (link.getAttribute('href') === currentPath) {
                    link.classList.add('bg-green-800');
                }
            });
        });

        // Add smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>