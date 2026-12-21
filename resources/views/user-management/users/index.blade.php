@extends('layouts.app')

@section('title', 'Master Pengguna')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <x-page-header title="Master Pengguna" />

    <div class="data-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="dtSearchInput" class="form-control" placeholder="Cari nama, NRK, atau email...">
        </div>
        <a href="{{ route('user-management.users.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
    </div>

    <div class="table-modern-wrap">
        <table id="usersTable" class="table table-modern mb-0 w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Pengguna</th>
                    <th>NRK</th>
                    <th>Departemen / Jabatan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr data-role="{{ $user->role->name ?? 'Tanpa role' }}"
                        data-perusahaan="{{ $user->perusahaan->nama_perusahaan ?? '-' }}"
                        data-lokasi="{{ $user->lokasiKerja->nama_lokasi ?? '-' }}">
                        <td class="dt-control text-center"></td>
                        <td>
                            <div class="cell-main">
                                <div class="cell-avatar">{{ strtoupper(substr($user->nama_karyawan, 0, 1)) }}</div>
                                <div>
                                    <div class="cell-title">{{ $user->nama_karyawan }}</div>
                                    <div class="cell-subtitle">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $user->nrk }}</td>
                        <td>
                            <div>{{ $user->departemen ?? '-' }}</div>
                            <div class="cell-subtitle">{{ $user->jabatan ?? '-' }}</div>
                        </td>
                        <td>
                            @if ($user->status === 'aktif')
                                <span class="badge-status is-aktif">Aktif</span>
                            @else
                                <span class="badge-status is-nonaktif">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                <a href="{{ route('user-management.users.edit', $user) }}" class="btn-icon-action edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('user-management.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?');">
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
                @endforelse
            </tbody>
        </table>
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
                        '<div class="label">Role</div>' +
                        '<div class="value"><span class="chip"><i class="bi bi-shield-check"></i> ' + data.role + '</span></div>' +
                    '</div>' +
                    '<div class="child-row-item">' +
                        '<div class="label">Perusahaan / Lokasi Kerja</div>' +
                        '<div class="value">' + data.perusahaan + ' &middot; ' + data.lokasi + '</div>' +
                    '</div>' +
                '</div>'
            );
        }

        $(function () {
            var table = $('#usersTable').DataTable({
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
                    emptyTable: 'Belum ada data pengguna',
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

            $('#usersTable tbody').on('click', 'td.dt-control', function () {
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
