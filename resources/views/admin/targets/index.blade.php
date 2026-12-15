@extends('layouts.app')

@section('title', 'Target Produksi & Stok Benih - SIPANEN')

@section('content')
<div class="container-fluid px-0">
    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #106742;">Target Produksi & Stok Benih</h3>
            <p class="text-muted mb-0 small">Penetapan target tahunan produksi panen dan ketersediaan benih FS/SS per provinsi.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <form method="GET" action="{{ route('targets.index') }}" class="d-flex gap-2">
                <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
                    @for($y = date('Y') - 1; $y <= date('Y') + 2; $y++)
                        <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                    @endfor
                </select>
            </form>
            <button type="button" class="btn text-white fw-semibold px-3" style="background-color: #106742;" data-bs-toggle="modal" data-bs-target="#modalTambahTarget">
                <i class="bi bi-plus-lg me-1"></i> Tetapkan Target
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Tabel Data Target -->
    <div class="card rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="border-bottom">
                            <th class="ps-4 py-3">Provinsi</th>
                            <th class="py-3">Varietas Benih</th>
                            <th class="py-3">Komoditas</th>
                            <th class="py-3 text-center">Kelas</th>
                            <th class="py-3 text-end">Target Panen (Ton)</th>
                            <th class="py-3 text-end">Target Stok (Ton)</th>
                            <th class="pe-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($targets as $item)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $item->provinsi->nama_provinsi ?? '-' }}</td>
                                <td>{{ $item->benih->nama_benih ?? '-' }} ({{ $item->benih->varietas ?? '-' }})</td>
                                <td>
                                    <span class="badge {{ strtoupper($item->benih->komoditas ?? '') === 'PADI' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                        {{ strtoupper($item->benih->komoditas ?? '-') }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $item->kelas_benih }}</span>
                                </td>
                                <td class="text-end fw-semibold">{{ number_format($item->target_produksi, 2) }} Ton</td>
                                <td class="text-end fw-bold text-success">{{ number_format($item->target_stok, 2) }} Ton</td>
                                <td class="pe-4 text-center">
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#modalEditTarget{{ $item->id }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('targets.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus target ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit Target -->
                            <div class="modal fade" id="modalEditTarget{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0">
                                        <div class="modal-header text-white rounded-top-4" style="background-color: #106742;">
                                            <h5 class="modal-title fw-bold">Edit Target — {{ $item->provinsi->nama_provinsi ?? '' }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('targets.update', $item->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label fw-semibold">Target Produksi Panen (Ton)</label>
                                                    <input type="number" step="0.01" min="0" name="target_produksi" class="form-control" value="{{ $item->target_produksi }}" required>
                                                </div>
                                                <div class="mb-0">
                                                    <label class="form-label fw-semibold">Target Stok Benih {{ $item->kelas_benih }} (Ton)</label>
                                                    <input type="number" step="0.01" min="0" name="target_stok" class="form-control" value="{{ $item->target_stok }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-0 px-4 pb-4">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn text-white fw-semibold" style="background-color: #106742;">Simpan Perubahan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada target produksi & stok untuk tahun {{ $tahun }}.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Target -->
<div class="modal fade" id="modalTambahTarget" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header text-white rounded-top-4" style="background-color: #106742;">
                <h5 class="modal-title fw-bold">Tetapkan Target Produksi & Stok</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('targets.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Provinsi Wilayah</label>
                            <select name="provinsi_id" class="form-select" required>
                                <option value="">-- Pilih Provinsi --</option>
                                @foreach($provinsis as $prov)
                                    <option value="{{ $prov->id }}">{{ $prov->nama_provinsi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Tahun</label>
                            <input type="number" name="tahun" class="form-control" value="{{ $tahun }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Varietas Benih</label>
                            <select name="benih_id" class="form-select" required>
                                <option value="">-- Pilih Varietas --</option>
                                @foreach($benihs as $b)
                                    <option value="{{ $b->id }}">{{ $b->nama_benih }} ({{ strtoupper($b->komoditas) }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Kelas Benih</label>
                            <select name="kelas_benih" class="form-select" required>
                                <option value="FS">FS</option>
                                <option value="SS">SS</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Target Panen (Ton)</label>
                            <input type="number" step="0.01" min="0" name="target_produksi" class="form-control" placeholder="Contoh: 50.00" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Target Stok Benih (Ton)</label>
                            <input type="number" step="0.01" min="0" name="target_stok" class="form-control" placeholder="Contoh: 15.00" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn text-white fw-semibold" style="background-color: #106742;">Simpan Target</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection