@extends('layouts.app')

@section('title', 'Edit Jam Kerja')
@section('inline_header', 'yes')

@section('content')
    <x-page-header title="Edit Jam Kerja">
        <x-slot:actions>
            <a href="{{ route('data-master.jam-kerja.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="page-card">
        <div class="form-page-header no-divider">
            <div class="icon-box"><i class="bi bi-clock-history"></i></div>
            <div>
                <h5>Informasi Jam Kerja</h5>
                <p>Perbarui jadwal jam kerja.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('data-master.jam-kerja.update', $jamKerja) }}">
                @csrf
                @method('PUT')
                @include('data-master.jam-kerja._form')
                <div class="form-actions no-divider">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('data-master.jam-kerja.index') }}" class="btn-cancel btn-cancel-solid"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
