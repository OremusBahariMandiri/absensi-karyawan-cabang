@extends('layouts.app')

@section('title', 'Master Perusahaan')

@section('content')
    <div class="data-toolbar">
        <form method="GET" class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama perusahaan...">
        </form>
        <a href="{{ route('data-master.perusahaans.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Perusahaan
        </a>
    </div>

    <div class="table-modern-wrap">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Perusahaan</th>
                        <th>Keterangan</th>
                        <th>Lokasi Kerja</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($perusahaans as $perusahaan)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <div class="cell-avatar"><i class="bi bi-building"></i></div>
                                    <div>
                                        <div class="cell-title">{{ $perusahaan->nama_perusahaan }}</div>
                                        <div class="cell-subtitle">{{ $perusahaan->singkatan ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $perusahaan->keterangan ?? '-' }}</td>
                            <td><span class="chip"><i class="bi bi-geo-alt"></i> {{ $perusahaan->lokasi_kerja_count }}</span></td>
                            <td>
                                @if ($perusahaan->status === 'aktif')
                                    <span class="badge-status is-aktif">Aktif</span>
                                @else
                                    <span class="badge-status is-nonaktif">Tidak Aktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('data-master.perusahaans.edit', $perusahaan) }}" class="btn-icon-action edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('data-master.perusahaans.destroy', $perusahaan) }}" method="POST" onsubmit="return confirm('Hapus perusahaan ini?');">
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
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-building"></i></div>
                                    <h6>Belum ada data perusahaan</h6>
                                    <p>Klik "Tambah Perusahaan" untuk menambahkan data pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($perusahaans->hasPages())
            <div class="table-footer">
                <span class="result-info">Menampilkan {{ $perusahaans->firstItem() }}-{{ $perusahaans->lastItem() }} dari {{ $perusahaans->total() }} data</span>
                {{ $perusahaans->links() }}
            </div>
        @endif
    </div>
@endsection
