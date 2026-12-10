@extends('layouts.app')

@section('title', 'Master Role')

@section('content')
    <div class="data-toolbar">
        <div class="search-box"></div>
        <a href="{{ route('user-management.roles.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah Role
        </a>
    </div>

    <div class="table-modern-wrap">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Deskripsi</th>
                        <th>Pengguna</th>
                        <th>Permission</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <div class="cell-avatar"><i class="bi bi-shield-check"></i></div>
                                    <div class="cell-title">{{ $role->name }}</div>
                                </div>
                            </td>
                            <td>{{ $role->description ?? '-' }}</td>
                            <td><span class="chip"><i class="bi bi-people"></i> {{ $role->users_count }}</span></td>
                            <td><span class="chip"><i class="bi bi-key"></i> {{ $role->permissions_count }}</span></td>
                            <td class="text-end">
                                <div class="action-group">
                                    <a href="{{ route('user-management.roles.edit', $role) }}" class="btn-icon-action edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('user-management.roles.destroy', $role) }}" method="POST" onsubmit="return confirm('Hapus role ini?');">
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
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-icon"><i class="bi bi-shield-x"></i></div>
                                    <h6>Belum ada data role</h6>
                                    <p>Klik "Tambah Role" untuk menambahkan data pertama.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($roles->hasPages())
            <div class="table-footer">
                <span class="result-info">Menampilkan {{ $roles->firstItem() }}-{{ $roles->lastItem() }} dari {{ $roles->total() }} data</span>
                {{ $roles->links() }}
            </div>
        @endif
    </div>
@endsection
