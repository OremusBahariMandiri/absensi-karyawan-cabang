@extends('layouts.app')

@section('title', 'Master Karyawan')

@section('content')
    <div class="data-toolbar">
        <form method="GET" class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau NRK...">
        </form>
    </div>

    <div class="alert alert-light border d-flex align-items-start gap-2 mb-3" style="background: var(--brand-100); border-color: var(--brand-200) !important;">
        <i class="bi bi-info-circle mt-1" style="color: var(--brand-700);"></i>
        <div class="small text-muted">
            Daftar ini otomatis diambil dari Master Pengguna dengan role <strong>Karyawan</strong> dan status <strong>Aktif</strong>.
            Penambahan atau penghapusan data harus dilakukan melalui menu <strong>User Management</strong>.
            Di sini Anda hanya bisa mengatur lokasi kerja, jam kerja, dan status lokasi fleksibel.
        </div>
    </div>

    <div class="table-modern-wrap">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Perusahaan</th>
                        <th>Lokasi Kerja</th>
                        <th>Jam Kerja</th>
                        <th>Fleksibel</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($karyawan as $item)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <div class="cell-avatar">{{ strtoupper(substr($item->nama_karyawan, 0, 1)) }}</div>
                                    <div>
                                        <div class="cell-title">{{ $item->nama_karyawan }}</div>
                                        <div class="cell-subtitle">NRK {{ $item->nrk }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $item->perusahaan->nama_perusahaan ?? '-' }}</td>
                            <td>{{ $item->lokasiKerja->nama_lokasi ?? '-' }}</td>
                            <td>{{ $item->jamKerja->nama_jam_kerja ?? '-' }}</td>
                            <td>
                                @if ($item->lokasi_kerja_fleksibel)
                                    <span class="badge-status is-aktif">Ya</span>
                                @else
                                    <span class="badge-status is-nonaktif">Tidak</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('master-karyawan.edit', $item) }}" class="btn-icon-action edit" title="Atur Lokasi &amp; Jam Kerja">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-person-workspace"></i></div>
                                    <h6>Belum ada data karyawan</h6>
                                    <p>Pastikan ada pengguna dengan role "Karyawan" dan status aktif di User Management.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($karyawan->hasPages())
            <div class="table-footer">
                <span class="result-info">Menampilkan {{ $karyawan->firstItem() }}-{{ $karyawan->lastItem() }} dari {{ $karyawan->total() }} data</span>
                {{ $karyawan->links() }}
            </div>
        @endif
    </div>
@endsection
