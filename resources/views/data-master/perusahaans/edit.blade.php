@extends('layouts.app')

@section('title', 'Edit Perusahaan')

@section('content')
    <a href="{{ route('data-master.perusahaans.index') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="page-card">
        <div class="form-page-header">
            <div class="icon-box"><i class="bi bi-building-gear"></i></div>
            <div>
                <h5>Edit Perusahaan</h5>
                <p>Perbarui data perusahaan.</p>
            </div>
        </div>
        <div class="p-4">
            <form method="POST" action="{{ route('data-master.perusahaans.update', $perusahaan) }}">
                @csrf
                @method('PUT')
                @include('data-master.perusahaans._form')
                <div class="form-actions">
                    <button type="submit" class="btn-save"><i class="bi bi-check-lg"></i> Simpan</button>
                    <a href="{{ route('data-master.perusahaans.index') }}" class="btn-cancel"><i class="bi bi-x-lg"></i> Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
