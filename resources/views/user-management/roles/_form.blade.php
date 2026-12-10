@php
    $role = $role ?? null;
    $selectedPermissions = old('permissions', $role?->permissions->pluck('id')->toArray() ?? []);
@endphp

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <label class="form-label">Nama Role</label>
        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role->name ?? '') }}" required>
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Deskripsi</label>
        <input type="text" name="description" class="form-control" value="{{ old('description', $role->description ?? '') }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Permission</label>
    <div class="row">
        @foreach ($permissions as $permission)
            <div class="col-md-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}" id="perm{{ $permission->id }}"
                        {{ in_array($permission->id, $selectedPermissions) ? 'checked' : '' }}>
                    <label class="form-check-label" for="perm{{ $permission->id }}">{{ $permission->name }}</label>
                </div>
            </div>
        @endforeach
    </div>
</div>
