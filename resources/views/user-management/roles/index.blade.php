@extends('layouts.app')

@section('title', 'Master Role')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <x-page-header title="Master Role" />

    <div class="data-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="dtSearchInput" class="form-control" placeholder="Cari nama role...">
        </div>
        @can('roles.create')
        <a href="{{ route('user-management.roles.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
        @endcan
    </div>

    <div class="table-modern-wrap d-none d-md-block">
        <table id="rolesTable" class="table table-modern mb-0 w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Role</th>
                    <th>Pengguna</th>
                    <th>Permission</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    <tr data-deskripsi="{{ $role->description ?? 'Tidak ada deskripsi.' }}">
                        <td class="dt-control text-center"></td>
                        <td>
                            <div class="cell-main">
                                <div class="cell-avatar"><i class="bi bi-shield-check"></i></div>
                                <div class="cell-title">{{ $role->name }}</div>
                            </div>
                        </td>
                        <td><span class="chip"><i class="bi bi-people"></i> {{ $role->users_count }}</span></td>
                        <td><span class="chip"><i class="bi bi-key"></i> {{ $role->permissions_count }}</span></td>
                        <td class="text-end">
                            <div class="action-group">
                                @can('roles.edit')
                                <a href="{{ route('user-management.roles.edit', $role) }}" class="btn-icon-action edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('roles.delete')
                                <form action="{{ route('user-management.roles.destroy', $role) }}" method="POST" onsubmit="return confirm('Hapus role ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-icon-action delete" title="Hapus">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="generic-card-list d-md-none" id="rolesCardList">
        @forelse ($roles as $index => $role)
            <div class="generic-card">
                <div class="generic-card-header">
                    <span class="generic-card-number">{{ $index + 1 }}</span>
                    <div class="cell-main flex-grow-1">
                        <div class="cell-avatar"><i class="bi bi-shield-check"></i></div>
                        <div class="cell-title">{{ $role->name }}</div>
                    </div>
                </div>

                <div class="generic-card-grid">
                    <div class="generic-card-field">
                        <div class="generic-card-label">Pengguna</div>
                        <div class="generic-card-value"><span class="chip"><i class="bi bi-people"></i> {{ $role->users_count }}</span></div>
                    </div>
                    <div class="generic-card-field">
                        <div class="generic-card-label">Permission</div>
                        <div class="generic-card-value"><span class="chip"><i class="bi bi-key"></i> {{ $role->permissions_count }}</span></div>
                    </div>
                </div>

                <div class="generic-card-desc">{{ $role->description ?? 'Tidak ada deskripsi.' }}</div>

                <div class="generic-card-actions">
                    @can('roles.edit')
                    <a href="{{ route('user-management.roles.edit', $role) }}" class="btn-icon-action edit" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                    @can('roles.delete')
                    <form action="{{ route('user-management.roles.destroy', $role) }}" method="POST" onsubmit="return confirm('Hapus role ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-icon-action delete" title="Hapus">
                            <i class="bi bi-trash3"></i>
                        </button>
                    </form>
                    @endcan
                </div>
            </div>
        @empty
            <div class="empty-state py-4">
                <div class="empty-icon"><i class="bi bi-shield-check"></i></div>
                <h6>Belum ada data role</h6>
            </div>
        @endforelse
    </div>

    <style>
        .child-row-panel {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            padding: 0.85rem 1rem 0.85rem 2.75rem;
            background: var(--brand-100);
            border-radius: 10px;
            margin: 0.35rem 0.75rem 0.6rem;
        }

        .child-row-panel .child-row-item .label {
            font-size: 0.72rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--sc-text-muted);
            margin-bottom: 0.2rem;
        }

        .child-row-panel .child-row-item .value {
            font-weight: 600;
            color: var(--sc-text);
        }
    </style>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        function childRowContent(tr) {
            var data = $(tr).data();
            return (
                '<div class="child-row-panel">' +
                    '<div class="child-row-item">' +
                        '<div class="label">Deskripsi</div>' +
                        '<div class="value">' + data.deskripsi + '</div>' +
                    '</div>' +
                '</div>'
            );
        }

        $(function () {
            var table = $('#rolesTable').DataTable({
                ordering: false,
                pagingType: 'simple_numbers',
                layout: {
                    topStart: null,
                    topEnd: null,
                    bottomStart: 'info',
                    bottomEnd: 'paging',
                },
                columnDefs: [
                    {
                        targets: 0,
                        searchable: false,
                        className: 'dt-control text-center',
                        render: function (data, type, row, meta) {
                            return '<span class="dt-expand-cell">'
                                + '<i class="bi bi-caret-right-fill"></i>'
                                + '<span class="dt-row-num">' + (meta.row + 1) + '</span>'
                                + '</span>';
                        },
                    },
                    { targets: -1, searchable: false },
                ],
                language: {
                    search: '',
                    emptyTable: 'Belum ada data role',
                    zeroRecords: 'Tidak ada data yang cocok',
                    info: 'Menampilkan _START_-_END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    infoFiltered: '(disaring dari _MAX_ total data)',
                    paginate: {
                        previous: '<i class="bi bi-chevron-left"></i>',
                        next: '<i class="bi bi-chevron-right"></i>',
                    },
                },
            });

            $('#dtSearchInput').on('keyup', function () {
                table.search(this.value).draw();
            });

            $('#rolesTable tbody').on('click', 'td.dt-control', function () {
                var tr = $(this).closest('tr');
                var row = table.row(tr);

                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    row.child(childRowContent(tr.get(0))).show();
                    tr.addClass('shown');
                }
            });
        });
    </script>
@endpush
