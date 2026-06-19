@extends('layouts.admin')

@section('title', 'Manage Certificates')
@section('subtitle', 'Certificate Management System')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Certificate Management</h2>
        <p class="text-gray-600">Manage professional certifications and their expiration dates</p>
    </div>
    <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300" 
            onclick="openCreateCertificateModal()">
        <i class="fas fa-plus mr-2"></i>Create New Certificate
    </button>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                    <i class="fas fa-certificate text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Certificates</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $totalCertificates }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100 text-green-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Active Certificates</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $activeCertificates }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100 text-orange-600">
                    <i class="fas fa-clock text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Expiring Soon</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $expiringCertificates }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white overflow-hidden shadow-sm rounded-lg">
        <div class="p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-red-100 text-red-600">
                    <i class="fas fa-exclamation-triangle text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Expired Certificates</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ $totalCertificates - $activeCertificates }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
<div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
    <div class="flex items-center">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>
</div>
@endif

@if(session('error'))
<div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
    <div class="flex items-center">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Recent Certificates -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900">Recent Certificates</h3>
                <div class="flex space-x-2">
                    <select class="px-3 py-1 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                        <option>All Types</option>
                        <option>Membership</option>
                        <option>Training</option>
                        <option>Achievement</option>
                    </select>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($recentCertificates as $certificate)
                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-300">
                        <div class="flex items-center space-x-4">
                            <div class="p-3 rounded-full bg-{{ 
                                $certificate->type == 'membership' ? 'blue' : 
                                ($certificate->type == 'training' ? 'green' : 
                                ($certificate->type == 'achievement' ? 'purple' : 'orange')) 
                            }}-100 text-{{ 
                                $certificate->type == 'membership' ? 'blue' : 
                                ($certificate->type == 'training' ? 'green' : 
                                ($certificate->type == 'achievement' ? 'purple' : 'orange')) 
                            }}-600">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $certificate->title }}</h4>
                                <p class="text-sm text-gray-500">Issued to {{ $certificate->user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $certificate->issued_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.certificates.download', $certificate->id) }}" 
                               class="text-blue-600 hover:text-blue-800 transition duration-300" title="Download Certificate">
                                <i class="fas fa-download"></i>
                            </a>
                            <a href="{{ route('admin.certificates.preview', $certificate->id) }}" 
                               class="text-green-600 hover:text-green-800 transition duration-300" title="Preview Certificate"
                               target="_blank">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.members.view', $certificate->user_id) }}" 
                               class="text-green-600 hover:text-green-800 transition duration-300" title="View Member">
                                <i class="fas fa-user"></i>
                            </a>
                            @if($certificate->isActive())
                            <form action="{{ route('admin.certificates.revoke', $certificate->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-800 transition duration-300" title="Revoke Certificate"
                                        onclick="return confirm('Revoke this certificate?')">
                                    <i class="fas fa-times"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-8">
                        <i class="fas fa-certificate text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">No certificates issued yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Certificate Types -->
    <div class="space-y-6">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Quick Actions</h3>
            </div>
            <div class="p-6 space-y-4">
                <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-200 transition duration-300"
                        onclick="openCreateCertificateModal()">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-file-certificate text-blue-600"></i>
                        <span class="font-medium text-gray-700">Issue New Certificate</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </button>

                <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-green-50 hover:border-green-200 transition duration-300">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-sync-alt text-green-600"></i>
                        <span class="font-medium text-gray-700">Renew Certificate</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </button>

                <button class="w-full flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-purple-50 hover:border-purple-200 transition duration-300">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-download text-purple-600"></i>
                        <span class="font-medium text-gray-700">Export Certificates</span>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </button>
            </div>
        </div>

        <!-- Certificate Types Distribution -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Certificate Types</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($certificateTypes as $type => $count)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-3 h-3 rounded-full bg-{{ 
                                $type == 'membership' ? 'blue' : 
                                ($type == 'training' ? 'green' : 
                                ($type == 'achievement' ? 'purple' : 'orange')) 
                            }}-500"></div>
                            <span class="text-sm font-medium text-gray-700 capitalize">{{ $type }}</span>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ $count }}</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-{{ 
                            $type == 'membership' ? 'blue' : 
                            ($type == 'training' ? 'green' : 
                            ($type == 'achievement' ? 'purple' : 'orange')) 
                        }}-500 h-2 rounded-full" style="width: {{ $totalCertificates > 0 ? ($count / $totalCertificates * 100) : 0 }}%"></div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- All Certificates Table -->
<div class="mt-8 bg-white rounded-lg shadow-sm">
    <div class="px-6 py-4 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">All Certificates</h3>
    </div>
    <div class="p-6">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Certificate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Member</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Issued</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Expires</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($allCertificates as $certificate)
                    <tr class="hover:bg-gray-50 transition duration-300">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="p-2 rounded-full bg-{{ 
                                    $certificate->type == 'membership' ? 'blue' : 
                                    ($certificate->type == 'training' ? 'green' : 
                                    ($certificate->type == 'achievement' ? 'purple' : 'orange')) 
                                }}-100 text-{{ 
                                    $certificate->type == 'membership' ? 'blue' : 
                                    ($certificate->type == 'training' ? 'green' : 
                                    ($certificate->type == 'achievement' ? 'purple' : 'orange')) 
                                }}-600 mr-3">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $certificate->title }}</div>
                                    <div class="text-sm text-gray-500">{{ $certificate->certificate_number }}</div>
                                    <div class="text-xs text-gray-400">{{ Str::limit($certificate->description, 50) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $certificate->user->name }}</div>
                            <div class="text-sm text-gray-500">{{ $certificate->user->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 capitalize">
                                {{ $certificate->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $certificate->issued_at->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($certificate->expires_at)
                                {{ $certificate->expires_at->format('M d, Y') }}
                                @if($certificate->expires_at->isPast())
                                    <div class="text-xs text-red-600">Expired</div>
                                @elseif($certificate->expires_at->diffInDays(now()) <= 30)
                                    <div class="text-xs text-orange-600">{{ $certificate->expires_at->diffInDays(now()) }} days left</div>
                                @endif
                            @else
                                <span class="text-gray-400">Never</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                {{ $certificate->isActive() ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $certificate->isActive() ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.certificates.download', $certificate->id) }}" 
                                   class="text-blue-600 hover:text-blue-900 transition duration-300" title="Download PDF"
                                   target="_blank">
                                    <i class="fas fa-download"></i>
                                </a>
                                <a href="{{ route('admin.certificates.preview', $certificate->id) }}" 
                                   class="text-green-600 hover:text-green-900 transition duration-300" title="Preview"
                                   target="_blank">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.members.view', $certificate->user_id) }}" 
                                   class="text-green-600 hover:text-green-900 transition duration-300" title="View Member">
                                    <i class="fas fa-user"></i>
                                </a>
                                @if($certificate->isActive())
                                <form action="{{ route('admin.certificates.revoke', $certificate->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-red-600 hover:text-red-900 transition duration-300" title="Revoke"
                                            onclick="return confirm('Revoke this certificate?')">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                                @else
                                <form action="{{ route('admin.certificates.renew', $certificate->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-purple-600 hover:text-purple-900 transition duration-300" title="Renew"
                                            onclick="return confirm('Renew this certificate?')">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                            <i class="fas fa-certificate text-4xl text-gray-300 mb-2 block"></i>
                            No certificates found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($allCertificates->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing {{ $allCertificates->firstItem() }} to {{ $allCertificates->lastItem() }} of {{ $allCertificates->total() }} results
                </div>
                <div class="flex space-x-2">
                    @if($allCertificates->onFirstPage())
                    <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                        Previous
                    </span>
                    @else
                    <a href="{{ $allCertificates->previousPageUrl() }}" class="px-3 py-1 text-blue-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Previous
                    </a>
                    @endif

                    @if($allCertificates->hasMorePages())
                    <a href="{{ $allCertificates->nextPageUrl() }}" class="px-3 py-1 text-blue-600 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                        Next
                    </a>
                    @else
                    <span class="px-3 py-1 text-gray-400 bg-gray-100 rounded-md cursor-not-allowed">
                        Next
                    </span>
                    @endif
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Create Certificate Modal -->
<div id="createCertificateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex justify-between items-center pb-3 border-b">
                <h3 class="text-xl font-semibold text-gray-900">Issue New Certificate</h3>
                <button onclick="closeCreateCertificateModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <form action="{{ route('admin.certificates.create') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">Select Member</label>
                    <select id="user_id" name="user_id" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Choose a member</option>
                        @foreach($users = \App\Models\User::where('is_approved', true)->get() as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }}) - {{ ucfirst($user->membership_type) }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Certificate Type</label>
                    <select id="type" name="type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select type</option>
                        <option value="membership">Membership Certificate</option>
                        <option value="training">Training Certificate</option>
                        <option value="achievement">Achievement Certificate</option>
                        <option value="other">Other Certificate</option>
                    </select>
                </div>
                
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Certificate Title</label>
                    <input type="text" id="title" name="title" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="e.g., Advanced Forensic Training Certificate">
                </div>
                
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea id="description" name="description" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Certificate description..."></textarea>
                </div>
                
                <div>
                    <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-2">Expiration Date (Optional)</label>
                    <input type="date" id="expires_at" name="expires_at"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                
                <div class="flex justify-end space-x-3 pt-4 border-t">
                    <button type="button" onclick="closeCreateCertificateModal()"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-300">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-300">
                        Issue Certificate
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- JavaScript for modal functionality -->
<script>
function openCreateCertificateModal() {
    document.getElementById('createCertificateModal').classList.remove('hidden');
}

function closeCreateCertificateModal() {
    document.getElementById('createCertificateModal').classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('createCertificateModal').addEventListener('click', function(e) {
    if (e.target.id === 'createCertificateModal') {
        closeCreateCertificateModal();
    }
});

// Handle download links
document.addEventListener('DOMContentLoaded', function() {
    const downloadLinks = document.querySelectorAll('a[href*="download"]');
    downloadLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Let the browser handle the download naturally
            // PDF will be downloaded directly
        });
    });
});
</script>
@endsection