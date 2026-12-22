@extends('layouts.app')

@section('title', 'Tambah Permission')
@section('inline_header', 'yes')

@section('content')
    <x-page-header title="Tambah Permission">
        <x-slot:actions>
            <a href="{{ route('user-management.permissions.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="page-card">
        <div class="form-page-header no-divider">
            <div class="icon-box"><i class="bi bi-key"></i></div>
            <div>
                <h5>Informasi Permission</h5>
                <p>Buat permission baru.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('user-management.permissions.store') }}">
                @csrf
                @include('user-management.permissions._form')
                <div class="form-actions no-divider">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('user-management.permissions.index') }}" class="btn-cancel btn-cancel-solid"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
