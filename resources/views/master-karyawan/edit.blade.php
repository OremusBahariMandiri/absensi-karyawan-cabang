@extends('layouts.app')

@section('title', 'Atur Operasional Karyawan')

@section('content')
    <a href="{{ route('master-karyawan.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="page-card">
        <div class="form-page-header">
            <div class="icon-box"><i class="bi bi-person-workspace"></i></div>
            <div>
                <h5>{{ $karyawan->nama_karyawan }}</h5>
                <p>NRK {{ $karyawan->nrk }} &middot; Atur lokasi kerja, jam kerja, dan status fleksibel.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('master-karyawan.update', $karyawan) }}">
                @csrf
                @method('PUT')

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Lokasi Kerja</label>
                        <select name="lokasi_kerja_id" class="form-select @error('lokasi_kerja_id') is-invalid @enderror">
                            <option value="">-- Pilih Lokasi Kerja --</option>
                            @foreach ($lokasiKerjas as $lokasi)
                                <option value="{{ $lokasi->id }}" {{ old('lokasi_kerja_id', $karyawan->lokasi_kerja_id) == $lokasi->id ? 'selected' : '' }}>
                                    {{ $lokasi->nama_lokasi }} ({{ $lokasi->perusahaan->nama_perusahaan ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                        @error('lokasi_kerja_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jam Kerja</label>
                        <select name="jam_kerja_id" class="form-select @error('jam_kerja_id') is-invalid @enderror">
                            <option value="">-- Pilih Jam Kerja --</option>
                            @foreach ($jamKerjas as $jam)
                                <option value="{{ $jam->id }}" {{ old('jam_kerja_id', $karyawan->jam_kerja_id) == $jam->id ? 'selected' : '' }}>
                                    {{ $jam->nama_jam_kerja }} ({{ $jam->waktu_mulai->format('H:i') }}-{{ $jam->waktu_pulang->format('H:i') }})
                                </option>
                            @endforeach
                        </select>
                        @error('jam_kerja_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" name="lokasi_kerja_fleksibel" id="lokasiFleksibel" value="1"
                                {{ old('lokasi_kerja_fleksibel', $karyawan->lokasi_kerja_fleksibel) ? 'checked' : '' }}>
                            <label class="form-check-label" for="lokasiFleksibel">
                                Lokasi Kerja Fleksibel <span class="cell-subtitle">(karyawan boleh absen di luar radius lokasi kerja)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('master-karyawan.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
