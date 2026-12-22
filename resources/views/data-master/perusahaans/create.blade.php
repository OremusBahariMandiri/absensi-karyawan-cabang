@extends('layouts.app')

@section('title', 'Tambah Perusahaan')
@section('inline_header', 'yes')

@section('content')
    <x-page-header title="Tambah Perusahaan">
        <x-slot:actions>
            <a href="{{ route('data-master.perusahaans.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="page-card">
        <div class="form-page-header no-divider">
            <div class="icon-box"><i class="bi bi-building-add"></i></div>
            <div>
                <h5>Informasi Perusahaan</h5>
                <p>Tambahkan data perusahaan baru.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('data-master.perusahaans.store') }}">
                @csrf
                @include('data-master.perusahaans._form')
                <div class="form-actions no-divider">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('data-master.perusahaans.index') }}" class="btn-cancel btn-cancel-solid"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
