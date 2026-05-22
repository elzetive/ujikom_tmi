<?php

namespace App\Exports;

use App\Models\SuratKeluar;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SuratKeluarExport implements FromQuery, WithHeadings, WithMapping
{
    public function query()
    {
        return SuratKeluar::with('kategori');
    }

    public function headings(): array
    {
        return [
            'Id',
            'Nomor Surat',
            'Perihal Surat',
            'Kategori Dokumen',
            'Tanggal Kegiatan',
        ];
    }

    public function map($surat): array
    {
        return [
            $surat->id,
            $surat->nomor_surat,
            $surat->hal,
            $surat->kategori ? $surat->kategori->nama_kategori : 'Tanpa Kategori',
            date('d-m-Y', strtotime($surat->tanggal_kegiatan)),
        ];
    }
}
