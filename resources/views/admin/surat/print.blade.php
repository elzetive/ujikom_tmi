<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Arsip Surat Keluar - PROTIC CMS</title>
    <style>
        @page {
            margin: 1.5cm 1.5cm 2cm 1.5cm;
        }
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .kop-surat {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 5px;
            margin-bottom: 20px;
        }
        .kop-surat h2 {
            margin: 0;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .kop-surat h3 {
            margin: 2px 0;
            font-size: 14px;
            text-transform: uppercase;
        }
        .kop-surat p {
            margin: 2px 0 0 0;
            font-size: 10px;
            color: #444;
        }

        .judul-laporan {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            text-decoration: underline;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 10px;
        }
        .text-center {
            text-align: center;
        }

        .tanda-tangan-container {
            margin-top: 40px;
            width: 100%;
            font-size: 11px;
        }
        .ttd-box {
            float: right;
            width: 250px;
            text-align: center;
        }
        .ttd-space {
            height: 70px;
        }
    </style>
</head>
<body>

    <div class="kop-surat">
        <h2>UNIT KEGIATAN MAHASISWA PROTIC</h2>
        <h3>POLITEKNIK NEGERI CILACAP</h3>
        <p>Jl. Dr. Soetomo No. 1, Sidakaya, Cilacap, Jawa Tengah 53212</p>
        <p>Email: protic@pnc.ac.id &bull; Website: protic.pnc.ac.id</p>
    </div>

    <div class="judul-laporan">
        LAPORAN REKAPITULASI DATA ARSIP SURAT KELUAR
    </div>

    <p style="margin-bottom: 10px;">Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d-m-Y H:i') }} WIB</p>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="25%">Nomor Surat</th>
                <th width="35%">Perihal / Hal</th>
                <th width="20%">Kategori</th>
                <th width="15%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse($surat as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nomor_surat }}</td>
                    <td>{{ $item->hal }}</td>
                    <td class="text-center">{{ $item->kategori->nama_kategori ?? 'Umum' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_kegiatan)->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #666; font-style: italic;">
                        Belum ada data arsip surat keluar di dalam sistem.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="tanda-tangan-container">
        <div class="ttd-box">
            <p>Cilacap, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
            <p><strong>Ketua Pelaksana UKM PROTIC,</strong></p>
            <div class="ttd-space"></div>
            <p><strong><u>Dimas Riyan Wirayuda</u></strong></p>
            <p>NIM. Politeknik Negeri Cilacap</p>
        </div>
    </div>

</body>
</html>
