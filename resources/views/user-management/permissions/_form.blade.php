@php $permission = $permission ?? null; @endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Nama Permission</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $permission->name ?? '') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Deskripsi</label>
        <input type="text" name="description" class="form-control" value="{{ old('description', $permission->description ?? '') }}">
    </div>
</div>
