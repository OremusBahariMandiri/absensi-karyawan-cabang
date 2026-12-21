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
                        <div class="fw-bold">{{ \Illuminate\Support\Carbon::now($zonaWaktu)->translatedFormat('d F Y') }}</div>
                        <div class="cell-subtitle d-flex align-items-center gap-1">
                            <span id="liveClockIndex" class="live-clock"
                                data-jam="{{ \Illuminate\Support\Carbon::now($zonaWaktu)->format('H') }}"
                                data-menit="{{ \Illuminate\Support\Carbon::now($zonaWaktu)->format('i') }}"
                                data-detik="{{ \Illuminate\Support\Carbon::now($zonaWaktu)->format('s') }}">--:--:--</span>
                            <span class="dt-row-num">&middot;</span>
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
                    <div class="form-page-header no-divider px-0 pt-0 mb-0">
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
                        <th class="text-end">Detail</th>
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
                            <td class="text-end">
                                <button type="button"
                                    class="btn-icon-action edit btn-detail-absensi"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDetailAbsensi"
                                    title="Lihat Detail"
                                    data-tanggal="{{ $item->tanggal->translatedFormat('d F Y') }}"
                                    data-checkin-jam="{{ $item->checkin_at?->format('H:i') ?? '-' }}"
                                    data-checkin-status="{{ $item->checkin_status === 'terlambat' ? 'Terlambat' : ($item->checkin_at ? 'Tepat Waktu' : '-') }}"
                                    data-checkin-jarak="{{ $item->checkin_jarak_meter !== null ? $item->checkin_jarak_meter.' meter' : '-' }}"
                                    data-checkin-foto="{{ $item->checkin_foto ? asset('storage/'.$item->checkin_foto) : '' }}"
                                    data-checkout-jam="{{ $item->checkout_at?->format('H:i') ?? '-' }}"
                                    data-checkout-status="{{ $item->checkout_status === 'pulang_cepat' ? 'Pulang Cepat' : ($item->checkout_at ? 'Tepat Waktu' : '-') }}"
                                    data-checkout-jarak="{{ $item->checkout_jarak_meter !== null ? $item->checkout_jarak_meter.' meter' : '-' }}"
                                    data-checkout-foto="{{ $item->checkout_foto ? asset('storage/'.$item->checkout_foto) : '' }}">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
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

    <!-- Modal Detail Absensi (read-only) -->
    <div class="modal fade" id="modalDetailAbsensi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-calendar-check me-2" style="color: var(--brand-700);"></i>
                        Detail Absensi &mdash; <span id="detailTanggal"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="detail-absensi-section">
                                <div class="detail-absensi-label"><i class="bi bi-box-arrow-in-right"></i> Check-in</div>
                                <div class="detail-absensi-photo-wrap">
                                    <img id="detailCheckinFoto" src="" alt="Foto check-in" class="detail-absensi-photo d-none">
                                    <div id="detailCheckinNoFoto" class="detail-absensi-nofoto">
                                        <i class="bi bi-image"></i>
                                        <span>Belum ada foto</span>
                                    </div>
                                </div>
                                <div class="detail-absensi-info">
                                    <div><span class="text-muted">Jam:</span> <strong id="detailCheckinJam"></strong></div>
                                    <div><span class="text-muted">Status:</span> <strong id="detailCheckinStatus"></strong></div>
                                    <div><span class="text-muted">Jarak:</span> <strong id="detailCheckinJarak"></strong></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="detail-absensi-section">
                                <div class="detail-absensi-label"><i class="bi bi-box-arrow-right"></i> Check-out</div>
                                <div class="detail-absensi-photo-wrap">
                                    <img id="detailCheckoutFoto" src="" alt="Foto check-out" class="detail-absensi-photo d-none">
                                    <div id="detailCheckoutNoFoto" class="detail-absensi-nofoto">
                                        <i class="bi bi-image"></i>
                                        <span>Belum ada foto</span>
                                    </div>
                                </div>
                                <div class="detail-absensi-info">
                                    <div><span class="text-muted">Jam:</span> <strong id="detailCheckoutJam"></strong></div>
                                    <div><span class="text-muted">Status:</span> <strong id="detailCheckoutStatus"></strong></div>
                                    <div><span class="text-muted">Jarak:</span> <strong id="detailCheckoutJarak"></strong></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <style>
        .detail-absensi-section {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .detail-absensi-label {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--brand-700);
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .detail-absensi-photo-wrap {
            width: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 12px;
            overflow: hidden;
            background: var(--brand-100);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .detail-absensi-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .detail-absensi-nofoto {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.3rem;
            color: var(--sc-text-muted);
            font-size: 0.78rem;
        }

        .detail-absensi-nofoto i {
            font-size: 1.6rem;
        }

        .detail-absensi-info {
            font-size: 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
    </style>
@endsection

@push('scripts')
    <script>
        function startLiveClock(elementId) {
            var el = document.getElementById(elementId);
            if (!el) return;

            var h = parseInt(el.dataset.jam, 10) || 0;
            var m = parseInt(el.dataset.menit, 10) || 0;
            var s = parseInt(el.dataset.detik, 10) || 0;

            function render() {
                var pad = function (n) { return String(n).padStart(2, '0'); };
                el.textContent = pad(h) + ':' + pad(m) + ':' + pad(s);
            }

            render();

            setInterval(function () {
                s++;
                if (s >= 60) { s = 0; m++; }
                if (m >= 60) { m = 0; h++; }
                if (h >= 24) { h = 0; }
                render();
            }, 1000);
        }

        startLiveClock('liveClockIndex');

        document.addEventListener('DOMContentLoaded', function () {
            var modalEl = document.getElementById('modalDetailAbsensi');
            if (!modalEl) return;

            modalEl.addEventListener('show.bs.modal', function (event) {
                var btn = event.relatedTarget;
                if (!btn) return;
                var d = btn.dataset;

                document.getElementById('detailTanggal').textContent = d.tanggal;

                document.getElementById('detailCheckinJam').textContent = d.checkinJam;
                document.getElementById('detailCheckinStatus').textContent = d.checkinStatus;
                document.getElementById('detailCheckinJarak').textContent = d.checkinJarak;

                document.getElementById('detailCheckoutJam').textContent = d.checkoutJam;
                document.getElementById('detailCheckoutStatus').textContent = d.checkoutStatus;
                document.getElementById('detailCheckoutJarak').textContent = d.checkoutJarak;

                toggleFoto('detailCheckinFoto', 'detailCheckinNoFoto', d.checkinFoto);
                toggleFoto('detailCheckoutFoto', 'detailCheckoutNoFoto', d.checkoutFoto);
            });

            function toggleFoto(imgId, placeholderId, url) {
                var img = document.getElementById(imgId);
                var placeholder = document.getElementById(placeholderId);

                if (url) {
                    img.src = url;
                    img.classList.remove('d-none');
                    placeholder.classList.add('d-none');
                } else {
                    img.src = '';
                    img.classList.add('d-none');
                    placeholder.classList.remove('d-none');
                }
            }
        });
    </script>
@endpush
