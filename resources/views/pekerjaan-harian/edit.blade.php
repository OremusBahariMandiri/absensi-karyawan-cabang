@extends('layouts.app')

@section('title', 'Edit Laporan Pekerjaan')
@section('inline_header', 'yes')

@section('content')
    <x-page-header title="Edit Laporan Pekerjaan">
        <x-slot:actions>
            <a href="{{ route('pekerjaan-harian.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="page-card">
        <div class="form-page-header no-divider">
            <div class="icon-box"><i class="bi bi-journal-text"></i></div>
            <div>
                <h5>Informasi Laporan</h5>
                <p>Perbarui laporan pekerjaan harian.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('pekerjaan-harian.update', $laporan) }}">
                @csrf
                @method('PUT')
                @include('pekerjaan-harian._form')
                <div class="form-actions no-divider">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('pekerjaan-harian.index') }}" class="btn-cancel btn-cancel-solid"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
