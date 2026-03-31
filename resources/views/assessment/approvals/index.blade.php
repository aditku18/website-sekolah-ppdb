@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Approval Nilai</h1>
                <p class="text-gray-600">Review dan approve nilai yang disubmit oleh guru</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kelas</label>
                <select name="classroom_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kelas</option>
                    <!-- Options will be populated dynamically -->
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mata Pelajaran</label>
                <select name="subject_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Mapel</option>
                    <!-- Options will be populated dynamically -->
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Grade Entries Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penilaian</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nilai</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dikirim Oleh</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($gradeEntries ?? [] as $gradeEntry)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($gradeEntry->student->name) }}&color=7F9CF5&background=EBF4FF" alt="">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $gradeEntry->student->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $gradeEntry->student->nisn ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $gradeEntry->assessmentSchedule->title }}</div>
                            <div class="text-sm text-gray-500">
                                {{ $gradeEntry->assessmentSchedule->classroom->name }} | 
                                {{ $gradeEntry->assessmentSchedule->subject->name }}
                            </div>
                            <div class="text-xs text-gray-400">
                                {{ $gradeEntry->assessmentSchedule->assessmentType->name }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-lg font-medium text-gray-900">{{ number_format($gradeEntry->score, 2) }}</div>
                            <div class="text-xs text-gray-500">dari {{ $gradeEntry->assessmentSchedule->max_score }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $gradeEntry->submittedBy->name }}</div>
                            <div class="text-sm text-gray-500">{{ $gradeEntry->submittedBy->email }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $gradeEntry->submitted_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($gradeEntry->gradeApproval)
                                @switch($gradeEntry->gradeApproval->status)
                                    @case('pending')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Menunggu
                                        </span>
                                        @break
                                    @case('approved')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Disetujui
                                        </span>
                                        @break
                                    @case('rejected')
                                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            Ditolak
                                        </span>
                                        @break
                                @endswitch
                            @else
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                    Pending
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            @if($gradeEntry->gradeApproval && $gradeEntry->gradeApproval->status === 'pending')
                            <div class="flex items-center space-x-2">
                                <button onclick="approveGrade({{ $gradeEntry->id }})" class="text-green-600 hover:text-green-900">
                                    Approve
                                </button>
                                <button onclick="showRejectModal({{ $gradeEntry->id }})" class="text-red-600 hover:text-red-900">
                                    Reject
                                </button>
                                <a href="#" class="text-blue-600 hover:text-blue-900">
                                    Detail
                                </a>
                            </div>
                            @elseif($gradeEntry->gradeApproval && $gradeEntry->gradeApproval->status === 'approved')
                            <span class="text-green-600">✓ Disetujui</span>
                            @elseif($gradeEntry->gradeApproval && $gradeEntry->gradeApproval->status === 'rejected')
                            <span class="text-red-600">✗ Ditolak</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">
                            <div class="py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">Tidak ada nilai yang menunggu approval</h3>
                                <p class="mt-1 text-sm text-gray-500">Semua nilai telah direview.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bulk Actions -->
    @if(isset($gradeEntries) && $gradeEntries->count() > 0)
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 p-4">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Menampilkan {{ $gradeEntries->count() }} nilai menunggu approval
            </div>
            <div class="flex items-center space-x-2">
                <button type="button" onclick="approveAll()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                    Approve Semua
                </button>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Alasan Penolakan</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">Masukkan alasan penolakan nilai ini:</p>
                <textarea id="rejectReason" rows="3" class="mt-2 w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Alasan penolakan..."></textarea>
            </div>
            <div class="items-center px-4 py-3">
                <button id="cancelReject" class="px-4 py-2 bg-white border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 mr-2">
                    Batal
                </button>
                <button id="confirmReject" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                    Tolak
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentGradeId = null;

function approveGrade(gradeId) {
    if (confirm('Approve nilai ini?')) {
        fetch(`/assessment/entries/${gradeId}/approve`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({})
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal approve: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }
}

function showRejectModal(gradeId) {
    currentGradeId = gradeId;
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectReason').value = '';
    document.getElementById('rejectReason').focus();
}

function hideRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    currentGradeId = null;
}

function confirmReject() {
    const reason = document.getElementById('rejectReason').value.trim();
    
    if (!reason) {
        alert('Alasan penolakan wajib diisi');
        return;
    }
    
    fetch(`/assessment/entries/${currentGradeId}/reject`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            notes: reason
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Gagal reject: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan');
    });
}

function approveAll() {
    if (confirm('Approve semua nilai yang menunggu?')) {
        // Implement bulk approve
        const gradeIds = @json($gradeEntries->pluck('id'));
        
        fetch('/assessment/bulk-approve', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                grade_ids: gradeIds
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal approve: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan');
        });
    }
}

// Modal event listeners
document.getElementById('cancelReject').addEventListener('click', hideRejectModal);
document.getElementById('confirmReject').addEventListener('click', confirmReject);

// Close modal when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        hideRejectModal();
    }
});
</script>
@endsection
