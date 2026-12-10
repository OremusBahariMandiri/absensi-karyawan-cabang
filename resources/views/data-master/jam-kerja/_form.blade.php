@php
    $jamKerja = $jamKerja ?? null;
    $waktuMulai = old('waktu_mulai', $jamKerja?->waktu_mulai?->format('H:i'));
    $waktuPulang = old('waktu_pulang', $jamKerja?->waktu_pulang?->format('H:i'));
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Nama Jam Kerja</label>
        <input type="text" name="nama_jam_kerja" class="form-control @error('nama_jam_kerja') is-invalid @enderror" value="{{ old('nama_jam_kerja', $jamKerja->nama_jam_kerja ?? '') }}" placeholder="Contoh: Shift Pagi" required>
        @error('nama_jam_kerja') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Waktu Mulai</label>
        <input type="time" name="waktu_mulai" class="form-control @error('waktu_mulai') is-invalid @enderror" value="{{ $waktuMulai }}" required>
        @error('waktu_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3">
        <label class="form-label">Waktu Pulang</label>
        <input type="time" name="waktu_pulang" class="form-control @error('waktu_pulang') is-invalid @enderror" value="{{ $waktuPulang }}" required>
        @error('waktu_pulang') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
