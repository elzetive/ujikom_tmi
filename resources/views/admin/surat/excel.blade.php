@extends('adminlte::page')

@section('title', 'Rekap Data Surat')

@section('content_header')
    <h1 class="wrapper-aksi">Rekap Surat</h1>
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

    <div class="row wrapper-aksi">
        <div class="col-md-6">
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-download"></i> Export Data Laporan</h3>
                </div>
                <div class="card-body text-center py-4">
                    <a href="{{ route('surat.export') }}" class="btn btn-info btn-lg mt-2">
                        <i class="fas fa-download"></i> Unduh Laporan Excel
                    </a>
                    <a href="{{ route('surat.pdf') }}" class="btn btn-danger btn-lg mt-2 ml-2">
                        <i class="fas fa-file-pdf"></i> Unduh Laporan PDF
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-file-upload"></i> Import Data</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('surat.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Pilih File Excel (.xlsx)</label>
                            <input type="file" name="file_excel" class="form-control-file" required>
                        </div>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-upload"></i> Import Data
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid bg-white p-4 my-3 rounded shadow-sm print-area">

        <div class="pb-2 mb-4" style="border-bottom: 2px solid #333;">
            <div class="wrapper-aksi mt-4">
                <form action="{{ route('excel.view') }}" method="GET" class="form-row align-items-end">
                    <div class="col-md-4">
                        <label style="font-size: 10pt;">Pilih Bulan</label>
                        <select name="bulan" class="form-control form-control-sm">
                            @foreach(range(1, 12) as $m)
                                @php
                                    $namaBulan = Carbon\Carbon::create()->month($m)->translatedFormat('F');
                                    $valueBulan = str_pad($m, 2, '0', STR_PAD_LEFT);
                                @endphp
                                <option value="{{ $valueBulan }}" {{ ($bulanSelected ?? date('m')) == $valueBulan ? 'selected' : '' }}>
                                    {{ $namaBulan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label style="font-size: 10pt;">Pilih Tahun</label>
                        <select name="tahun" class="form-control form-control-sm">
                            @foreach(range(date('Y') - 5, date('Y') + 2) as $y)
                                <option value="{{ $y }}" {{ ($tahunSelected ?? date('Y')) == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-dark btn-sm btn-block">
                         Filter
                        </button>
                    </div>
                </form>
            </div>

            <div class="mt-3">
                <span class="badge badge-dark p-2" style="font-size: 9pt;">
                    Periode: {{ Carbon\Carbon::create()->month((int)($bulanSelected ?? date('m')))->translatedFormat('F') }} {{ $tahunSelected ?? date('Y') }}
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped m-0">
                <thead class="thead-dark">
                    <tr>
                        <th style="width: 80px" class="text-center">No</th>
                        <th>Daftar Tanggal</th>
                        <th style="width: 250px;" class="text-center">Jumlah Surat</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($rekapData) && count($rekapData) > 0)
                        @foreach($rekapData as $index => $data)
                        <tr>
                            <td class="text-center text-muted">{{ $rekapData->firstItem() + $index }}</td>
                            <td><strong>{{ $data['tanggal_tampil'] }}</strong></td>
                            <td class="text-center">
                                @if($data['jumlah_surat'] > 0)
                                    <span class="badge badge-success px-3 py-1" style="font-size: 10pt;">
                                        {{ $data['jumlah_surat'] }} Surat
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">Hitung Data</td>
                        </tr>
                    @endif
                </tbody>
                <tfoot style="background-color: #f8f9fa; font-weight: bold;">
                    <tr>
                        <td colspan="2" class="text-right py-3">Total Surat</td>
                        <td class="text-center text-primary py-3" style="font-size: 12pt;">
                            {{ $totalSuratSebulan ?? 0 }} Surat
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="mt-3 float-right wrapper-pagination">
            {{ $rekapData->links('pagination::bootstrap-4') }}
        </div>

        <div class="row mt-5 pt-3 wrapper-ttd" style="display: none;">
            <div class="col-md-4 offset-md-8 text-center" style="float: right; width: 250px;">
                <p class="m-0">Cilacap, {{ date('d F Y') }}</p>
                <p class="m-0">Administrator,</p>
                <div style="height: 70px;"></div>
                <p class="m-0 font-weight-bold" style="text-decoration: underline;">Dimas Arisandi</p>
                <p class="text-muted m-0" style="font-size: 9pt;">NIP. UJIKOM-2026-PROTIC</p>
            </div>
        </div>
    </div>

    <style>
    @media print {
        .main-sidebar, .main-header, .main-footer, .content-header, .wrapper-aksi, .alert, .wrapper-pagination {
            display: none !important;
        }
        .content-wrapper {
            margin-left: 0 !important;
            padding: 0 !important;
            background-color: #fff !important;
        }
        .print-area {
            box-shadow: none !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .wrapper-ttd {
            display: block !important;
        }
    }
    </style>
@stop
