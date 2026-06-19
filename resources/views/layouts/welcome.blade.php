<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SOFSREA') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

<div class="min-h-screen flex flex-col">

    <!-- ========================= SIMPLE NAVIGATION ========================= -->
    <nav class="bg-white shadow-md py-4">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex justify-between items-center">
                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <i class="fas fa-microscope text-2xl text-green-700"></i>
                    <h1 class="text-2xl font-bold text-green-700">SOFSREA</h1>
                </div>

                <!-- Auth Links (only show on welcome pages) -->
                <div class="flex items-center space-x-4">
                    <a href="{{ route('login') }}" 
                       class="text-green-700 hover:text-green-800 font-medium">
                        <i class="fas fa-sign-in-alt mr-1"></i> Login
                    </a>
                    <a href="{{ route('register') }}" 
                       class="bg-green-600 text-white px-4 py-2 rounded-lg font-medium hover:bg-green-700 transition">
                        <i class="fas fa-user-plus mr-1"></i> Register
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- ========================= MAIN CONTENT ========================= -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- ========================= SIMPLE FOOTER ========================= -->
<footer class="bg-gray-900 text-white py-10 mt-12">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-10">

        <!-- ABOUT -->
        <div>
            <h3 class="text-xl font-bold text-green-400 mb-3">SOFSREA</h3>
            <p class="text-gray-300 text-sm leading-relaxed">
                SOFSREA is a cybersecurity and digital forensics organization dedicated 
                to cyber threat analysis, forensic investigations, and security education.
            </p>
            <p class="text-gray-400 mt-3 text-sm">Founded in 2021</p>
        </div>

        <!-- CONTACT -->
        <div>
            <h3 class="text-lg font-semibold text-green-400 mb-3">Contact</h3>
            <p class="text-gray-300 text-sm"><i class="fas fa-phone mr-2"></i> +254 712 345 678</p>
            <p class="text-gray-300 text-sm"><i class="fas fa-headset mr-2"></i> Support (English)</p>

            <div class="mt-4">
                <h4 class="text-green-300 font-semibold text-sm mb-1">Address</h4>
                <p class="text-gray-300 text-sm">3rd Floor, Elysee Plaza</p>
                <p class="text-gray-300 text-sm">Kilimani Road, Nairobi</p>
                <p class="text-gray-300 text-sm">00100, Kenya</p>
            </div>
        </div>

        <!-- SOCIAL LINKS -->
        <div>
            <h3 class="text-lg font-semibold text-green-400 mb-3">Connect with Us</h3>
            <div class="flex space-x-4 justify-center md:justify-start">
                <a href="https://www.linkedin.com/company/sofsrea" class="text-gray-300 hover:text-green-400 text-xl">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="https://twitter.com/sofsrea" class="text-gray-300 hover:text-green-400 text-xl">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="https://github.com/sofsrea" class="text-gray-300 hover:text-green-400 text-xl">
                    <i class="fab fa-github"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- COPYRIGHT -->
    <div class="border-t border-gray-700 mt-10 pt-6 text-center text-gray-400 text-sm">
        <p>&copy; {{ date('Y') }} SOFSREA. All Rights Reserved.</p>
    </div>
</footer>


</div>

</body>
</html>