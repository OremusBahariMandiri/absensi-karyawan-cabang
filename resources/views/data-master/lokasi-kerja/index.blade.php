@extends('layouts.app')

@section('title', 'Master Lokasi Kerja')

@section('content')
    <div class="data-toolbar">
        <form method="GET" class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama lokasi...">
        </form>
        <a href="{{ route('data-master.lokasi-kerja.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Lokasi Kerja
        </a>
    </div>

    <div class="table-modern-wrap">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Lokasi Kerja</th>
                        <th>Perusahaan</th>
                        <th>Alamat</th>
                        <th>Radius Absensi</th>
                        <th>Zona Waktu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($lokasiKerja as $lokasi)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <div class="cell-avatar"><i class="bi bi-geo-alt"></i></div>
                                    <div class="cell-title">{{ $lokasi->nama_lokasi }}</div>
                                </div>
                            </td>
                            <td>{{ $lokasi->perusahaan->nama_perusahaan ?? '-' }}</td>
                            <td>{{ $lokasi->alamat ?? '-' }}</td>
                            <td><span class="chip"><i class="bi bi-reception-4"></i> {{ $lokasi->radius_meter }} meter</span></td>
                            <td><span class="chip"><i class="bi bi-clock-history"></i> {{ $lokasi->labelZonaWaktu() }}</span></td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('data-master.lokasi-kerja.edit', $lokasi) }}" class="btn-icon-action edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('data-master.lokasi-kerja.destroy', $lokasi) }}" method="POST" onsubmit="return confirm('Hapus lokasi kerja ini?');">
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
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-geo-alt"></i></div>
                                    <h6>Belum ada data lokasi kerja</h6>
                                    <p>Klik "Tambah Lokasi Kerja" untuk menambahkan data pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($lokasiKerja->hasPages())
            <div class="table-footer">
                <span class="result-info">Menampilkan {{ $lokasiKerja->firstItem() }}-{{ $lokasiKerja->lastItem() }} dari {{ $lokasiKerja->total() }} data</span>
                {{ $lokasiKerja->links() }}
            </div>
        @endif
    </div>
@endsection
