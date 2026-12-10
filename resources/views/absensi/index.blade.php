@extends('layouts.app')

@section('title', 'Absensi')

@section('content')
    @if (session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    @if (! $user->lokasi_kerja_id || ! $user->jam_kerja_id)
        <div class="alert alert-warning d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle"></i>
            Akun Anda belum diatur <strong>lokasi kerja</strong> dan/atau <strong>jam kerja</strong>. Silakan hubungi admin agar bisa melakukan absensi.
        </div>
    @else
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-tile">
                    <div class="icon-box icon-teal"><i class="bi bi-geo-alt"></i></div>
                    <div>
                        <div class="text-muted small">Lokasi Kerja</div>
                        <div class="fw-bold">{{ $user->lokasiKerja->nama_lokasi }}</div>
                        <div class="cell-subtitle">Radius {{ $user->lokasiKerja->radius_meter }} meter{{ $user->lokasi_kerja_fleksibel ? ' (fleksibel)' : '' }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-tile">
                    <div class="icon-box icon-amber"><i class="bi bi-clock"></i></div>
                    <div>
                        <div class="text-muted small">Jam Kerja</div>
                        <div class="fw-bold">{{ $user->jamKerja->nama_jam_kerja }}</div>
                        <div class="cell-subtitle">{{ $user->jamKerja->waktu_mulai->format('H:i') }} - {{ $user->jamKerja->waktu_pulang->format('H:i') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-tile">
                    <div class="icon-box icon-coral"><i class="bi bi-calendar-check"></i></div>
                    <div>
                        <div class="text-muted small">Hari Ini ({{ $labelZonaWaktu }})</div>
                        <div class="fw-bold">{{ \Illuminate\Support\Carbon::now($zonaWaktu)->translatedFormat('d F Y, H:i') }}</div>
                        <div class="cell-subtitle">
                            @if ($absensiHariIni?->sudahCheckout())
                                Absensi selesai
                            @elseif ($absensiHariIni?->sudahCheckin())
                                Menunggu check-out
                            @else
                                Belum check-in
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="page-card p-4 mb-4">
            @if ($absensiHariIni?->sudahCheckout())
                <div class="empty-state py-4">
                    <div class="empty-icon"><i class="bi bi-check2-circle"></i></div>
                    <h6>Absensi hari ini sudah lengkap</h6>
                    <p>
                        Check-in {{ $absensiHariIni->checkin_at->format('H:i') }} &middot;
                        Check-out {{ $absensiHariIni->checkout_at->format('H:i') }}
                    </p>
                </div>
            @else
                @php
                    $mode = $absensiHariIni?->sudahCheckin() ? 'checkout' : 'checkin';
                    $actionRoute = $mode === 'checkin' ? route('absensi.checkin.form') : route('absensi.checkout.form');
                    $actionLabel = $mode === 'checkin' ? 'Check-in' : 'Check-out';
                @endphp

                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div class="form-page-header px-0 pt-0 mb-0">
                        <div class="icon-box"><i class="bi bi-camera"></i></div>
                        <div>
                            <h5>{{ $actionLabel }} Hari Ini</h5>
                            <p>
                                @if ($mode === 'checkin')
                                    Anda belum melakukan check-in. Klik tombol di samping untuk mulai.
                                @else
                                    Anda sudah check-in, jangan lupa check-out sebelum pulang.
                                @endif
                            </p>
                        </div>
                    </div>
                    <a href="{{ $actionRoute }}" class="btn-save text-nowrap">
                        <i class="bi bi-camera-fill"></i> {{ $actionLabel }} Sekarang
                    </a>
                </div>
            @endif
        </div>
    @endif

    <div class="page-card">
        <div class="page-card-header">
            <h6><i class="bi bi-clock-history me-2" style="color: var(--brand-700);"></i>Riwayat Absensi (10 terakhir)</h6>
        </div>
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th>Jarak Check-in</th>
                        <th>Jarak Check-out</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $item)
                        <tr>
                            <td class="cell-title">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                            <td>
                                @if ($item->checkin_at)
                                    {{ $item->checkin_at->format('H:i') }}
                                    @if ($item->checkin_status === 'terlambat')
                                        <span class="badge-status is-nonaktif">Terlambat</span>
                                    @else
                                        <span class="badge-status is-aktif">Tepat Waktu</span>
                                    @endif
                                @else
                                    <span class="cell-subtitle">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($item->checkout_at)
                                    {{ $item->checkout_at->format('H:i') }}
                                    @if ($item->checkout_status === 'pulang_cepat')
                                        <span class="badge-status is-nonaktif">Pulang Cepat</span>
                                    @else
                                        <span class="badge-status is-aktif">Tepat Waktu</span>
                                    @endif
                                @else
                                    <span class="cell-subtitle">-</span>
                                @endif
                            </td>
                            <td>{{ $item->checkin_jarak_meter !== null ? $item->checkin_jarak_meter.' m' : '-' }}</td>
                            <td>{{ $item->checkout_jarak_meter !== null ? $item->checkout_jarak_meter.' m' : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                                    <h6>Belum ada riwayat absensi</h6>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
