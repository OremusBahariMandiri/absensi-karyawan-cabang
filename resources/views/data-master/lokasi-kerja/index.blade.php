@extends('layouts.app')

@section('title', 'Master Lokasi Kerja')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <x-page-header title="Master Lokasi Kerja" />

    <div class="data-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="dtSearchInput" class="form-control" placeholder="Cari nama lokasi...">
        </div>
        @can('lokasi-kerja.create')
        <a href="{{ route('data-master.lokasi-kerja.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
        @endcan
    </div>

    <div class="table-modern-wrap d-none d-md-block">
        <table id="lokasiTable" class="table table-modern mb-0 w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Lokasi Kerja</th>
                    <th>Perusahaan</th>
                    <th>Radius Absensi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lokasiKerja as $lokasi)
                    <tr data-alamat="{{ $lokasi->alamat ?? 'Tidak ada alamat.' }}"
                        data-zona="{{ $lokasi->labelZonaWaktu() }}">
                        <td class="dt-control text-center"></td>
                        <td>
                            <div class="cell-main">
                                <div class="cell-avatar"><i class="bi bi-geo-alt"></i></div>
                                <div class="cell-title">{{ $lokasi->nama_lokasi }}</div>
                            </div>
                        </td>
                        <td>{{ $lokasi->perusahaan->nama_perusahaan ?? '-' }}</td>
                        <td><span class="chip"><i class="bi bi-reception-4"></i> {{ $lokasi->radius_meter }} meter</span></td>
                        <td class="text-end">
                            <div class="action-group">
                                @can('lokasi-kerja.edit')
                                <a href="{{ route('data-master.lokasi-kerja.edit', $lokasi) }}" class="btn-icon-action edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('lokasi-kerja.delete')
                                <form action="{{ route('data-master.lokasi-kerja.destroy', $lokasi) }}" method="POST" onsubmit="return confirm('Hapus lokasi kerja ini?');">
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

    <div class="generic-card-list d-md-none" id="lokasiCardList">
        @forelse ($lokasiKerja as $index => $lokasi)
            <div class="generic-card"
                 data-nama="{{ strtolower($lokasi->nama_lokasi) }}"
                 data-perusahaan="{{ strtolower($lokasi->perusahaan->nama_perusahaan ?? '') }}">
                <div class="generic-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="generic-card-number">{{ $index + 1 }}</span>
                        <span class="generic-card-title"><i class="bi bi-geo-alt"></i> {{ $lokasi->nama_lokasi }}</span>
                    </div>
                </div>
                <div class="generic-card-grid">
                    <div class="generic-card-field">
                        <div class="generic-card-label">Perusahaan</div>
                        <div class="generic-card-value">{{ $lokasi->perusahaan->nama_perusahaan ?? '-' }}</div>
                    </div>
                    <div class="generic-card-field">
                        <div class="generic-card-label">Radius Absensi</div>
                        <div class="generic-card-value"><span class="chip"><i class="bi bi-reception-4"></i> {{ $lokasi->radius_meter }} meter</span></div>
                    </div>
                    <div class="generic-card-field">
                        <div class="generic-card-label">Zona Waktu</div>
                        <div class="generic-card-value">{{ $lokasi->labelZonaWaktu() }}</div>
                    </div>
                </div>
                <div class="generic-card-desc">{{ $lokasi->alamat ?? 'Tidak ada alamat.' }}</div>
                <div class="generic-card-actions">
                    @can('lokasi-kerja.edit')
                    <a href="{{ route('data-master.lokasi-kerja.edit', $lokasi) }}" class="btn-icon-action edit" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                    @can('lokasi-kerja.delete')
                    <form action="{{ route('data-master.lokasi-kerja.destroy', $lokasi) }}" method="POST" onsubmit="return confirm('Hapus lokasi kerja ini?');">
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
            <div class="generic-card-empty">Belum ada data lokasi kerja</div>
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
                        '<div class="label">Alamat</div>' +
                        '<div class="value">' + data.alamat + '</div>' +
                    '</div>' +
                    '<div class="child-row-item">' +
                        '<div class="label">Zona Waktu</div>' +
                        '<div class="value">' + data.zona + '</div>' +
                    '</div>' +
                '</div>'
            );
        }

        $(function () {
            var table = $('#lokasiTable').DataTable({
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
                    emptyTable: 'Belum ada data lokasi kerja',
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

            function filterKartuMobileLokasi() {
                var keyword = ($('#dtSearchInput').val() || '').toLowerCase();
                $('#lokasiCardList .generic-card').each(function () {
                    var d = $(this).data();
                    var cocok = !keyword
                        || (d.nama + '').indexOf(keyword) !== -1
                        || (d.perusahaan + '').indexOf(keyword) !== -1;
                    $(this).toggleClass('d-none', !cocok);
                });
            }

            $('#dtSearchInput').on('keyup', function () {
                table.search(this.value).draw();
                filterKartuMobileLokasi();
            });

            $('#lokasiTable tbody').on('click', 'td.dt-control', function () {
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
