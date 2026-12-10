@extends('layouts.app')

@section('title', 'Tambah Laporan Pekerjaan')

@section('content')
    <a href="{{ route('pekerjaan-harian.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="page-card">
        <div class="form-page-header">
            <div class="icon-box"><i class="bi bi-journal-text"></i></div>
            <div>
                <h5>Tambah Laporan Pekerjaan</h5>
                <p>Laporkan pekerjaan yang Anda kerjakan untuk absensi hari ini, {{ $absensiHariIni->tanggal->translatedFormat('d F Y') }}.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('pekerjaan-harian.store') }}">
                @csrf
                @include('pekerjaan-harian._form')
                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('pekerjaan-harian.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
