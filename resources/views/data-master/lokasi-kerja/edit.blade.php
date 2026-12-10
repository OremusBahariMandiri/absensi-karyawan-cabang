@extends('layouts.app')

@section('title', 'Edit Lokasi Kerja')

@section('content')
    <a href="{{ route('data-master.lokasi-kerja.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="page-card">
        <div class="form-page-header">
            <div class="icon-box"><i class="bi bi-geo-alt"></i></div>
            <div>
                <h5>Edit Lokasi Kerja</h5>
                <p>Perbarui data lokasi kerja.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('data-master.lokasi-kerja.update', $lokasiKerja) }}">
                @csrf
                @method('PUT')
                @include('data-master.lokasi-kerja._form')
                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('data-master.lokasi-kerja.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
