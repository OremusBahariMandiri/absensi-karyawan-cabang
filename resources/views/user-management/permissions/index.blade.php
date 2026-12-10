@extends('layouts.app')

@section('title', 'Master Permission')

@section('content')
    <div class="data-toolbar">
        <div class="search-box"></div>
        <a href="{{ route('user-management.permissions.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Permission
        </a>
    </div>

    <div class="table-modern-wrap">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Permission</th>
                        <th>Deskripsi</th>
                        <th>Dipakai di Role</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($permissions as $permission)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <div class="cell-avatar"><i class="bi bi-key"></i></div>
                                    <div class="cell-title">{{ $permission->name }}</div>
                                </div>
                            </td>
                            <td>{{ $permission->description ?? '-' }}</td>
                            <td><span class="chip"><i class="bi bi-shield-check"></i> {{ $permission->roles_count }}</span></td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('user-management.permissions.edit', $permission) }}" class="btn-icon-action edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('user-management.permissions.destroy', $permission) }}" method="POST" onsubmit="return confirm('Hapus permission ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon-action delete" title="Hapus">
                                            <i class="bi bi-trash3"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-key"></i></div>
                                    <h6>Belum ada data permission</h6>
                                    <p>Klik "Tambah Permission" untuk menambahkan data pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($permissions->hasPages())
            <div class="table-footer">
                <span class="result-info">Menampilkan {{ $permissions->firstItem() }}-{{ $permissions->lastItem() }} dari {{ $permissions->total() }} data</span>
                {{ $permissions->links() }}
            </div>
        @endif
    </div>
@endsection
