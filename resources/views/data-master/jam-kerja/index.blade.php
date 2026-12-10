@extends('layouts.app')

@section('title', 'Master Jam Kerja')

@section('content')
    <div class="data-toolbar">
        <form method="GET" class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama jam kerja...">
        </form>
        <a href="{{ route('data-master.jam-kerja.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Jam Kerja
        </a>
    </div>

    <div class="table-modern-wrap">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Nama Jam Kerja</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Pulang</th>
                        <th>Durasi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jamKerja as $jam)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <div class="cell-avatar"><i class="bi bi-clock"></i></div>
                                    <div class="cell-title">{{ $jam->nama_jam_kerja }}</div>
                                </div>
                            </td>
                            <td><span class="chip"><i class="bi bi-box-arrow-in-right"></i> {{ $jam->waktu_mulai }}</span></td>
                            <td><span class="chip"><i class="bi bi-box-arrow-right"></i> {{ $jam->waktu_pulang }}</span></td>
                            <td>{{ $jam->waktu_mulai->diff($jam->waktu_pulang)->format('%H jam %I menit') }}</td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('data-master.jam-kerja.edit', $jam) }}" class="btn-icon-action edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('data-master.jam-kerja.destroy', $jam) }}" method="POST" onsubmit="return confirm('Hapus jam kerja ini?');">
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
                                    <div class="empty-icon"><i class="bi bi-clock"></i></div>
                                    <h6>Belum ada data jam kerja</h6>
                                    <p>Klik "Tambah Jam Kerja" untuk menambahkan data pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jamKerja->hasPages())
            <div class="table-footer">
                <span class="result-info">Menampilkan {{ $jamKerja->firstItem() }}-{{ $jamKerja->lastItem() }} dari {{ $jamKerja->total() }} data</span>
                {{ $jamKerja->links() }}
            </div>
        @endif
    </div>
@endsection
