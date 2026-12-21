@php
    $user = $user ?? null;
    $selectedPerusahaan = old('perusahaan_id', $user->perusahaan_id ?? '');
    $selectedLokasi = old('lokasi_kerja_id', $user->lokasi_kerja_id ?? '');
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Nama Karyawan</label>
        <input type="text" name="nama_karyawan" class="form-control @error('nama_karyawan') is-invalid @enderror" value="{{ old('nama_karyawan', $user->nama_karyawan ?? '') }}" required>
        @error('nama_karyawan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">NRK</label>
        <input type="text" name="nrk" class="form-control @error('nrk') is-invalid @enderror" value="{{ old('nrk', $user->nrk ?? '') }}" required>
        @error('nrk') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? '') }}" required>
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Password {{ $user ? '(kosongkan jika tidak diubah)' : '' }}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" {{ $user ? '' : 'required' }}>
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Departemen</label>
        <input type="text" name="departemen" class="form-control" value="{{ old('departemen', $user->departemen ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Jabatan</label>
        <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $user->jabatan ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Wilayah Kerja</label>
        <input type="text" name="wilayah_kerja" class="form-control" value="{{ old('wilayah_kerja', $user->wilayah_kerja ?? '') }}">
    </div>
    <div class="col-md-4">
        <label class="form-label">Perusahaan</label>
        <select name="perusahaan_id" id="perusahaanSelect" class="form-select select2-form" data-placeholder="Pilih Perusahaan">
            <option value=""></option>
            @foreach ($perusahaans as $perusahaan)
                <option value="{{ $perusahaan->id }}" {{ (string) $selectedPerusahaan === (string) $perusahaan->id ? 'selected' : '' }}>
                    {{ $perusahaan->nama_perusahaan }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Lokasi Kerja</label>
        <select name="lokasi_kerja_id" id="lokasiKerjaSelect" class="form-select select2-form" data-placeholder="Pilih Lokasi Kerja">
            <option value=""></option>
            @foreach ($lokasiKerjas as $lokasi)
                <option value="{{ $lokasi->id }}"
                    class="lokasi-option"
                    data-perusahaan-id="{{ $lokasi->perusahaan_id }}"
                    {{ (string) $selectedLokasi === (string) $lokasi->id ? 'selected' : '' }}>
                    {{ $lokasi->nama_lokasi }}
                </option>
            @endforeach
        </select>
        <div class="form-text">Mengikuti perusahaan yang dipilih.</div>
    </div>
    <div class="col-md-4">
        <label class="form-label">Jam Kerja</label>
        <select name="jam_kerja_id" class="form-select select2-form" data-placeholder="Pilih Jam Kerja">
            <option value=""></option>
            @foreach ($jamKerjas as $jam)
                <option value="{{ $jam->id }}" {{ old('jam_kerja_id', $user->jam_kerja_id ?? '') == $jam->id ? 'selected' : '' }}>
                    {{ $jam->nama_jam_kerja }} ({{ $jam->waktu_mulai->format('H:i') }}-{{ $jam->waktu_pulang->format('H:i') }})
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Role</label>
        <select name="role_id" class="form-select select2-form" data-placeholder="Pilih Role">
            <option value=""></option>
            @foreach ($roles as $role)
                <option value="{{ $role->id }}" {{ old('role_id', $user->role_id ?? '') == $role->id ? 'selected' : '' }}>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select select2-form" data-placeholder="-- Pilih Status --">
            <option value="aktif" {{ old('status', $user->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="tidak_aktif" {{ old('status', $user->status ?? '') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
    </div>
    <div class="col-md-8 d-flex align-items-end">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" name="lokasi_kerja_fleksibel" id="lokasiFleksibel" value="1"
                {{ old('lokasi_kerja_fleksibel', $user->lokasi_kerja_fleksibel ?? false) ? 'checked' : '' }}>
            <label class="form-check-label" for="lokasiFleksibel">
                Lokasi Kerja Fleksibel <span class="cell-subtitle">(karyawan boleh absen di luar radius lokasi kerja)</span>
            </label>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<script>
    (function () {
        $('.select2-form').select2({
            theme: 'default',
            width: '100%',
        });

        var $perusahaanSelect = $('#perusahaanSelect');
        var $lokasiSelect = $('#lokasiKerjaSelect');

        function refreshLokasiOptions() {
            var perusahaanId = $perusahaanSelect.val();
            var currentLokasi = $lokasiSelect.val();
            var stillValid = false;

            $lokasiSelect.find('.lokasi-option').each(function () {
                var matches = !perusahaanId || $(this).data('perusahaan-id') == perusahaanId;
                $(this).prop('disabled', !matches);

                if (matches && $(this).val() === currentLokasi) {
                    stillValid = true;
                }
            });

            if (!stillValid) {
                $lokasiSelect.val('');
            }

            $lokasiSelect.select2('destroy').select2({
                theme: 'default',
                width: '100%',
            });
        }

        $perusahaanSelect.on('change', refreshLokasiOptions);
        refreshLokasiOptions();
    })();
</script>
