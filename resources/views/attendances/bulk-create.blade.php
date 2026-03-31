@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Input Absensi Per Kelas</h2>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Input Absensi Per Kelas</h3>
                    <p class="mt-1 text-sm text-gray-500">Rekam kehadiran siswa per kelas untuk tanggal {{ \Carbon\Carbon::parse($date)->format('d F Y') }}</p>
                </div>
                <a href="{{ route('attendances.index') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('attendances.store') }}" id="bulkAttendanceForm">
            @csrf
            <!-- Date and Class Selection -->
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Absensi</label>
                        <input type="date" name="date" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" value="{{ $date }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Kelas</label>
                        <select name="class" id="classSelect" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $class)
                                <option value="{{ $class }}">{{ $class }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Students Table -->
            <div class="overflow-hidden">
                <div id="emptyState" class="px-6 py-12 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2v-2a2 2 0 01-2-2h14a2 2 0 012 2 0z"></path>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500">Silakan pilih kelas untuk menampilkan daftar siswa</p>
                </div>

                <div id="studentsContainer" class="hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-12">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NISN</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Siswa</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Catatan</th>
                                </tr>
                            </thead>
                            <tbody id="studentsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Students will be loaded here -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('attendances.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6v12h12"></path>
                        </svg>
                        Batal
                    </a>
                    <button type="button" onclick="setAllStatus('hadir')" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Semua Hadir
                    </button>
                    <button type="button" onclick="clearAllStatus()" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset
                    </button>
                    <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m8 4v1m0 0l4-4m4 4v1m0 0h-4a1 1 0 00-1-1h-4a1 1 0 00-1-1v3M4 7h16"></path>
                        </svg>
                        Simpan Absensi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('classSelect').addEventListener('change', function() {
    const classValue = this.value;
    const studentsContainer = document.getElementById('studentsContainer');
    const emptyState = document.getElementById('emptyState');
    const studentsTableBody = document.getElementById('studentsTableBody');
    
    if (classValue) {
        // Show loading state
        studentsContainer.classList.remove('hidden');
        emptyState.classList.add('hidden');
        studentsTableBody.innerHTML = '<tr><td colspan="4" class="px-6 py-8 text-center"><div class="inline-flex items-center"><svg class="animate-spin h-5 w-5 mr-3" viewBox="0 0 24 24"><path fill="none" class="text-gray-400" d="M4 4v4a2 2 0 00-2-2h12a2 2 0 012 2v-2a2 2 0 00-2-2h-2v-2a2 2 0 00-2-2z"></path></svg><span class="text-gray-600">Memuat data siswa...</span></div></td></tr>';
        
        // Fetch students for selected class
        fetch(`/attendances/students/${classValue}`)
            .then(response => response.json())
            .then(students => {
                let html = '';
                students.forEach((student, index) => {
                    html += `
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${index + 1}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${student.nisn}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${student.name}</td>
                            <td>
                                <input type="hidden" name="attendances[${index}][student_id]" value="${student.id}">
                                <select name="attendances[${index}][status]" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
                                    <option value="">Pilih Status</option>
                                    <option value="hadir">Hadir</option>
                                    <option value="sakit">Sakit</option>
                                    <option value="izin">Izin</option>
                                    <option value="alpha">Alpha</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" name="attendances[${index}][notes]" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Catatan (opsional)">
                            </td>
                        </tr>
                    `;
                });
                
                studentsTableBody.innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                studentsTableBody.innerHTML = '<tr><td colspan="4" class="px-6 py-8 text-center text-red-600">Gagal memuat data siswa</td></tr>';
            });
    } else {
        // Hide students table, show empty state
        studentsContainer.classList.add('hidden');
        emptyState.classList.remove('hidden');
        studentsTableBody.innerHTML = '';
    }
});

function setAllStatus(status) {
    const selects = document.querySelectorAll('select[name^="attendances"][name$="[status]"]');
    selects.forEach(select => {
        select.value = status;
    });
}

function clearAllStatus() {
    const selects = document.querySelectorAll('select[name^="attendances"][name$="[status]"]');
    const textInputs = document.querySelectorAll('input[name^="attendances"][name$="[notes]"]');
    
    selects.forEach(select => {
        select.value = '';
    });
    
    textInputs.forEach(input => {
        input.value = '';
    });
}
</script>
@endsection
