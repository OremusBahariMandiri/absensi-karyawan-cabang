@extends('layouts.app')

@section('title', 'Edit Role')
@section('inline_header', 'yes')

@section('content')
    <x-page-header title="Edit Role">
        <x-slot:actions>
            <a href="{{ route('user-management.roles.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </x-slot:actions>
    </x-page-header>

    <div class="page-card">
        <div class="form-page-header no-divider">
            <div class="icon-box"><i class="bi bi-shield-check"></i></div>
            <div>
                <h5>Informasi Role</h5>
                <p>Perbarui role dan permission-nya.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('user-management.roles.update', $role) }}">
                @csrf
                @method('PUT')
                @include('user-management.roles._form')
                <div class="form-actions no-divider">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('user-management.roles.index') }}" class="btn-cancel btn-cancel-solid"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
