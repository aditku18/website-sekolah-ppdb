@extends('layouts.app')

@section('header')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Absensi Siswa</h2>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>
                            Laporan Absensi Siswa
                        </h4>
                        <a href="{{ route('attendances.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="{{ $startDate }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="end_date" class="form-control" value="{{ $endDate }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Kelas</label>
                            <select name="class" class="form-select">
                                <option value="">Semua Kelas</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class }}" {{ request('class') == $class ? 'selected' : '' }}>{{ $class }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Tampilkan Laporan
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Statistics -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <h6 class="alert-heading">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Periode Laporan
                                </h6>
                                <p class="mb-0">
                                    {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s.d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}
                                    @if(request('class'))
                                        - Kelas {{ request('class') }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Report Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th rowspan="2">#</th>
                                    <th rowspan="2">NIS</th>
                                    <th rowspan="2">Nama Siswa</th>
                                    <th rowspan="2">Kelas</th>
                                    <th colspan="4" class="text-center">Rekap Kehadiran</th>
                                    <th rowspan="2" class="text-center">Total Hari</th>
                                    <th rowspan="2" class="text-center">% Kehadiran</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Hadir</th>
                                    <th class="text-center">Sakit</th>
                                    <th class="text-center">Izin</th>
                                    <th class="text-center">Alpha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $index => $student)
                                    <?php
                                    $hadir = $student->attendances->where('status', 'hadir')->count();
                                    $sakit = $student->attendances->where('status', 'sakit')->count();
                                    $izin = $student->attendances->where('status', 'izin')->count();
                                    $alpha = $student->attendances->where('status', 'alpha')->count();
                                    $total = $student->attendances->count();
                                    $persentase = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;
                                    ?>
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $student->nisn }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td>{{ $student->class }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-success">{{ $hadir }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-warning">{{ $sakit }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $izin }}</span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-danger">{{ $alpha }}</span>
                                        </td>
                                        <td class="text-center fw-bold">{{ $total }}</td>
                                        <td class="text-center">
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" role="progressbar" 
                                                     style="width: {{ $persentase }}%"
                                                     aria-valuenow="{{ $persentase }}" 
                                                     aria-valuemin="0" aria-valuemax="100">
                                                    {{ $persentase }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Tidak ada data absensi pada periode yang dipilih</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($students->count() > 0)
                                <tfoot class="table-secondary">
                                    <?php
                                    $totalHadir = $students->sum(function($student) {
                                        return $student->attendances->where('status', 'hadir')->count();
                                    });
                                    $totalSakit = $students->sum(function($student) {
                                        return $student->attendances->where('status', 'sakit')->count();
                                    });
                                    $totalIzin = $students->sum(function($student) {
                                        return $student->attendances->where('status', 'izin')->count();
                                    });
                                    $totalAlpha = $students->sum(function($student) {
                                        return $student->attendances->where('status', 'alpha')->count();
                                    });
                                    $grandTotal = $totalHadir + $totalSakit + $totalIzin + $totalAlpha;
                                    ?>
                                    <tr class="fw-bold">
                                        <td colspan="4" class="text-end">TOTAL:</td>
                                        <td class="text-center">{{ $totalHadir }}</td>
                                        <td class="text-center">{{ $totalSakit }}</td>
                                        <td class="text-center">{{ $totalIzin }}</td>
                                        <td class="text-center">{{ $totalAlpha }}</td>
                                        <td class="text-center">{{ $grandTotal }}</td>
                                        <td class="text-center">
                                            {{ $grandTotal > 0 ? round(($totalHadir / $grandTotal) * 100, 2) : 0 }}%
                                        </td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                    <!-- Export Options -->
                    @if($students->count() > 0)
                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <div class="text-muted">
                                        <i class="fas fa-print me-1"></i>
                                        Gunakan Ctrl+P untuk mencetak laporan ini
                                    </div>
                                    <div>
                                        <button onclick="window.print()" class="btn btn-outline-primary">
                                            <i class="fas fa-print me-1"></i> Cetak
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
    
    .card {
        box-shadow: none !important;
        border: 1px solid #dee2e6 !important;
    }
    
    .btn, .form-control, .form-select {
        display: none !important;
    }
    
    .table {
        font-size: 12px;
    }
    
    .progress {
        background: #e9ecef !important;
    }
}
</style>
@endsection
