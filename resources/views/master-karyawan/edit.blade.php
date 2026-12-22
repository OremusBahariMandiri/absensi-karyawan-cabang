@extends('layouts.app')

@section('title', 'Atur Operasional Karyawan')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
@endpush

@section('content')
    <x-page-header title="Atur Operasional Karyawan">
        <x-slot:actions>
            <a href="{{ route('master-karyawan.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="page-card">
        <div class="form-page-header no-divider">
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
                        <select name="lokasi_kerja_id" class="form-select select2-form @error('lokasi_kerja_id') is-invalid @enderror" data-placeholder="-- Pilih Lokasi Kerja --">
                            <option value=""></option>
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
                        <select name="jam_kerja_id" class="form-select select2-form @error('jam_kerja_id') is-invalid @enderror" data-placeholder="-- Pilih Jam Kerja --">
                            <option value=""></option>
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

                <div class="form-actions no-divider">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('master-karyawan.index') }}" class="btn-cancel btn-cancel-solid"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(function () {
            $('.select2-form').each(function () {
                $(this).select2({
                    theme: 'default',
                    width: '100%',
                    placeholder: $(this).data('placeholder'),
                    allowClear: true,
                    minimumResultsForSearch: 0,
                });
            });
        });
    </script>
@endpush
