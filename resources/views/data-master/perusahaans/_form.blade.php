@php $perusahaan = $perusahaan ?? null; @endphp

<div class="row g-3 mb-3">
    <div class="col-md-7">
        <label class="form-label">Nama Perusahaan</label>
        <input type="text" name="nama_perusahaan" class="form-control @error('nama_perusahaan') is-invalid @enderror" value="{{ old('nama_perusahaan', $perusahaan->nama_perusahaan ?? '') }}" required>
        @error('nama_perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-2">
        <label class="form-label">Singkatan</label>
        <input type="text" name="singkatan" class="form-control" value="{{ old('singkatan', $perusahaan->singkatan ?? '') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Status Perusahaan</label>
        <select name="status" class="form-select select2-form" data-placeholder="-- Pilih Status --">
            <option value="aktif" {{ old('status', $perusahaan->status ?? 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="tidak_aktif" {{ old('status', $perusahaan->status ?? '') === 'tidak_aktif' ? 'selected' : '' }}>Tidak Aktif</option>
        </select>
    </div>
    <div class="col-12">
        <label class="form-label">Keterangan</label>
        <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $perusahaan->keterangan ?? '') }}</textarea>
    </div>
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
                minimumResultsForSearch: 0,
            });
        }
    })();
</script>
