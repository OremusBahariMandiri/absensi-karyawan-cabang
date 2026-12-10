@extends('layouts.app')

@section('title', 'Edit Permission')

@section('content')
    <a href="{{ route('user-management.permissions.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="page-card">
        <div class="form-page-header">
            <div class="icon-box"><i class="bi bi-key-fill"></i></div>
            <div>
                <h5>Edit Permission</h5>
                <p>Perbarui data permission.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('user-management.permissions.update', $permission) }}">
                @csrf
                @method('PUT')
                @include('user-management.permissions._form')
                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('user-management.permissions.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
