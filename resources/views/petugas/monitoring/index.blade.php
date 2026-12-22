@extends('layouts.app')

@section('title', 'Target & Peringatan Stok - SIPANEN')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #106742;">Target & Peringatan Stok Wilayah</h3>
            <p class="text-muted mb-0 small">
                Pantau target resmi dari Pusat dan segera tindak lanjuti gudang dengan stok kosong atau menipis.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('petugas.monitoring.index') }}" class="d-flex gap-2">
                <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($y = date('Y') - 1; $y <= date('Y') + 2; $y++)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                    @endfor
                </select>
            </form>
            <a href="{{ route('stok.index') }}" class="btn text-white fw-semibold px-3" style="background-color: #106742;">
                <i class="bi bi-box-arrow-in-down me-1"></i> Kelola Stok Benih
            </a>
        </div>
    </div>

    <!-- Bagian 1: Peringatan Stok Kritis (Kosong / Menipis <= 1 Ton) -->
    <div class="card rounded-4 mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0 text-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>Peringatan Stok Benih Kritis (≤ 1 Ton)
            </h6>
            <span class="badge bg-danger rounded-pill">{{ $stokKritis->count() }} Item</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="border-bottom">
                            <th class="ps-4 py-3">Kabupaten / Gudang</th>
                            <th class="py-3">Varietas Benih</th>
                            <th class="py-3 text-center">Kelas</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-end">Stok Tersedia</th>
                            <th class="pe-4 py-3 text-center">Aksi Cepat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stokKritis as $item)
                            <tr>
                                <td class="ps-4 fw-semibold">
                                    {{ $item->wilayah->nama_kabupaten ?? '-' }}
                                    <small class="d-block text-muted fw-normal">{{ $item->wilayah->nama_gudang ?? '-' }}</small>
                                </td>
                                <td>{{ $item->benih->nama_benih ?? '-' }}</td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $item->kelas_benih ?? '-' }}</span>
                                </td>
                                <td class="text-center">
                                    @if(($item->jumlah_stok_kg ?? 0) <= 0)
                                        <span class="badge bg-danger">KOSONG</span>
                                    @else
                                        <span class="badge bg-warning text-dark">MENIPIS</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold">{{ number_format($item->jumlah_stok_kg ?? 0, 2) }} Ton</td>
                                <td class="pe-4 text-center">
                                    <a href="{{ route('stok.index') }}" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Stok
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-check-circle-fill text-success me-1"></i> Aman! Tidak ada stok benih yang kosong atau menipis di wilayah Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Bagian 2: Daftar Target Produksi & Stok dari Admin Pusat -->
    <div class="card rounded-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0" style="color: #106742;">
                <i class="bi bi-bullseye me-2"></i>Target Wilayah Tahun {{ $tahun }} (Dari Admin Pusat)
            </h6>
            <span class="badge bg-success rounded-pill">{{ $targets->count() }} Target</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="border-bottom">
                            <th class="ps-4 py-3">Varietas Benih</th>
                            <th class="py-3">Komoditas</th>
                            <th class="py-3 text-center">Kelas</th>
                            <th class="py-3 text-end">Target Panen (Ton)</th>
                            <th class="pe-4 py-3 text-end">Target Stok Benih (Ton)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($targets as $t)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $t->benih->nama_benih ?? '-' }} ({{ $t->benih->varietas ?? '-' }})</td>
                                <td>
                                    <span class="badge {{ strtoupper($t->benih->komoditas ?? '') === 'PADI' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                        {{ strtoupper($t->benih->komoditas ?? '-') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $t->kelas_benih }}</span>
                                </td>
                                <td class="text-end fw-semibold">{{ number_format($t->target_produksi, 2) }} Ton</td>
                                <td class="pe-4 text-end fw-bold text-success">{{ number_format($t->target_stok, 2) }} Ton</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    Belum ada target yang ditetapkan Admin Pusat untuk provinsi Anda pada tahun {{ $tahun }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection