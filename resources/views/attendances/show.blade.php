@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detail Absensi Siswa</h2>
@endsection

@section('content')
<div class="space-y-6">
    <!-- Detail Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Detail Kehadiran</h3>
                    <p class="mt-1 text-sm text-gray-500">Informasi lengkap data absensi siswa</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('attendances.edit', $attendance) }}" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Edit
                    </a>
                    <a href="{{ route('attendances.index') }}" class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="px-6 py-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Student Information -->
                <div class="space-y-4">
                    <h4 class="text-base font-medium text-gray-900">Informasi Siswa</h4>
                    
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="w-24 text-sm font-medium text-gray-500">NISN:</div>
                            <div class="flex-1 text-sm text-gray-900">{{ $attendance->student->nisn }}</div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-24 text-sm font-medium text-gray-500">Nama:</div>
                            <div class="flex-1 text-sm text-gray-900 font-medium">{{ $attendance->student->name }}</div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-24 text-sm font-medium text-gray-500">Kelas:</div>
                            <div class="flex-1">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                    {{ $attendance->student->class }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Attendance Information -->
                <div class="space-y-4">
                    <h4 class="text-base font-medium text-gray-900">Informasi Kehadiran</h4>
                    
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="w-24 text-sm font-medium text-gray-500">Tanggal:</div>
                            <div class="flex-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse($attendance->date)->format('d F Y') }}</div>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="w-24 text-sm font-medium text-gray-500">Status:</div>
                            <div class="flex-1">
                                @switch($attendance->status)
                                    @case('hadir')
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">Hadir</span>
                                        @break
                                    @case('sakit')
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">Sakit</span>
                                        @break
                                    @case('izin')
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-blue-100 text-blue-800">Izin</span>
                                        @break
                                    @case('alpha')
                                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">Alpha</span>
                                        @break
                                @endswitch
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="w-24 text-sm font-medium text-gray-500 pt-1">Catatan:</div>
                            <div class="flex-1 text-sm text-gray-900">
                                {{ $attendance->notes ?? '<span class="text-gray-400">Tidak ada catatan</span>' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-gray-500">
                    <div>
                        <span class="font-medium">Dibuat:</span>
                        {{ $attendance->created_at->format('d/m/Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">Diperbarui:</span>
                        {{ $attendance->updated_at->format('d/m/Y H:i') }}
                    </div>
                    <div>
                        <span class="font-medium">ID:</span>
                        #{{ $attendance->id }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
