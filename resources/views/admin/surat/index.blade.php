@extends('adminlte::page')

@section('title', 'Manajemen Surat Keluar')

@section('content_header')
    <h1>Manajemen Surat</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline card-dark">
        <div class="card-header">
            <h3 class="card-title">Data Arsip Surat</h3>
            <div class="float-right">
                <button onclick="window.print()" class="btn btn-secondary mr-2">
                   Cetak Laporan
                </button>

                <button class="btn btn-success" data-toggle="modal" data-target="#modalTambahSurat">
                     Tambah Surat Baru
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="row mb-4 row-filter">
                <div class="col-md-6">
                    <form action="" method="GET" class="input-group">
                        <input type="text" name="cari" class="form-control" placeholder="Cari nomor atau perihal surat..." value="{{ request('cari') }}">
                        <div class="input-group-append">
                            <button class="btn btn-dark" type="submit">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if(request('cari'))
                                <a href="{{ route('surat.index') }}" class="btn btn-warning">Reset</a>
                            @endif
                        </div>
                    </form>
                </div>

                <div class="col-md-6 text-right">
                    <span class="mr-2">Urutan Kegiatan:</span>
                    <a href="?sort=baru&cari={{ request('cari') }}" class="btn {{ request('sort') != 'lama' ? 'btn-info' : 'btn-outline-info' }} btn-sm">
                        <i class="fas fa-sort-amount-down"></i> Terbaru
                    </a>
                    <a href="?sort=lama&cari={{ request('cari') }}" class="btn {{ request('sort') == 'lama' ? 'btn-info' : 'btn-outline-info' }} btn-sm">
                        <i class="fas fa-sort-amount-up"></i> Terlama
                    </a>
                </div>
            </div>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th style="width: 50px">No</th>
                        <th>Nomor Surat</th>
                        <th>Perihal Surat</th>
                        <th>Kategori</th>
                        <th>Tanggal Kegiatan</th>
                        <th style="width: 150px" class="text-center th-aksi">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($surat as $index => $item)
                    <tr>
                        <td>{{ $surat->firstItem() + $index }}</td>
                        <td>{{ $item->nomor_surat }}</td>
                        <td>{{ $item->hal }}</td>
                        <td><span class="badge badge-success">{{ $item->kategori->nama_kategori }}</span></td>
                        <td>{{ date('d-m-Y', strtotime($item->tanggal_kegiatan)) }}</td>
                        <td class="text-center td-aksi">
                            <div class="btn-group">
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#modalEditSurat{{ $item->id }}">
                                    <i class="fas fa-edit"></i> Edit
                                </button>

                                <form action="{{ route('surat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data arsip surat ini?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>

                            <div class="modal fade" id="modalEditSurat{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form action="{{ route('surat.update', $item->id) }}" method="POST" class="modal-content text-left">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title text-dark">Form Edit Surat Keluar</h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Kategori Dokumen</label>
                                                <select name="id_kategori" class="form-control" required>
                                                    @foreach($kategori as $kat)
                                                        <option value="{{ $kat->id }}" {{ $item->id_kategori == $kat->id ? 'selected' : '' }}>
                                                            {{ $kat->nama_kategori }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label>Nomor Surat</label>
                                                <input type="text" name="nomor_surat" class="form-control" value="{{ $item->nomor_surat }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Perihal Surat</label>
                                                <input type="text" name="hal" class="form-control" value="{{ $item->hal }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Tanggal Kegiatan</label>
                                                <input type="date" name="tanggal_kegiatan" class="form-control" value="{{ $item->tanggal_kegiatan }}" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning text-dark">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Data surat tidak ditemukan atau masih kosong.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="mt-3 float-right wrapper-pagination">
                {{ $surat->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambahSurat" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <form action="{{ route('surat.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Form Input Surat Keluar</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Kategori Dokumen</label>
                        <select name="id_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($kategori as $kat)
                                <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nomor Surat</label>
                        <input type="text" name="nomor_surat" class="form-control" placeholder="Contoh: 001/PNC/2026" required>
                    </div>
                    <div class="form-group">
                        <label>Perihal Surat</label>
                        <input type="text" name="hal" class="form-control" placeholder="Contoh: Permohonan Ruang Kelas" required>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Kegiatan</label>
                        <input type="date" name="tanggal_kegiatan" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <style>
    @media print {
        .main-sidebar, .main-header, .main-footer, .navbar, .brand-link {
            display: none !important;
        }
        .btn, .row-filter, .th-aksi, .td-aksi, .wrapper-pagination, .alert {
            display: none !important;
        }
        .content-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
            background-color: transparent !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
    </style>
@stop
