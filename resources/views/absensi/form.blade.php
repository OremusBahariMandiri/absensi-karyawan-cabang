@extends('layouts.app')

@section('title', $mode === 'checkin' ? 'Check-in Absensi' : 'Check-out Absensi')

@section('content')
    @php
        $actionRoute = $mode === 'checkin' ? route('absensi.checkin') : route('absensi.checkout');
        $actionLabel = $mode === 'checkin' ? 'Check-in' : 'Check-out';
    @endphp

    <a href="{{ route('absensi.index') }}" class="btn-back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    @if (session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="page-card p-4">
        <div class="form-page-header no-divider px-0 pt-0">
            <div class="icon-box"><i class="bi bi-camera"></i></div>
            <div>
                <h5>{{ $actionLabel }} Sekarang</h5>
                <p>Ambil foto selfie dan pastikan lokasi GPS aktif sebelum mengirim absen.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="map-picker-wrap mb-2" style="aspect-ratio: 4/3; background: #000;">
                    <video id="cameraVideo" autoplay playsinline style="width:100%; height:100%; object-fit: cover; display:block;"></video>
                    <canvas id="cameraCanvas" style="display:none;"></canvas>
                    <img id="cameraPreview" style="width:100%; height:100%; object-fit: cover; display:none;">
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="btnCapture" class="btn-add"><i class="bi bi-camera-fill"></i> Ambil Foto</button>
                    <button type="button" id="btnRetake" class="btn-cancel" style="display:none;"><i class="bi bi-arrow-counterclockwise"></i> Ambil Ulang</button>
                </div>
                <div id="cameraError" class="text-danger small mt-2"></div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Lokasi GPS</label>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div id="gpsStatus" class="chip" style="background: var(--brand-200); color: var(--brand-900);">
                            <i class="bi bi-hourglass-split"></i> Mendapatkan lokasi...
                        </div>
                        <button type="button" id="btnRetryGps" class="btn-icon-action view" title="Coba lagi ambil lokasi">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>
                </div>

                <form id="absensiForm" method="POST" action="{{ $actionRoute }}">
                    @csrf
                    <input type="hidden" name="latitude" id="inputLatitude">
                    <input type="hidden" name="longitude" id="inputLongitude">
                    <input type="hidden" name="foto" id="inputFoto">

                    <button type="submit" id="btnSubmitAbsensi" class="btn-save w-100" disabled>
                        <i class="bi bi-send-check"></i> Kirim {{ $actionLabel }}
                    </button>
                    <p class="map-hint mt-2 mb-0">
                        Tombol aktif setelah foto diambil dan lokasi GPS berhasil didapat.
                    </p>

                    <div class="live-clock-card">
                        <div class="icon-box icon-teal"><i class="bi bi-calendar2-week"></i></div>
                        <div>
                            <div class="live-clock-date">{{ now($zonaWaktu ?? config('app.timezone'))->translatedFormat('l, d F Y') }}</div>
                            <div id="liveClockForm" class="live-clock-time"
                                data-jam="{{ now($zonaWaktu ?? config('app.timezone'))->format('H') }}"
                                data-menit="{{ now($zonaWaktu ?? config('app.timezone'))->format('i') }}"
                                data-detik="{{ now($zonaWaktu ?? config('app.timezone'))->format('s') }}">--:--:--</div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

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

        startLiveClock('liveClockForm');

        (function () {
            const video = document.getElementById('cameraVideo');
            const canvas = document.getElementById('cameraCanvas');
            const preview = document.getElementById('cameraPreview');
            const btnCapture = document.getElementById('btnCapture');
            const btnRetake = document.getElementById('btnRetake');
            const cameraError = document.getElementById('cameraError');
            const inputFoto = document.getElementById('inputFoto');
            const inputLat = document.getElementById('inputLatitude');
            const inputLng = document.getElementById('inputLongitude');
            const gpsStatus = document.getElementById('gpsStatus');
            const btnSubmit = document.getElementById('btnSubmitAbsensi');
            const btnRetryGps = document.getElementById('btnRetryGps');

            const elemenWajib = { video, canvas, preview, btnCapture, btnRetake, cameraError, inputFoto, inputLat, inputLng, gpsStatus, btnSubmit, btnRetryGps };
            const elemenHilang = Object.keys(elemenWajib).filter(function (key) { return !elemenWajib[key]; });
            if (elemenHilang.length > 0) {
                console.error('[Absensi] Elemen tidak ditemukan di halaman, script dihentikan:', elemenHilang);
                if (cameraError) {
                    cameraError.textContent = 'Terjadi kesalahan tampilan (elemen hilang: ' + elemenHilang.join(', ') + '). Coba muat ulang halaman (hard refresh).';
                }
                return;
            }

            let stream = null;
            let fotoSudahDiambil = false;
            let gpsSudahDidapat = false;

            function updateSubmitState() {
                btnSubmit.disabled = !(fotoSudahDiambil && gpsSudahDidapat);
            }

            function startCamera() {
                if (!window.isSecureContext) {
                    cameraError.textContent = 'Kamera hanya bisa diakses lewat HTTPS atau localhost. Buka halaman ini via https:// atau dari komputer yang menjalankan server.';
                    return;
                }

                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    cameraError.textContent = 'Browser ini tidak mendukung akses kamera (getUserMedia tidak tersedia).';
                    return;
                }

                navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false })
                    .then(function (s) {
                        stream = s;
                        video.srcObject = s;
                    })
                    .catch(function (err) {
                        cameraError.textContent = 'Tidak bisa mengakses kamera depan (' + err.name + '). Pastikan izin kamera diaktifkan di pengaturan browser.';
                    });
            }

            function stopCamera() {
                if (stream) {
                    stream.getTracks().forEach(function (track) { track.stop(); });
                }
            }

            btnCapture.addEventListener('click', function () {
                if (!video.videoWidth) {
                    cameraError.textContent = 'Kamera belum siap, coba sesaat lagi.';
                    return;
                }

                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                const ctx = canvas.getContext('2d');
                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

                const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
                inputFoto.value = dataUrl;
                preview.src = dataUrl;

                video.style.display = 'none';
                preview.style.display = 'block';
                btnCapture.style.display = 'none';
                btnRetake.style.display = 'inline-flex';

                fotoSudahDiambil = true;
                updateSubmitState();

                stopCamera();
            });

            btnRetake.addEventListener('click', function () {
                preview.style.display = 'none';
                video.style.display = 'block';
                btnCapture.style.display = 'inline-flex';
                btnRetake.style.display = 'none';
                fotoSudahDiambil = false;
                inputFoto.value = '';
                updateSubmitState();
                startCamera();
            });

            function getLocation() {
                if (!window.isSecureContext) {
                    gpsStatus.innerHTML = '<i class="bi bi-x-circle"></i> GPS hanya bisa diakses lewat HTTPS atau localhost';
                    return;
                }

                if (!navigator.geolocation) {
                    gpsStatus.innerHTML = '<i class="bi bi-x-circle"></i> Browser tidak mendukung GPS';
                    return;
                }

                navigator.geolocation.getCurrentPosition(function (position) {
                    inputLat.value = position.coords.latitude;
                    inputLng.value = position.coords.longitude;
                    gpsSudahDidapat = true;
                    gpsStatus.innerHTML = '<i class="bi bi-check-circle"></i> Lokasi berhasil didapat';
                    updateSubmitState();
                }, function (err) {
                    let pesan = 'Gagal mendapatkan lokasi (' + err.message + ')';
                    if (err.code === err.PERMISSION_DENIED) {
                        pesan = 'Izin lokasi ditolak. Aktifkan izin GPS untuk situs ini di pengaturan browser, lalu muat ulang.';
                    } else if (err.code === err.TIMEOUT) {
                        pesan = 'Waktu mendapatkan lokasi habis. Pastikan GPS aktif lalu coba klik tombol muat ulang.';
                    }
                    gpsStatus.innerHTML = '<i class="bi bi-x-circle"></i> ' + pesan;
                }, {
                    enableHighAccuracy: true,
                    timeout: 15000,
                    maximumAge: 0,
                });
            }

            // Jalankan terpisah supaya kegagalan salah satu (kamera/GPS) tidak
            // menghentikan eksekusi yang lain akibat exception yang tidak tertangani.
            try {
                startCamera();
            } catch (e) {
                cameraError.textContent = 'Terjadi kesalahan saat memulai kamera: ' + e.message;
            }

            try {
                getLocation();
            } catch (e) {
                gpsStatus.innerHTML = '<i class="bi bi-x-circle"></i> Terjadi kesalahan saat mengambil lokasi: ' + e.message;
            }

            btnRetryGps.addEventListener('click', function () {
                gpsStatus.innerHTML = '<i class="bi bi-hourglass-split"></i> Mendapatkan lokasi...';
                try {
                    getLocation();
                } catch (e) {
                    gpsStatus.innerHTML = '<i class="bi bi-x-circle"></i> Terjadi kesalahan saat mengambil lokasi: ' + e.message;
                }
            });

            const absensiForm = document.getElementById('absensiForm');
            if (absensiForm) {
                absensiForm.addEventListener('submit', function () {
                    btnSubmit.disabled = true;
                    btnSubmit.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengirim...';
                });
            }
        })();
    </script>
@endsection
