@php
    $lokasiKerja = $lokasiKerja ?? null;
    $lat = old('latitude', $lokasiKerja?->latitude ?? -6.200000);
    $lng = old('longitude', $lokasiKerja?->longitude ?? 106.816666);
    $hasCoordinate = ! is_null(old('latitude', $lokasiKerja?->latitude));
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Nama Lokasi</label>
        <input type="text" name="nama_lokasi" class="form-control @error('nama_lokasi') is-invalid @enderror" value="{{ old('nama_lokasi', $lokasiKerja->nama_lokasi ?? '') }}" required>
        @error('nama_lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Perusahaan</label>
        <select name="perusahaan_id" class="form-select select2-form @error('perusahaan_id') is-invalid @enderror" data-placeholder="-- Pilih Perusahaan --" required>
            <option value=""></option>
            @foreach ($perusahaans as $perusahaan)
                <option value="{{ $perusahaan->id }}" {{ old('perusahaan_id', $lokasiKerja->perusahaan_id ?? '') == $perusahaan->id ? 'selected' : '' }}>
                    {{ $perusahaan->nama_perusahaan }}
                </option>
            @endforeach
        </select>
        @error('perusahaan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $lokasiKerja->alamat ?? '') }}</textarea>
    </div>
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Titik Koordinat Lokasi Kerja</label>
    <p class="map-hint mb-2">
        Cari lokasi dengan mengetik nama tempat atau koordinat (format: <code>latitude, longitude</code>),
        atau klik langsung di peta untuk menandai titik lokasi. Geser marker untuk menyesuaikan posisi.
    </p>

    <div class="map-search-box mb-2">
        <i class="bi bi-search"></i>
        <input type="text" id="mapSearchInput" class="form-control search-pill" placeholder="Ketik nama tempat, atau -6.1944, 106.8229">
    </div>

    <div class="map-picker-wrap mb-2">
        <div id="lokasiMap"></div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Latitude</label>
            <input type="text" name="latitude" id="latitudeInput" class="form-control @error('latitude') is-invalid @enderror" value="{{ $hasCoordinate ? $lat : '' }}" placeholder="-6.200000">
            @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Longitude</label>
            <input type="text" name="longitude" id="longitudeInput" class="form-control @error('longitude') is-invalid @enderror" value="{{ $hasCoordinate ? $lng : '' }}" placeholder="106.816666">
            @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4">
            <label class="form-label">Maksimal Radius Absensi (meter)</label>
            <div class="input-group">
                <input type="number" name="radius_meter" id="radiusInput" min="1" max="5000" class="form-control @error('radius_meter') is-invalid @enderror" value="{{ old('radius_meter', $lokasiKerja->radius_meter ?? 100) }}" required>
                <span class="input-group-text">meter</span>
            </div>
            @error('radius_meter') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>
    </div>
    <div class="form-text">Lingkaran biru pada peta menunjukkan jangkauan radius absensi dari titik koordinat di atas.</div>
</div>

<div class="mb-3">
    <label class="form-label">Zona Waktu Lokasi</label>
    <select name="zona_waktu" class="form-select select2-form @error('zona_waktu') is-invalid @enderror" data-placeholder="-- Pilih Zona Waktu --" required>
        @foreach (\App\Models\LokasiKerja::opsiZonaWaktu() as $value => $label)
            <option value="{{ $value }}" {{ old('zona_waktu', $lokasiKerja->zona_waktu ?? 'Asia/Jakarta') == $value ? 'selected' : '' }}>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('zona_waktu') <div class="invalid-feedback">{{ $message }}</div> @enderror
    <div class="form-text">Jam mulai/pulang kerja dan status absensi (terlambat/tepat waktu) akan dihitung memakai zona waktu ini, bukan jam server.</div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<script>
    (function () {
        if (window.jQuery) {
            jQuery('.select2-form').select2({
                theme: 'default',
                width: '100%',
            });
        }
    })();

    (function () {
        function initLokasiMap() {
            if (typeof window.L === 'undefined' || document.getElementById('lokasiMap') === null) {
                return;
            }

            const defaultLat = {{ $lat }};
            const defaultLng = {{ $lng }};
            const hasCoordinate = {{ $hasCoordinate ? 'true' : 'false' }};

            const latInput = document.getElementById('latitudeInput');
            const lngInput = document.getElementById('longitudeInput');
            const radiusInput = document.getElementById('radiusInput');
            const searchInput = document.getElementById('mapSearchInput');

            const map = window.L.map('lokasiMap').setView([defaultLat, defaultLng], hasCoordinate ? 16 : 12);

            window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            const marker = window.L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

            const circle = window.L.circle([defaultLat, defaultLng], {
                radius: parseFloat(radiusInput.value) || 100,
                color: '#6E3482',
                fillColor: '#A56ABD',
                fillOpacity: 0.2,
                weight: 2,
            }).addTo(map);

            function setPosition(lat, lng, zoom) {
                lat = parseFloat(lat);
                lng = parseFloat(lng);

                marker.setLatLng([lat, lng]);
                circle.setLatLng([lat, lng]);
                map.setView([lat, lng], zoom || map.getZoom());

                latInput.value = lat.toFixed(7);
                lngInput.value = lng.toFixed(7);
            }

            // Klik di peta -> pindahkan marker & lingkaran radius ke titik itu.
            map.on('click', function (e) {
                setPosition(e.latlng.lat, e.latlng.lng);
            });

            // Geser marker -> update koordinat.
            marker.on('dragend', function () {
                const pos = marker.getLatLng();
                setPosition(pos.lat, pos.lng);
            });

            // Radius berubah -> perbesar/perkecil lingkaran jangkauan absensi.
            radiusInput.addEventListener('input', function () {
                const radius = parseFloat(radiusInput.value);
                circle.setRadius(radius > 0 ? radius : 0);
            });

            // Input lat/lng manual -> sinkronkan marker & lingkaran.
            [latInput, lngInput].forEach(function (input) {
                input.addEventListener('change', function () {
                    const lat = parseFloat(latInput.value);
                    const lng = parseFloat(lngInput.value);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        setPosition(lat, lng, 16);
                    }
                });
            });

            // Pencarian: deteksi format "lat, lng" langsung, atau cari nama tempat via Nominatim.
            function handleSearch() {
                const query = searchInput.value.trim();
                if (!query) {
                    return;
                }

                const coordPattern = /^(-?\d+(\.\d+)?)\s*,\s*(-?\d+(\.\d+)?)$/;
                const coordMatch = query.match(coordPattern);

                if (coordMatch) {
                    setPosition(coordMatch[1], coordMatch[3], 16);
                    return;
                }

                searchInput.disabled = true;
                fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(query))
                    .then(function (response) { return response.json(); })
                    .then(function (results) {
                        if (results && results.length > 0) {
                            setPosition(results[0].lat, results[0].lon, 16);
                        } else {
                            alert('Lokasi tidak ditemukan. Coba kata kunci lain atau masukkan koordinat langsung.');
                        }
                    })
                    .catch(function () {
                        alert('Gagal mencari lokasi. Periksa koneksi internet Anda.');
                    })
                    .finally(function () {
                        searchInput.disabled = false;
                    });
            }

            searchInput.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    handleSearch();
                }
            });

            setTimeout(function () { map.invalidateSize(); }, 200);
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLokasiMap);
        } else {
            initLokasiMap();
        }
    })();
</script>
