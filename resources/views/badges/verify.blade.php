<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credential Verification | Memba</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-[#f8fafc] text-slate-800 font-sans min-h-screen flex flex-col justify-between selection:bg-emerald-500 selection:text-white">
    <!-- Visual Backdrop Accent Blobs -->
    <div class="fixed top-0 left-1/4 -z-10 h-[500px] w-[500px] rounded-full bg-emerald-100/50 blur-3xl pointer-events-none"></div>
    <div class="fixed bottom-0 right-1/4 -z-10 h-[500px] w-[500px] rounded-full bg-indigo-100/40 blur-3xl pointer-events-none"></div>

    <!-- Header -->
    <header class="w-full py-6 px-4 max-w-7xl mx-auto flex items-center justify-between border-b border-slate-100 bg-white/40 backdrop-blur-md">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-tr from-emerald-600 to-teal-600 text-white shadow-lg shadow-emerald-600/30">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900 flex items-center gap-1.5">
                    Memba <span class="h-2 w-2 rounded-full bg-teal-600"></span>
                </h1>
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400">Verification</p>
            </div>
        </div>
        <span class="text-xs font-semibold text-slate-500 bg-white px-3 py-1.5 rounded-lg border border-slate-100 shadow-sm">
            Official Registry
        </span>
    </header>

    <!-- Main Verification Box -->
    <main class="flex-1 w-full max-w-lg mx-auto py-12 px-4 flex flex-col justify-center">
        @if($badge)
            @if($valid)
                <!-- Valid Badge Card -->
                <div class="bg-white rounded-3xl border border-emerald-100 p-8 shadow-xl relative overflow-hidden animate-in fade-in zoom-in-95 duration-300">
                    {/* Glow effect */}
                    <div class="absolute top-0 right-0 -mt-16 -mr-16 h-36 w-36 rounded-full bg-emerald-500/10 blur-2xl"></div>

                    <div class="flex flex-col items-center text-center">
                        <div class="h-16 w-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 border border-emerald-100 shadow-sm shadow-emerald-500/10">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                            </svg>
                        </div>
                        
                        <div class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3.5 py-1 text-xs font-bold text-emerald-700 border border-emerald-100">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Verified Credential
                        </div>

                        <h2 class="mt-6 text-2xl font-black text-slate-900 leading-tight">
                            {{ $badge->name }}
                        </h2>
                        <p class="mt-2 text-sm text-slate-500 max-w-sm">
                            {{ $badge->description }}
                        </p>

                        <div class="w-full border-t border-slate-100 my-6"></div>

                        <!-- Details list -->
                        <div class="w-full space-y-3.5 text-left text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-400 font-semibold">Recipient Name</span>
                                <span class="font-bold text-slate-800">{{ $badge->user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400 font-semibold">Recipient Email</span>
                                <span class="font-bold text-slate-800">{{ $badge->user->email }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400 font-semibold">Date Issued</span>
                                <span class="font-bold text-slate-800">{{ $badge->awarded_at->format('F d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400 font-semibold">Expiration Date</span>
                                <span class="font-bold text-slate-800">
                                    {{ $badge->expires_at ? $badge->expires_at->format('F d, Y') : 'Never Expires' }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400 font-semibold">Verification Code</span>
                                <span class="font-mono text-xs font-bold text-slate-500 bg-slate-50 px-2 py-0.5 rounded border border-slate-150 uppercase">
                                    BADGE-{{ str_pad($badge->id, 6, '0', STR_PAD_LEFT) }}
                                </span>
                            </div>
                        </div>

                        <!-- Validity Message -->
                        <div class="mt-6 w-full p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100/50 text-xs text-center font-bold text-emerald-800">
                            {{ $message }}
                        </div>
                    </div>
                </div>
            @else
                <!-- Expired/Inactive Badge Card -->
                <div class="bg-white rounded-3xl border border-amber-100 p-8 shadow-xl relative overflow-hidden animate-in fade-in zoom-in-95 duration-300">
                    <div class="absolute top-0 right-0 -mt-16 -mr-16 h-36 w-36 rounded-full bg-amber-500/10 blur-2xl"></div>

                    <div class="flex flex-col items-center text-center">
                        <div class="h-16 w-16 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-600 border border-amber-100 shadow-sm shadow-amber-500/10">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-8 h-8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                            </svg>
                        </div>
                        
                        <div class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3.5 py-1 text-xs font-bold text-amber-700 border border-amber-100">
                            Inactive / Expired
                        </div>

                        <h2 class="mt-6 text-2xl font-black text-slate-800 leading-tight">
                            {{ $badge->name }}
                        </h2>
                        
                        <div class="w-full border-t border-slate-100 my-6"></div>

                        <!-- Details list -->
                        <div class="w-full space-y-3.5 text-left text-sm">
                            <div class="flex justify-between">
                                <span class="text-slate-400 font-semibold">Recipient Name</span>
                                <span class="font-bold text-slate-700">{{ $badge->user->name }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400 font-semibold">Date Issued</span>
                                <span class="font-bold text-slate-700">{{ $badge->awarded_at->format('F d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-400 font-semibold">Expiration Date</span>
                                <span class="font-bold text-amber-600">
                                    {{ $badge->expires_at ? $badge->expires_at->format('F d, Y') : 'Expired' }}
                                </span>
                            </div>
                        </div>

                        <div class="mt-6 w-full p-4 rounded-2xl bg-amber-50/50 border border-amber-100/50 text-xs text-center font-bold text-amber-800">
                            {{ $message }}
                        </div>
                    </div>
                </div>
            @endif
        @else
            <!-- Invalid Identification Card -->
            <div class="bg-white rounded-3xl border border-rose-100 p-8 shadow-xl relative overflow-hidden animate-in fade-in zoom-in-95 duration-300">
                <div class="absolute top-0 right-0 -mt-16 -mr-16 h-36 w-36 rounded-full bg-rose-500/10 blur-2xl"></div>

                <div class="flex flex-col items-center text-center">
                    <div class="h-16 w-16 bg-rose-50 rounded-2xl flex items-center justify-center text-rose-600 border border-rose-100 shadow-sm shadow-rose-500/10">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-8 h-8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                        </svg>
                    </div>
                    
                    <div class="mt-4 inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-3.5 py-1 text-xs font-bold text-rose-700 border border-rose-100">
                        Invalid Credential
                    </div>

                    <h2 class="mt-6 text-2xl font-black text-slate-800 leading-tight">
                        Verification Failed
                    </h2>
                    <p class="mt-2 text-sm text-slate-400 max-w-sm">
                        {{ $message }}
                    </p>
                    
                    <div class="w-full border-t border-slate-100 my-6"></div>

                    <p class="text-xs text-slate-500 leading-relaxed">
                        This identification number is unrecognized. If you believe this is an error, please reach out to the administrator of the credential issuing body.
                    </p>
                </div>
            </div>
        @endif
    </main>

    <!-- Footer -->
    <footer class="w-full py-8 text-center text-xs text-slate-400 bg-white/20 border-t border-slate-100 mt-12">
        <p>&copy; {{ date('Y') }} SOFSREA. All Rights Reserved.</p>
        <p class="mt-1 font-semibold text-slate-500 hover:underline cursor-pointer">Official Forensic Science & Researchers Association Portal</p>
    </footer>
</body>
</html>
