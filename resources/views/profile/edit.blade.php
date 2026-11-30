@extends('layouts.app')

@section('title', 'Pengaturan Profil - SIPANEN')

@section('content')
@php
    $roleDisplay = 'GUEST';
    if (method_exists($user, 'getRoleNames') && $user->getRoleNames()->isNotEmpty()) {
        $roleDisplay = strtoupper($user->getRoleNames()->first());
    } elseif (!empty($user->role)) {
        $roleDisplay = strtoupper($user->role);
    }

    $wilayahDisplay = $user->provinsi->nama_provinsi
        ?? $user->nama_provinsi
        ?? 'Nasional (Pusat)';
@endphp

<div class="container-fluid px-1 px-md-2" style="max-width: 960px;">
    <!-- Header Halaman -->
    <div class="mb-3">
        <h4 class="fw-bold mb-1">Pengaturan Profil</h4>
        <p class="text-muted small mb-0">Perbarui informasi akun, informasi wilayah, dan kata sandi Anda</p>
    </div>

    <!-- Kotak Info Wilayah & Role -->
    <div class="rounded-3 p-3 mb-4 profile-info-banner" style="background-color: #f1f5f9; border: 1px solid #cbd5e1;">
        <div class="row g-3">
            <div class="col-12 col-sm-5">
                <div class="text-muted small mb-1">Wilayah Terdaftar:</div>
                <div class="fw-bold" style="color: #0c4d31;">{{ $wilayahDisplay }}</div>
            </div>
            <div class="col-12 col-sm-7">
                <div class="text-muted small mb-1">Hak Akses / Role:</div>
                <div class="fw-bold" style="color: #0c4d31;">{{ $roleDisplay }}</div>
            </div>
        </div>
    </div>

    <!-- Card 1: Informasi Pribadi -->
    <div class="card rounded-4 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Informasi Pribadi</h6>

            @if(session('success_profile'))
                <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success_profile') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                    <input type="text"
                           id="name"
                           name="name"
                           class="form-control rounded-3 @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                    <input type="email"
                           id="email"
                           name="email"
                           class="form-control rounded-3 @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success fw-semibold px-4 rounded-3" style="background-color: #106742; border-color: #106742;">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <!-- Card 2: Ubah Kata Sandi -->
    <div class="card rounded-4 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3">Ubah Kata Sandi</h6>

            @if(session('success_password'))
                <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success_password') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label small fw-semibold">Kata Sandi Saat Ini</label>
                    <input type="password"
                           id="current_password"
                           name="current_password"
                           class="form-control rounded-3 @error('current_password') is-invalid @enderror"
                           required>
                    @error('current_password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label small fw-semibold">Kata Sandi Baru</label>
                    <input type="password"
                           id="password"
                           name="password"
                           class="form-control rounded-3 @error('password') is-invalid @enderror"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           class="form-control rounded-3"
                           required>
                </div>

                <button type="submit" class="btn btn-success fw-semibold px-4 rounded-3" style="background-color: #106742; border-color: #106742;">
                    Perbarui Kata Sandi
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    html[data-bs-theme="dark"] .profile-info-banner {
        background-color: #1c2840 !important;
        border-color: #2f3f5e !important;
    }
    html[data-bs-theme="dark"] .profile-info-banner .fw-bold {
        color: #34d399 !important;
    }
</style>
@endsection