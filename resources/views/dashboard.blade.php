@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="hero-banner mb-4">
        <div class="hero-eyebrow">Dashboard</div>
        <h3 class="fw-bold mb-1">Halo, {{ auth()->user()->nama_karyawan }} 👋</h3>
        <p class="mb-0" style="max-width: 520px; opacity: .95;">
            Selamat datang kembali. Kelola data pengguna, role, cabang, dan perusahaan Anda dari satu tempat.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-tile">
                <div class="icon-box icon-amber"><i class="bi bi-person-circle"></i></div>
                <div>
                    <div class="text-muted small">NRK Anda</div>
                    <div class="fw-bold fs-5">{{ auth()->user()->nrk }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-tile">
                <div class="icon-box icon-teal"><i class="bi bi-shield-check"></i></div>
                <div>
                    <div class="text-muted small">Role</div>
                    <div class="fw-bold fs-5">{{ auth()->user()->role->name ?? '-' }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-tile">
                <div class="icon-box icon-coral"><i class="bi bi-geo-alt"></i></div>
                <div>
                    <div class="text-muted small">Lokasi Kerja</div>
                    <div class="fw-bold fs-5">{{ auth()->user()->lokasiKerja->nama_lokasi ?? '-' }}</div>
                    <div class="cell-subtitle">{{ auth()->user()->perusahaan->nama_perusahaan ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-6">
            <div class="page-card h-100">
                <div class="page-card-header">
                    <h6><i class="bi bi-people me-2" style="color: var(--accent-teal);"></i>User Management</h6>
                </div>
                <div class="p-4">
                    <p class="text-muted mb-3">Kelola Master Pengguna, Master Role, dan Master Permission untuk mengatur hak akses.</p>
                    <a href="{{ route('user-management.users.index') }}" class="btn btn-pill btn-outline-secondary btn-sm">Buka Menu <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="page-card h-100">
                <div class="page-card-header">
                    <h6><i class="bi bi-building me-2" style="color: var(--accent-amber);"></i>Data Master</h6>
                </div>
                <div class="p-4">
                    <p class="text-muted mb-3">Kelola Master Perusahaan dan Master Lokasi Kerja beserta radius absensinya.</p>
                    <a href="{{ route('data-master.perusahaans.index') }}" class="btn btn-pill btn-outline-secondary btn-sm">Buka Menu <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
@endsection
