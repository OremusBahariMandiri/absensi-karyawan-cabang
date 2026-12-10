@extends('layouts.app')

@section('title', 'Tambah Jam Kerja')

@section('content')
    <a href="{{ route('data-master.jam-kerja.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="page-card">
        <div class="form-page-header">
            <div class="icon-box"><i class="bi bi-clock"></i></div>
            <div>
                <h5>Tambah Jam Kerja</h5>
                <p>Atur jadwal jam kerja baru.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('data-master.jam-kerja.store') }}">
                @csrf
                @include('data-master.jam-kerja._form')
                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('data-master.jam-kerja.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
