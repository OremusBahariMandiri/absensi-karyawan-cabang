@extends('layouts.app')

@section('title', 'Pekerjaan Harian')

@section('content')
    @if (session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="data-toolbar">
        <div>
            <h6 class="mb-1 fw-bold" style="color: var(--brand-900);">Laporan Pekerjaan Harian</h6>
            <p class="text-muted small mb-0">Catat pekerjaan yang Anda lakukan pada setiap sesi absensi.</p>
        </div>
        @if ($absensiHariIni && $absensiHariIni->sudahCheckin())
            <a href="{{ route('pekerjaan-harian.create') }}" class="btn-add">
                <i class="bi bi-plus-lg"></i> Tambah Laporan
            </a>
        @else
            <span class="chip" style="background: var(--brand-200); color: var(--brand-900);">
                <i class="bi bi-info-circle"></i> Check-in absensi dahulu untuk membuat laporan
            </span>
        @endif
    </div>

    <div class="table-modern-wrap">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Judul Pekerjaan</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($laporan as $item)
                        <tr>
                            <td class="cell-title">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="cell-main">
                                    <div class="cell-avatar"><i class="bi bi-journal-text"></i></div>
                                    <div class="cell-title">{{ $item->judul_pekerjaan }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="cell-subtitle" style="max-width: 420px; white-space: normal;">
                                    {{ \Illuminate\Support\Str::limit($item->deskripsi_pekerjaan, 140) }}
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('pekerjaan-harian.edit', $item) }}" class="btn-icon-action edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('pekerjaan-harian.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus laporan pekerjaan ini?');">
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
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-journal-text"></i></div>
                                    <h6>Belum ada laporan pekerjaan</h6>
                                    <p>Laporan akan muncul di sini setelah Anda menambahkannya.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($laporan->hasPages())
            <div class="table-footer">
                <span class="result-info">Menampilkan {{ $laporan->firstItem() }}-{{ $laporan->lastItem() }} dari {{ $laporan->total() }} data</span>
                {{ $laporan->links() }}
            </div>
        @endif
    </div>
@endsection
