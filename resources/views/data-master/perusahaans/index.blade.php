@extends('layouts.app')

@section('title', 'Master Perusahaan')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <x-page-header title="Master Perusahaan" />

    <div class="data-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="dtSearchInput" class="form-control" placeholder="Cari nama perusahaan...">
        </div>
        @can('perusahaans.create')
        <a href="{{ route('data-master.perusahaans.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
        @endcan
    </div>

    <div class="table-modern-wrap d-none d-md-block">
        <table id="perusahaansTable" class="table table-modern mb-0 w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Perusahaan</th>
                    <th>Lokasi Kerja</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($perusahaans as $perusahaan)
                    <tr data-keterangan="{{ $perusahaan->keterangan ?? 'Tidak ada keterangan.' }}">
                        <td class="dt-control text-center"></td>
                        <td>
                            <div class="cell-main">
                                <div class="cell-avatar"><i class="bi bi-building"></i></div>
                                <div>
                                    <div class="cell-title">{{ $perusahaan->nama_perusahaan }}</div>
                                    <div class="cell-subtitle">{{ $perusahaan->singkatan ?? '-' }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="chip"><i class="bi bi-geo-alt"></i> {{ $perusahaan->lokasi_kerja_count }}</span></td>
                        <td>
                            @if ($perusahaan->status === 'aktif')
                                <span class="badge-status is-aktif">Aktif</span>
                            @else
                                <span class="badge-status is-nonaktif">Tidak Aktif</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                @can('perusahaans.edit')
                                <a href="{{ route('data-master.perusahaans.edit', $perusahaan) }}" class="btn-icon-action edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('perusahaans.delete')
                                <form action="{{ route('data-master.perusahaans.destroy', $perusahaan) }}" method="POST" onsubmit="return confirm('Hapus perusahaan ini?');">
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

    <div class="generic-card-list d-md-none" id="perusahaansCardList">
        @forelse ($perusahaans as $index => $perusahaan)
            <div class="generic-card"
                 data-nama="{{ strtolower($perusahaan->nama_perusahaan) }}"
                 data-status="{{ $perusahaan->status }}">
                <div class="generic-card-header">
                    <span class="generic-card-number">{{ $index + 1 }}</span>
                    <div class="flex-grow-1">
                        <span class="generic-card-title">
                            <i class="bi bi-building"></i> {{ $perusahaan->nama_perusahaan }}
                            @if ($perusahaan->singkatan)
                                <span class="text-muted fw-normal">({{ $perusahaan->singkatan }})</span>
                            @endif
                        </span>
                    </div>
                    @if ($perusahaan->status === 'aktif')
                        <span class="badge-status is-aktif">Aktif</span>
                    @else
                        <span class="badge-status is-nonaktif">Tidak Aktif</span>
                    @endif
                </div>
                <div class="generic-card-grid">
                    <div class="generic-card-field">
                        <div class="generic-card-label">Lokasi Kerja</div>
                        <div class="generic-card-value"><span class="chip"><i class="bi bi-geo-alt"></i> {{ $perusahaan->lokasi_kerja_count }}</span></div>
                    </div>
                </div>
                <div class="generic-card-desc">{{ $perusahaan->keterangan ?? 'Tidak ada keterangan.' }}</div>
                <div class="generic-card-actions">
                    @can('perusahaans.edit')
                    <a href="{{ route('data-master.perusahaans.edit', $perusahaan) }}" class="btn-icon-action edit" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                    @can('perusahaans.delete')
                    <form action="{{ route('data-master.perusahaans.destroy', $perusahaan) }}" method="POST" onsubmit="return confirm('Hapus perusahaan ini?');">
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
            <div class="generic-card-empty">Belum ada data perusahaan</div>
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
                        '<div class="label">Keterangan</div>' +
                        '<div class="value">' + data.keterangan + '</div>' +
                    '</div>' +
                '</div>'
            );
        }

        $(function () {
            var table = $('#perusahaansTable').DataTable({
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
                    emptyTable: 'Belum ada data perusahaan',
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

            function filterKartuMobilePerusahaan() {
                var keyword = ($('#dtSearchInput').val() || '').toLowerCase();
                $('#perusahaansCardList .generic-card').each(function () {
                    var d = $(this).data();
                    var cocok = !keyword || (d.nama + '').indexOf(keyword) !== -1;
                    $(this).toggleClass('d-none', !cocok);
                });
            }

            $('#dtSearchInput').on('keyup', function () {
                table.search(this.value).draw();
                filterKartuMobilePerusahaan();
            });

            $('#perusahaansTable tbody').on('click', 'td.dt-control', function () {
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
