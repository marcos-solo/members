@php
    $logoBase64 = '';
    $logoPath = public_path('images/sofsrea-logo.png');
    if (file_exists($logoPath)) {
        $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
    }

    $sealBase64 = '';
    $sealPath = public_path('images/seal.jpg');
    if (file_exists($sealPath)) {
        $sealBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($sealPath));
    }

    $sigBase64 = '';
    $sigPath = public_path('images/signature.jpg');
    if (file_exists($sigPath)) {
        $sigBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($sigPath));
    }

    $bgBase64 = '';
    $bgPath = public_path('images/cert-bg.jpg');
    if (file_exists($bgPath)) {
        $bgBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($bgPath));
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate Preview - {{ $certificate->title }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-8">
        <div class="max-w-4xl mx-auto bg-transparent shadow-xl rounded-lg overflow-hidden relative" style="background-image: url('{{ $bgBase64 }}'); background-size: cover; background-position: center;">
            <!-- Corner Bubble Decorations -->
            <div class="absolute top-2 left-2 w-32 h-32 pointer-events-none z-10">
                <div class="absolute rounded-full border border-green-700/30 bg-white/20 shadow-[inset_0_4px_8px_rgba(255,255,255,0.7),_inset_-2px_-2px_4px_rgba(0,0,0,0.05)] w-20 h-20 top-2 left-2"></div>
                <div class="absolute rounded-full border border-green-700/30 bg-white/20 shadow-[inset_0_4px_8px_rgba(255,255,255,0.7),_inset_-2px_-2px_4px_rgba(0,0,0,0.05)] w-12 h-12 top-14 left-14"></div>
                <div class="absolute rounded-full border border-green-700/30 bg-white/20 shadow-[inset_0_4px_8px_rgba(255,255,255,0.7),_inset_-2px_-2px_4px_rgba(0,0,0,0.05)] w-6 h-6 top-6 left-20"></div>
            </div>
            <div class="absolute bottom-2 right-2 w-32 h-32 pointer-events-none z-10">
                <div class="absolute rounded-full border border-green-700/30 bg-white/20 shadow-[inset_0_4px_8px_rgba(255,255,255,0.7),_inset_-2px_-2px_4px_rgba(0,0,0,0.05)] w-20 h-20 bottom-2 right-2"></div>
                <div class="absolute rounded-full border border-green-700/30 bg-white/20 shadow-[inset_0_4px_8px_rgba(255,255,255,0.7),_inset_-2px_-2px_4px_rgba(0,0,0,0.05)] w-12 h-12 bottom-14 right-14"></div>
                <div class="absolute rounded-full border border-green-700/30 bg-white/20 shadow-[inset_0_4px_8px_rgba(255,255,255,0.7),_inset_-2px_-2px_4px_rgba(0,0,0,0.05)] w-6 h-6 bottom-6 right-20"></div>
            </div>
            <!-- Header -->
            <div class="bg-green-800/90 backdrop-blur-sm text-white p-6 relative z-0">
                <div class="flex justify-between items-center">
                    <div>
                        @if($logoBase64)
                            <img src="{{ $logoBase64 }}" alt="SOFSREA Logo" class="h-20 mx-auto mb-2">
                        @endif
                        <h1 class="text-3xl font-bold">SOFSREA</h1>
                        <p class="text-green-200">Society of Forensic Science Researchers & Experts Association</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm">Certificate ID: {{ $certificate->certificate_number }}</p>
                        <p class="text-sm">Issued: {{ $certificate->issued_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <!-- Certificate Body -->
            <div class="p-8">
                <div class="text-center mb-8">
                    <div class="inline-block p-4 bg-green-100 rounded-full mb-4">
                        <i class="fas fa-certificate text-5xl text-green-600"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-2">CERTIFICATE OF MEMBERSHIP</h2>
                    <p class="text-gray-600">This certificate is proudly presented to</p>
                </div>

                <div class="text-center mb-8">
                    <h3 class="text-3xl font-bold text-green-700 mb-2">{{ $certificate->user->name }}</h3>
                    <p class="text-gray-600">In recognition of their membership and contributions to</p>
                    <p class="text-lg font-semibold text-gray-800">{{ $certificate->title }}</p>
                </div>

                <div class="border-t border-b border-gray-200 py-6 mb-6">
                    <p class="text-gray-700 text-center italic">
                        "{{ $certificate->description }}"
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-6 mb-8">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-bold text-gray-700 mb-2">Certificate Details</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Type:</span>
                                <span class="font-medium capitalize">{{ $certificate->type }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="font-medium {{ $certificate->isActive() ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $certificate->isActive() ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Issued On:</span>
                                <span class="font-medium">{{ $certificate->issued_at->format('F d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Expires On:</span>
                                <span class="font-medium {{ $certificate->expires_at && $certificate->expires_at->isPast() ? 'text-red-600' : 'text-gray-800' }}">
                                    {{ $certificate->expires_at ? $certificate->expires_at->format('F d, Y') : 'Never' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h4 class="font-bold text-gray-700 mb-2">Member Information</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Member ID:</span>
                                <span class="font-medium">#{{ str_pad($certificate->user->id, 6, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Membership Type:</span>
                                <span class="font-medium capitalize">{{ $certificate->user->membership_type ?? 'Standard' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Member Since:</span>
                                <span class="font-medium">{{ $certificate->user->created_at->format('M d, Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Approval Status:</span>
                                <span class="font-medium {{ $certificate->user->is_approved ? 'text-green-600' : 'text-yellow-600' }}">
                                    {{ $certificate->user->is_approved ? 'Approved' : 'Pending' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Signature -->
                <div class="flex justify-center items-end mt-12 pt-8 border-t border-gray-200">
                    <div class="text-center">
                        <div class="mb-4">
                            @if($sigBase64)
                                <img src="{{ $sigBase64 }}" alt="Signature" class="mx-auto" style="height: 70px; width: 70px; object-fit: contain;">
                            @else
                                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='70' viewBox='0 0 220 70'%3E%3Ctext x='110' y='40' text-anchor='middle' font-family='Segoe Script, Arial, sans-serif' font-size='28' fill='%23333333'%3EJames Mwenda Ndiu%3C/text%3E%3C/svg%3E" 
                                     alt="Signature" class="mx-auto">
                            @endif
                        </div>
                        <p class="font-bold text-gray-800">James Mwenda Ndiu</p>
                        <p class="text-sm text-gray-600">CEO, SOFSREA</p>
                    </div>
                </div>

                <!-- Official Seal -->
                <div class="text-center mt-12">
                    @if($sealBase64)
                        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full border-4 border-green-700 bg-white shadow-lg mx-auto overflow-hidden">
                            <img src="{{ $sealBase64 }}" alt="Official Seal" class="w-full h-full object-cover">
                        </div>
                    @else
                        <div class="inline-flex items-center justify-center w-32 h-32 rounded-full border-4 border-green-700 bg-white shadow-lg mx-auto">
                            <div class="text-center">
                                <div class="text-xs uppercase tracking-[0.25em] text-green-700">Official</div>
                                <div class="text-lg font-black text-green-900">SOFSREA</div>
                                <div class="text-xs uppercase tracking-[0.25em] text-green-700">Seal</div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-100 p-6 border-t border-gray-200">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-sm text-gray-600">
                            <i class="fas fa-shield-alt mr-2"></i>
                            This certificate can be verified at: https://sofsrea.org/verify
                        </p>
                    </div>
                    <div class="text-right">
                        <a href="{{ route('member.certificates.download', $certificate->id) }}" 
                           class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700 transition inline-flex items-center">
                            <i class="fas fa-download mr-2"></i> Download PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Back to Dashboard -->
        <div class="text-center mt-8">
            <a href="{{ route('dashboard') }}" 
               class="inline-flex items-center text-green-600 hover:text-green-800">
                <i class="fas fa-arrow-left mr-2"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <script>
        // Print functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-print option (optional)
            // setTimeout(() => window.print(), 1000);
            
            // Add print button
            const printBtn = document.createElement('button');
            printBtn.innerHTML = '<i class="fas fa-print mr-2"></i> Print Certificate';
            printBtn.className = 'fixed bottom-4 right-4 bg-purple-600 text-white px-4 py-2 rounded-lg shadow-lg hover:bg-purple-700 transition';
            printBtn.onclick = () => window.print();
            document.body.appendChild(printBtn);
        });
    </script>
</body>
</html>