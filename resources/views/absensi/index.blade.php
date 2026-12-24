@extends('layouts.app')

@section('title', 'Absensi')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <x-page-header title="Absensi" />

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
        <div class="page-card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h6 class="mb-0"><i class="bi bi-clock-history me-2" style="color: var(--brand-700);"></i>Riwayat Absensi (10 terakhir)</h6>
            <div class="d-flex align-items-center gap-3">
                <input type="date" id="filterTanggalAbsensi" class="form-control" style="width: auto; min-width: 250px;">
                <button type="button" id="btnResetFilterTanggal" class="btn-icon-action view" title="Reset filter tanggal">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
        </div>
        <div class="table-modern-wrap d-none d-md-block">
            <table id="riwayatAbsensiTable" class="table table-modern mb-0 w-100">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Check-in</th>
                        <th>Check-out</th>
                        <th class="text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $item)
                        <tr data-tanggal-raw="{{ $item->tanggal->format('Y-m-d') }}"
                            data-jarak-checkin="{{ $item->checkin_jarak_meter !== null ? $item->checkin_jarak_meter.' meter' : '-' }}"
                            data-jarak-checkout="{{ $item->checkout_jarak_meter !== null ? $item->checkout_jarak_meter.' meter' : '-' }}">
                            <td class="dt-control text-center"></td>
                            <td class="cell-title">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span>{{ $item->checkin_at?->format('H:i') ?? '-' }}</span>
                                    @if ($item->checkin_at)
                                        @if ($item->checkin_status === 'terlambat')
                                            <span class="badge-status is-nonaktif">Terlambat</span>
                                        @else
                                            <span class="badge-status is-aktif">Tepat Waktu</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2 flex-wrap">
                                    <span>{{ $item->checkout_at?->format('H:i') ?? '-' }}</span>
                                    @if ($item->checkout_at)
                                        @if ($item->checkout_status === 'pulang_cepat')
                                            <span class="badge-status is-nonaktif">Pulang Cepat</span>
                                        @else
                                            <span class="badge-status is-aktif">Tepat Waktu</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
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
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="riwayat-card-list d-md-none" id="riwayatCardList">
            @forelse ($riwayat as $index => $item)
                <div class="riwayat-card" data-tanggal-raw="{{ $item->tanggal->format('Y-m-d') }}">
                    <div class="riwayat-card-header">
                        <div class="d-flex align-items-center gap-2">
                            <span class="riwayat-card-number">{{ $index + 1 }}</span>
                            <span class="riwayat-card-date">
                                <i class="bi bi-calendar3"></i> {{ $item->tanggal->translatedFormat('d M Y') }}
                            </span>
                        </div>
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
                    </div>

                    <div class="riwayat-card-row">
                        <div class="riwayat-card-col">
                            <div class="riwayat-card-label">Check-in</div>
                            <div class="riwayat-card-value">{{ $item->checkin_at?->format('H:i') ?? '-' }}</div>
                            @if ($item->checkin_at)
                                @if ($item->checkin_status === 'terlambat')
                                    <span class="badge-status is-nonaktif">Terlambat</span>
                                @else
                                    <span class="badge-status is-aktif">Tepat Waktu</span>
                                @endif
                            @endif
                            <div class="riwayat-card-subtitle">
                                <i class="bi bi-geo-alt"></i> {{ $item->checkin_jarak_meter !== null ? $item->checkin_jarak_meter.' meter' : '-' }}
                            </div>
                        </div>
                        <div class="riwayat-card-col">
                            <div class="riwayat-card-label">Check-out</div>
                            <div class="riwayat-card-value">{{ $item->checkout_at?->format('H:i') ?? '-' }}</div>
                            @if ($item->checkout_at)
                                @if ($item->checkout_status === 'pulang_cepat')
                                    <span class="badge-status is-nonaktif">Pulang Cepat</span>
                                @else
                                    <span class="badge-status is-aktif">Tepat Waktu</span>
                                @endif
                            @endif
                            <div class="riwayat-card-subtitle">
                                <i class="bi bi-geo-alt"></i> {{ $item->checkout_jarak_meter !== null ? $item->checkout_jarak_meter.' meter' : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state py-4">
                    <div class="empty-icon"><i class="bi bi-calendar-x"></i></div>
                    <h6>Belum ada riwayat absensi</h6>
                </div>
            @endforelse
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

    <!-- Popup zoom foto: modal terpisah dari foto aslinya -->
    <div class="foto-zoom-popup" id="fotoZoomPopup">
        <span class="foto-zoom-popup-label" id="fotoZoomPopupLabel"></span>
    </div>

    <style>
        .child-row-panel {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            padding: 0.85rem 1rem 0.85rem 2.75rem;
            background: var(--brand-100);
            border-radius: 10px;
            margin: 0.35rem 0.75rem 0.6rem;
        }

        .child-row-panel .child-row-item .label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--sc-text-muted);
            margin-bottom: 0.2rem;
        }

        .child-row-panel .child-row-item .value {
            font-weight: 600;
            color: var(--sc-text);
        }

        .riwayat-card-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 1rem;
        }

        .riwayat-card {
            border: 1px solid var(--brand-200);
            background: var(--sc-bg-hover);
            border-radius: 14px;
            padding: 0.9rem 1rem;
        }

        .riwayat-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            margin-bottom: 0.75rem;
            padding-bottom: 0.6rem;
            border-bottom: 1px solid var(--brand-200);
        }

        .riwayat-card-number {
            flex-shrink: 0;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            background: var(--brand-700);
            color: #fff;
        }

        .riwayat-card-date {
            font-weight: 700;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--brand-700);
        }

        .riwayat-card-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }

        .riwayat-card-col {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .riwayat-card-label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--sc-text-muted);
        }

        .riwayat-card-value {
            font-weight: 700;
            font-size: 1rem;
        }

        .riwayat-card-subtitle {
            font-size: 0.78rem;
            color: var(--sc-text-muted);
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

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
            position: relative;
            cursor: zoom-in;
        }

        .detail-absensi-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* ===== Popup zoom foto (modal terpisah, foto asli di modalDetailAbsensi tidak ikut membesar) ===== */
        .foto-zoom-popup {
            display: none;
            position: fixed;
            z-index: 1090;
            width: 320px;
            height: 320px;
            border-radius: 14px;
            overflow: hidden;
            background-color: var(--surface-card);
            background-repeat: no-repeat;
            border: 2px solid var(--brand-700);
            box-shadow: 0 20px 45px rgba(var(--shadow-rgb), 0.4);
            pointer-events: none;
        }

        .foto-zoom-popup.is-active {
            display: block;
        }

        .foto-zoom-popup-label {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            padding: 0.35rem 0.75rem;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #fff;
            background: rgba(var(--shadow-rgb), 0.55);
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

            // Zoom foto: foto asli di modal tetap diam, hasil zoom tampil di popup terpisah
            // yang mengikuti posisi kursor (seperti kaca pembesar produk e-commerce).
            var zoomPopup = document.getElementById('fotoZoomPopup');
            var zoomPopupLabel = document.getElementById('fotoZoomPopupLabel');
            var ZOOM_SCALE = 2.5;

            function posisikanPopup(wrap) {
                var rect = wrap.getBoundingClientRect();
                var popupWidth = zoomPopup.offsetWidth;
                var popupHeight = zoomPopup.offsetHeight;
                var gap = 10;
                var naikkan = 45;

                var left = rect.right + gap;
                if (left + popupWidth > window.innerWidth - 8) {
                    left = rect.left - popupWidth - gap;
                }
                if (left < 8) {
                    left = Math.max(8, Math.min(window.innerWidth - popupWidth - 8, rect.left));
                }

                var top = rect.top - naikkan;
                top = Math.max(8, Math.min(window.innerHeight - popupHeight - 8, top));

                zoomPopup.style.left = left + 'px';
                zoomPopup.style.top = top + 'px';
            }

            document.querySelectorAll('.detail-absensi-photo-wrap').forEach(function (wrap) {
                var img = wrap.querySelector('.detail-absensi-photo');
                var labelEl = wrap.closest('.detail-absensi-section')?.querySelector('.detail-absensi-label');
                if (!img) return;

                wrap.addEventListener('mouseenter', function () {
                    if (img.classList.contains('d-none') || !img.src) return;
                    zoomPopup.style.backgroundImage = 'url(' + img.src + ')';
                    zoomPopup.style.backgroundSize = (ZOOM_SCALE * 100) + '%';
                    zoomPopupLabel.textContent = labelEl ? labelEl.textContent.trim() : '';
                    posisikanPopup(wrap);
                    zoomPopup.classList.add('is-active');
                });

                wrap.addEventListener('mousemove', function (e) {
                    if (!zoomPopup.classList.contains('is-active')) return;
                    var rect = wrap.getBoundingClientRect();
                    var x = ((e.clientX - rect.left) / rect.width) * 100;
                    var y = ((e.clientY - rect.top) / rect.height) * 100;
                    zoomPopup.style.backgroundPosition = x + '% ' + y + '%';
                });

                wrap.addEventListener('mouseleave', function () {
                    zoomPopup.classList.remove('is-active');
                });
            });

            modalEl.addEventListener('hide.bs.modal', function () {
                zoomPopup.classList.remove('is-active');
            });
        });
    </script>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        function childRowContentAbsensi(tr) {
            var data = $(tr).data();
            return (
                '<div class="child-row-panel">' +
                    '<div class="child-row-item">' +
                        '<div class="label">Jarak Check-in</div>' +
                        '<div class="value"><i class="bi bi-geo-alt"></i> ' + data.jarakCheckin + '</div>' +
                    '</div>' +
                    '<div class="child-row-item">' +
                        '<div class="label">Jarak Check-out</div>' +
                        '<div class="value"><i class="bi bi-geo-alt"></i> ' + data.jarakCheckout + '</div>' +
                    '</div>' +
                '</div>'
            );
        }

        $(function () {
            var filterTanggal = '';

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (settings.nTable.id !== 'riwayatAbsensiTable' || !filterTanggal) {
                    return true;
                }
                var tr = settings.aoData[dataIndex].nTr;
                return $(tr).data('tanggalRaw') === filterTanggal;
            });

            var table = $('#riwayatAbsensiTable').DataTable({
                ordering: false,
                pagingType: 'simple_numbers',
                layout: {
                    topStart: null,
                    topEnd: null,
                    bottomStart: 'info',
                    bottomEnd: 'paging',
                },
                columnDefs: [
                    {
                        targets: 0,
                        searchable: false,
                        className: 'dt-control text-center',
                        render: function (data, type, row, meta) {
                            return '<span class="dt-expand-cell">'
                                + '<i class="bi bi-caret-right-fill"></i>'
                                + '<span class="dt-row-num">' + (meta.row + 1) + '</span>'
                                + '</span>';
                        },
                    },
                    { targets: -1, searchable: false },
                ],
                language: {
                    search: '',
                    emptyTable: 'Belum ada riwayat absensi',
                    zeroRecords: 'Tidak ada data yang cocok dengan filter tanggal',
                    info: 'Menampilkan _START_-_END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    paginate: {
                        previous: '<i class="bi bi-chevron-left"></i>',
                        next: '<i class="bi bi-chevron-right"></i>',
                    },
                },
            });

            $('#riwayatAbsensiTable tbody').on('click', 'td.dt-control', function () {
                var tr = $(this).closest('tr');
                var row = table.row(tr);

                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    row.child(childRowContentAbsensi(tr.get(0))).show();
                    tr.addClass('shown');
                }
            });

            function filterKartuMobile() {
                $('#riwayatCardList > .riwayat-card').each(function () {
                    var cocok = !filterTanggal || $(this).data('tanggalRaw') === filterTanggal;
                    $(this).toggleClass('d-none', !cocok);
                });
            }

            $('#filterTanggalAbsensi').on('change', function () {
                filterTanggal = this.value;
                table.draw();
                filterKartuMobile();
            });

            $('#btnResetFilterTanggal').on('click', function () {
                filterTanggal = '';
                $('#filterTanggalAbsensi').val('');
                table.draw();
                filterKartuMobile();
            });
        });
    </script>
@endpush
