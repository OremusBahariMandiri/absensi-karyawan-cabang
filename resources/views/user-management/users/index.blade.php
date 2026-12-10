@extends('layouts.app')

@section('title', 'Master Pengguna')

@section('content')
    <div class="data-toolbar">
        <form method="GET" class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama, NRK, atau email...">
        </form>
        <a href="{{ route('user-management.users.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Pengguna
        </a>
    </div>

    <div class="table-modern-wrap">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Pengguna</th>
                        <th>NRK</th>
                        <th>Departemen / Jabatan</th>
                        <th>Perusahaan / Lokasi Kerja</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <div class="cell-avatar">{{ strtoupper(substr($user->nama_karyawan, 0, 1)) }}</div>
                                    <div>
                                        <div class="cell-title">{{ $user->nama_karyawan }}</div>
                                        <div class="cell-subtitle">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->nrk }}</td>
                            <td>
                                <div>{{ $user->departemen ?? '-' }}</div>
                                <div class="cell-subtitle">{{ $user->jabatan ?? '-' }}</div>
                            </td>
                            <td>
                                <div>{{ $user->perusahaan->nama_perusahaan ?? '-' }}</div>
                                <div class="cell-subtitle">{{ $user->lokasiKerja->nama_lokasi ?? '-' }}</div>
                            </td>
                            <td>
                                @if ($user->role)
                                    <span class="chip"><i class="bi bi-shield-check"></i> {{ $user->role->name }}</span>
                                @else
                                    <span class="cell-subtitle">Tanpa role</span>
                                @endif
                            </td>
                            <td>
                                @if ($user->status === 'aktif')
                                    <span class="badge-status is-aktif">Aktif</span>
                                @else
                                    <span class="badge-status is-nonaktif">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('user-management.users.edit', $user) }}" class="btn-icon-action edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('user-management.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon-action delete" title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-person-x"></i></div>
                                    <h6>Belum ada data pengguna</h6>
                                    <p>Klik "Tambah Pengguna" untuk menambahkan data pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="table-footer">
                <span class="result-info">Menampilkan {{ $users->firstItem() }}-{{ $users->lastItem() }} dari {{ $users->total() }} data</span>
                {{ $users->links() }}
            </div>
        @endif
    </div>
@endsection
