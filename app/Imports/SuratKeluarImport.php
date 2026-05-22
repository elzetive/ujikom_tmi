<?php

namespace App\Imports;

use App\Models\SuratKeluar;
use Maatwebsite\Excel\Concerns\ToModel;
use Carbon\Carbon;

class SuratKeluarImport implements ToModel
{
    public function model(array $row)
    {

        if (!is_numeric($row[0])) {
            return null;
        }

        $rawDate = $row[3];
        $tanggalFinal = null;

        if ($rawDate) {
            if (is_numeric($rawDate)) {
                $tanggalFinal = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawDate);
            } else {
                try {
                    $tanggalFinal = Carbon::parse($rawDate)->format('Y-m-d');
                } catch (\Exception $e) {
                    $tanggalFinal = Carbon::now()->format('Y-m-d');
                }
            }
        }

        return new SuratKeluar([
            'id_kategori'      => $row[0],
            'nomor_surat'      => $row[1],
            'hal'              => $row[2],
            'tanggal_kegiatan' => $tanggalFinal,
        ]);
    }
}
