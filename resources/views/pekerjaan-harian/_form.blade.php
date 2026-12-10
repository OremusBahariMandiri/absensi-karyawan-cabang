@php
    $laporan = $laporan ?? null;
@endphp

<div class="row g-3 mb-3">
    <div class="col-12">
        <label class="form-label">Judul Pekerjaan</label>
        <input type="text" name="judul_pekerjaan" class="form-control @error('judul_pekerjaan') is-invalid @enderror" value="{{ old('judul_pekerjaan', $laporan->judul_pekerjaan ?? '') }}" placeholder="Contoh: Rekap laporan kas harian" required>
        @error('judul_pekerjaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi Pekerjaan</label>
        <textarea name="deskripsi_pekerjaan" rows="6" class="form-control @error('deskripsi_pekerjaan') is-invalid @enderror" placeholder="Jelaskan pekerjaan yang telah dilakukan hari ini...">{{ old('deskripsi_pekerjaan', $laporan->deskripsi_pekerjaan ?? '') }}</textarea>
        @error('deskripsi_pekerjaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
