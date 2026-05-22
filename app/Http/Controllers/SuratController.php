<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuratKeluar;
use App\Models\Kategori;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotifikasiSuratBaru;
use App\Exports\SuratKeluarExport;
use App\Imports\SuratKeluarImport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class SuratController extends Controller
{
    public function index(Request $request)
    {
        $kategori = Kategori::all();

        $query = SuratKeluar::with('kategori');

        if ($request->has('cari') && $request->cari != '') {
            $query->where('hal', 'like', '%' . $request->cari . '%')
                  ->orWhere('nomor_surat', 'like', '%' . $request->cari . '%');
        }

        if ($request->input('sort') == 'lama') {
            $query->oldest('tanggal_kegiatan');
        } else {
            $query->latest('tanggal_kegiatan');
        }

        $surat = $query->paginate(2)->withQueryString();

        return view('admin.surat.index', compact('surat', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kategori' => 'required',
            'nomor_surat' => 'required',
            'hal' => 'required',
            'tanggal_kegiatan' => 'required|date',
        ]);

        $surat = SuratKeluar::create([
            'id_kategori' => $request->id_kategori,
            'nomor_surat' => $request->nomor_surat,
            'hal' => $request->hal,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
        ]);

        try {
            Mail::to('admin-protic@gmail.com')->send(new NotifikasiSuratBaru($surat));
            $msg = 'Arsip berhasil disimpan!';
        } catch (\Exception $e) {
            $msg = 'Arsip berhasil disimpan!';
        }

        return redirect()->back()->with('success', $msg);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kategori' => 'required',
            'nomor_surat' => 'required',
            'hal' => 'required',
            'tanggal_kegiatan' => 'required|date',
        ]);

        $surat = SuratKeluar::findOrFail($id);
        $surat->update([
            'id_kategori' => $request->id_kategori,
            'nomor_surat' => $request->nomor_surat,
            'hal' => $request->hal,
            'tanggal_kegiatan' => $request->tanggal_kegiatan,
        ]);

        return redirect()->back()->with('success', 'Arsip surat keluar berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $surat = SuratKeluar::findOrFail($id);
        $surat->delete();

        return redirect()->back()->with('success', 'Arsip surat keluar berhasil dihapus!');
    }

public function excelView(Request $request)
    {
        $bulanSelected = $request->input('bulan', date('m'));
        $tahunSelected = $request->input('tahun', date('Y'));

        $jumlahHari = cal_days_in_month(CAL_GREGORIAN, (int)$bulanSelected, (int)$tahunSelected);

        $dataSurat = SuratKeluar::whereMonth('tanggal_kegiatan', $bulanSelected)
            ->whereYear('tanggal_kegiatan', $tahunSelected)
            ->selectRaw('DATE(tanggal_kegiatan) as tgl, COUNT(*) as jumlah')
            ->groupBy('tgl')
            ->pluck('jumlah', 'tgl')
            ->toArray();

        $allRekapData = [];
        $totalSuratSebulan = 0;

        for ($hari = 1; $hari <= $jumlahHari; $hari++) {
            $tanggalObj = \Carbon\Carbon::createFromDate((int)$tahunSelected, (int)$bulanSelected, $hari);
            $tanggalFormatDb = $tanggalObj->format('Y-m-d');

            $jumlahSuratHariIni = array_key_exists($tanggalFormatDb, $dataSurat) ? $dataSurat[$tanggalFormatDb] : 0;

            $allRekapData[] = [
                'tanggal_tampil' => $tanggalObj->translatedFormat('d F Y'),
                'jumlah_surat'   => $jumlahSuratHariIni
            ];

            $totalSuratSebulan += $jumlahSuratHariIni;
        }

        $currentPage = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
        $perPage = 5;
        $currentItems = array_slice($allRekapData, ($currentPage - 1) * $perPage, $perPage);

        $rekapData = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            count($allRekapData),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('admin.surat.excel', compact('rekapData', 'bulanSelected', 'tahunSelected', 'totalSuratSebulan'));
    }
        public function exportExcel()
    {
        return Excel::download(new SuratKeluarExport, 'rekap_surat_keluar.xlsx');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls',
        ]);

        Excel::import(new SuratKeluarImport, $request->file('file_excel'));

        return redirect()->back()->with('success', 'Data berhasil diimpor!');
    }

    public function exportPdf()
    {
        $surat = SuratKeluar::with('kategori')->latest('tanggal_kegiatan')->get();

        $pdf = Pdf::loadView('admin.surat.print', compact('surat'))->setPaper('a4', 'landscape');

        return $pdf->download('laporan_rekap_surat_keluar.pdf');
    }
}


