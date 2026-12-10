@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
    <a href="{{ route('user-management.users.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="page-card">
        <div class="form-page-header">
            <div class="icon-box"><i class="bi bi-person-gear"></i></div>
            <div>
                <h5>Edit Pengguna</h5>
                <p>Perbarui data pengguna.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('user-management.users.update', $user) }}">
                @csrf
                @method('PUT')
                @include('user-management.users._form')
                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('user-management.users.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
