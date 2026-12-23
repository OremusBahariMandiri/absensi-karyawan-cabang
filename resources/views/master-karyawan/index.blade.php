@extends('layouts.app')

@section('title', 'Master Karyawan')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <x-page-header title="Master Karyawan" />

    <div class="data-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="dtSearchInput" class="form-control" placeholder="Cari nama atau NRK...">
        </div>
    </div>

    <div class="alert alert-light border d-flex align-items-start gap-2 mb-3" style="background: var(--brand-100); border-color: var(--brand-200) !important;">
        <i class="bi bi-info-circle mt-1" style="color: var(--brand-700);"></i>
        <div class="small text-muted">
            Daftar ini otomatis diambil dari Master Pengguna dengan role <strong>Karyawan</strong> dan status <strong>Aktif</strong>.
            Penambahan atau penghapusan data harus dilakukan melalui menu <strong>User Management</strong>.
            Di sini Anda hanya bisa mengatur lokasi kerja, jam kerja, dan status lokasi fleksibel.
        </div>
    </div>

    <div class="table-modern-wrap d-none d-md-block">
        <table id="karyawanTable" class="table table-modern mb-0 w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Karyawan</th>
                    <th>Fleksibel</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($karyawan as $item)
                    <tr data-perusahaan="{{ $item->perusahaan->nama_perusahaan ?? '-' }}"
                        data-lokasi="{{ $item->lokasiKerja->nama_lokasi ?? '-' }}"
                        data-jamkerja="{{ $item->jamKerja->nama_jam_kerja ?? '-' }}">
                        <td class="dt-control text-center"></td>
                        <td>
                            <div class="cell-main">
                                <div class="cell-avatar">{{ strtoupper(substr($item->nama_karyawan, 0, 1)) }}</div>
                                <div>
                                    <div class="cell-title">{{ $item->nama_karyawan }}</div>
                                    <div class="cell-subtitle">NRK {{ $item->nrk }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if ($item->lokasi_kerja_fleksibel)
                                <span class="badge-status is-aktif">Ya</span>
                            @else
                                <span class="badge-status is-nonaktif">Tidak</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                @can('master-karyawan.edit')
                                <a href="{{ route('master-karyawan.edit', $item) }}" class="btn-icon-action edit" title="Atur Lokasi &amp; Jam Kerja">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="generic-card-list d-md-none" id="karyawanCardList">
        @forelse ($karyawan as $index => $item)
            <div class="generic-card"
                 data-nama="{{ strtolower($item->nama_karyawan) }}"
                 data-nrk="{{ strtolower($item->nrk) }}">
                <div class="generic-card-header">
                    <span class="generic-card-number">{{ $index + 1 }}</span>
                    <div class="cell-main flex-grow-1">
                        <div class="cell-avatar">{{ strtoupper(substr($item->nama_karyawan, 0, 1)) }}</div>
                        <div>
                            <div class="cell-title">{{ $item->nama_karyawan }}</div>
                            <div class="cell-subtitle">NRK {{ $item->nrk }}</div>
                        </div>
                    </div>
                    @if ($item->lokasi_kerja_fleksibel)
                        <span class="badge-status is-aktif">Ya</span>
                    @else
                        <span class="badge-status is-nonaktif">Tidak</span>
                    @endif
                </div>
                <div class="generic-card-grid">
                    <div class="generic-card-field">
                        <div class="generic-card-label">Perusahaan</div>
                        <div class="generic-card-value">{{ $item->perusahaan->nama_perusahaan ?? '-' }}</div>
                    </div>
                    <div class="generic-card-field">
                        <div class="generic-card-label">Lokasi Kerja</div>
                        <div class="generic-card-value">{{ $item->lokasiKerja->nama_lokasi ?? '-' }}</div>
                    </div>
                    <div class="generic-card-field">
                        <div class="generic-card-label">Jam Kerja</div>
                        <div class="generic-card-value">{{ $item->jamKerja->nama_jam_kerja ?? '-' }}</div>
                    </div>
                </div>
                <div class="generic-card-actions">
                    @can('master-karyawan.edit')
                    <a href="{{ route('master-karyawan.edit', $item) }}" class="btn-icon-action edit" title="Atur Lokasi &amp; Jam Kerja">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                </div>
            </div>
        @empty
            <div class="generic-card-empty">Belum ada data karyawan</div>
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
                        '<div class="label">Perusahaan</div>' +
                        '<div class="value">' + data.perusahaan + '</div>' +
                    '</div>' +
                    '<div class="child-row-item">' +
                        '<div class="label">Lokasi Kerja</div>' +
                        '<div class="value">' + data.lokasi + '</div>' +
                    '</div>' +
                    '<div class="child-row-item">' +
                        '<div class="label">Jam Kerja</div>' +
                        '<div class="value">' + data.jamkerja + '</div>' +
                    '</div>' +
                '</div>'
            );
        }

        $(function () {
            var table = $('#karyawanTable').DataTable({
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
                    emptyTable: 'Belum ada data karyawan',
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

            function filterKartuMobileKaryawan() {
                var keyword = ($('#dtSearchInput').val() || '').toLowerCase();
                $('#karyawanCardList .generic-card').each(function () {
                    var d = $(this).data();
                    var cocok = !keyword
                        || (d.nama + '').indexOf(keyword) !== -1
                        || (d.nrk + '').indexOf(keyword) !== -1;
                    $(this).toggleClass('d-none', !cocok);
                });
            }

            $('#dtSearchInput').on('keyup', function () {
                table.search(this.value).draw();
                filterKartuMobileKaryawan();
            });

            $('#karyawanTable tbody').on('click', 'td.dt-control', function () {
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
