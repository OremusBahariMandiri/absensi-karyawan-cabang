@extends('layouts.app')

@section('title', 'Pekerjaan Harian')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <x-page-header title="Laporan Pekerjaan Harian" />

    @if (session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    <div class="data-toolbar">
        <div class="d-flex align-items-center gap-3 flex-wrap" style="flex: 1;">
            <div class="search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="dtSearchInput" class="form-control" placeholder="Cari judul pekerjaan...">
            </div>
            <div class="d-flex align-items-center gap-2">
                <input type="date" id="filterTanggalLaporan" class="form-control" style="width: auto; min-width: 250px;">
                <button type="button" id="btnResetFilterTanggalLaporan" class="btn-icon-action view" title="Reset filter tanggal">
                    <i class="bi bi-arrow-clockwise"></i>
                </button>
            </div>
        </div>
        @can('pekerjaan-harian.create')
        @if ($absensiHariIni && $absensiHariIni->sudahCheckin())
            <a href="{{ route('pekerjaan-harian.create') }}" class="btn-add">
                <i class="bi bi-plus-lg"></i> Tambah
            </a>
        @else
            <span class="chip" style="background: var(--brand-200); color: var(--brand-900);">
                <i class="bi bi-info-circle"></i> Check-in absensi dahulu untuk membuat laporan
            </span>
        @endif
        @endcan
    </div>

    <div class="table-modern-wrap d-none d-md-block">
        <table id="laporanTable" class="table table-modern mb-0 w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Tanggal</th>
                    <th>Judul Pekerjaan</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporan as $item)
                    <tr data-deskripsi="{{ $item->deskripsi_pekerjaan }}" data-tanggal-raw="{{ $item->tanggal->format('Y-m-d') }}">
                        <td class="dt-control text-center"></td>
                        <td class="cell-title">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                        <td>
                            <div class="cell-main">
                                <div class="cell-avatar"><i class="bi bi-journal-text"></i></div>
                                <div class="cell-title">{{ $item->judul_pekerjaan }}</div>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="action-group">
                                @can('pekerjaan-harian.edit')
                                <a href="{{ route('pekerjaan-harian.edit', $item) }}" class="btn-icon-action edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('pekerjaan-harian.delete')
                                <form action="{{ route('pekerjaan-harian.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus laporan pekerjaan ini?');">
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

    <div class="laporan-card-list d-md-none" id="laporanCardList">
        @forelse ($laporan as $index => $item)
            <div class="laporan-card" data-tanggal-raw="{{ $item->tanggal->format('Y-m-d') }}">
                <div class="laporan-card-header">
                    <span class="laporan-card-number">{{ $index + 1 }}</span>
                    <div class="laporan-card-heading">
                        <div class="laporan-card-title">
                            <i class="bi bi-journal-text"></i> {{ $item->judul_pekerjaan }}
                        </div>
                        <div class="laporan-card-date">
                            <i class="bi bi-calendar3"></i> {{ $item->tanggal->translatedFormat('d M Y') }}
                        </div>
                    </div>
                </div>
                <div class="laporan-card-desc">{{ $item->deskripsi_pekerjaan }}</div>
                <div class="laporan-card-actions">
                    @can('pekerjaan-harian.edit')
                    <a href="{{ route('pekerjaan-harian.edit', $item) }}" class="btn-icon-action edit" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                    @can('pekerjaan-harian.delete')
                    <form action="{{ route('pekerjaan-harian.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus laporan pekerjaan ini?');">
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
                <div class="empty-icon"><i class="bi bi-journal-text"></i></div>
                <h6>Belum ada laporan pekerjaan</h6>
                <p>Laporan akan muncul di sini setelah Anda menambahkannya.</p>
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

        .child-row-panel .child-row-item {
            flex: 1 1 100%;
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
            white-space: pre-line;
        }

        .laporan-card-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            padding: 1rem;
            background: var(--surface-card);
            border-radius: 18px;
            border: 1px solid var(--brand-200);
        }

        .laporan-card {
            border: 1px solid var(--brand-200);
            background: var(--sc-bg-hover);
            border-radius: 14px;
            padding: 0.9rem 1rem;
        }

        .laporan-card-header {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 0.65rem;
        }

        .laporan-card-number {
            flex-shrink: 0;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.8rem;
            background: var(--brand-700);
            color: #fff;
        }

        .laporan-card-title {
            font-weight: 700;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .laporan-card-date {
            font-size: 0.78rem;
            color: var(--sc-text-muted);
            display: flex;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.2rem;
        }

        .laporan-card-desc {
            font-size: 0.85rem;
            color: var(--sc-text-muted);
            padding-top: 0.65rem;
            margin-top: 0.65rem;
            border-top: 1px solid var(--brand-200);
            white-space: pre-line;
        }

        .laporan-card-actions {
            display: flex;
            justify-content: flex-end;
            gap: 0.5rem;
            margin-top: 0.75rem;
        }
    </style>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        function childRowContentLaporan(tr) {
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
            var filterTanggal = '';

            $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
                if (settings.nTable.id !== 'laporanTable' || !filterTanggal) {
                    return true;
                }
                var tr = settings.aoData[dataIndex].nTr;
                return $(tr).data('tanggalRaw') === filterTanggal;
            });

            var table = $('#laporanTable').DataTable({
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
                    emptyTable: 'Belum ada laporan pekerjaan',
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

            $('#laporanTable tbody').on('click', 'td.dt-control', function () {
                var tr = $(this).closest('tr');
                var row = table.row(tr);

                if (row.child.isShown()) {
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    row.child(childRowContentLaporan(tr.get(0))).show();
                    tr.addClass('shown');
                }
            });

            function filterKartuMobileLaporan() {
                $('#laporanCardList > .laporan-card').each(function () {
                    var cocok = !filterTanggal || $(this).data('tanggalRaw') === filterTanggal;
                    $(this).toggleClass('d-none', !cocok);
                });
            }

            $('#filterTanggalLaporan').on('change', function () {
                filterTanggal = this.value;
                table.draw();
                filterKartuMobileLaporan();
            });

            $('#btnResetFilterTanggalLaporan').on('click', function () {
                filterTanggal = '';
                $('#filterTanggalLaporan').val('');
                table.draw();
                filterKartuMobileLaporan();
            });
        });
    </script>
@endpush
