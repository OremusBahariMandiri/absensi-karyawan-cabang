@extends('layouts.app')

@section('title', 'Master Jam Kerja')
@section('inline_header', 'yes')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <x-page-header title="Master Jam Kerja" />

    <div class="data-toolbar">
        <div class="search-box">
            <i class="bi bi-search"></i>
            <input type="text" id="dtSearchInput" class="form-control" placeholder="Cari nama jam kerja...">
        </div>
        @can('jam-kerja.create')
        <a href="{{ route('data-master.jam-kerja.create') }}" class="btn-add">
            <i class="bi bi-plus-lg"></i> Tambah
        </a>
        @endcan
    </div>

    <div class="table-modern-wrap d-none d-md-block">
        <table id="jamKerjaTable" class="table table-modern mb-0 w-100">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Jam Kerja</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Pulang</th>
                    <th>Durasi</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($jamKerja as $jam)
                    <tr>
                        <td class="text-center"></td>
                        <td>
                            <div class="cell-main">
                                <div class="cell-avatar"><i class="bi bi-clock"></i></div>
                                <div class="cell-title">{{ $jam->nama_jam_kerja }}</div>
                            </div>
                        </td>
                        <td><span class="chip"><i class="bi bi-box-arrow-in-right"></i> {{ $jam->waktu_mulai }}</span></td>
                        <td><span class="chip"><i class="bi bi-box-arrow-right"></i> {{ $jam->waktu_pulang }}</span></td>
                        <td>{{ $jam->waktu_mulai->diff($jam->waktu_pulang)->format('%H jam %I menit') }}</td>
                        <td class="text-end">
                            <div class="action-group">
                                @can('jam-kerja.edit')
                                <a href="{{ route('data-master.jam-kerja.edit', $jam) }}" class="btn-icon-action edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endcan
                                @can('jam-kerja.delete')
                                <form action="{{ route('data-master.jam-kerja.destroy', $jam) }}" method="POST" onsubmit="return confirm('Hapus jam kerja ini?');">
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

    <div class="generic-card-list d-md-none" id="jamKerjaCardList">
        @forelse ($jamKerja as $index => $jam)
            <div class="generic-card" data-nama="{{ strtolower($jam->nama_jam_kerja) }}">
                <div class="generic-card-header">
                    <div class="d-flex align-items-center gap-2">
                        <span class="generic-card-number">{{ $index + 1 }}</span>
                        <span class="generic-card-title"><i class="bi bi-clock"></i> {{ $jam->nama_jam_kerja }}</span>
                    </div>
                </div>
                <div class="generic-card-grid">
                    <div class="generic-card-field">
                        <div class="generic-card-label">Waktu Mulai</div>
                        <div class="generic-card-value"><span class="chip"><i class="bi bi-box-arrow-in-right"></i> {{ $jam->waktu_mulai }}</span></div>
                    </div>
                    <div class="generic-card-field">
                        <div class="generic-card-label">Waktu Pulang</div>
                        <div class="generic-card-value"><span class="chip"><i class="bi bi-box-arrow-right"></i> {{ $jam->waktu_pulang }}</span></div>
                    </div>
                    <div class="generic-card-field">
                        <div class="generic-card-label">Durasi</div>
                        <div class="generic-card-value">{{ $jam->waktu_mulai->diff($jam->waktu_pulang)->format('%H jam %I menit') }}</div>
                    </div>
                </div>
                <div class="generic-card-actions">
                    @can('jam-kerja.edit')
                    <a href="{{ route('data-master.jam-kerja.edit', $jam) }}" class="btn-icon-action edit" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    @endcan
                    @can('jam-kerja.delete')
                    <form action="{{ route('data-master.jam-kerja.destroy', $jam) }}" method="POST" onsubmit="return confirm('Hapus jam kerja ini?');">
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
            <div class="generic-card-empty">Belum ada data jam kerja</div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function () {
            var table = $('#jamKerjaTable').DataTable({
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
                        className: 'dt-row-num text-center',
                        render: function (data, type, row, meta) {
                            return meta.row + 1;
                        },
                    },
                    { targets: -1, searchable: false },
                ],
                language: {
                    search: '',
                    emptyTable: 'Belum ada data jam kerja',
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

            function filterKartuMobileJamKerja() {
                var keyword = ($('#dtSearchInput').val() || '').toLowerCase();
                $('#jamKerjaCardList .generic-card').each(function () {
                    var cocok = !keyword || ($(this).data('nama') + '').indexOf(keyword) !== -1;
                    $(this).toggleClass('d-none', !cocok);
                });
            }

            $('#dtSearchInput').on('keyup', function () {
                table.search(this.value).draw();
                filterKartuMobileJamKerja();
            });
        });
    </script>
@endpush
