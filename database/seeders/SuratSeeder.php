<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use App\Models\Kategori;
use App\Models\SuratKeluar;

class SuratSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Kategori::truncate();
        SuratKeluar::truncate();
        Schema::enableForeignKeyConstraints();

        $kat1 = Kategori::create(['nama_kategori' => 'Surat Undangan']);
        $kat2 = Kategori::create(['nama_kategori' => 'Surat Keputusan']);
        $kat3 = Kategori::create(['nama_kategori' => 'Surat Permohonan']);

        SuratKeluar::create([
            'id_kategori'      => $kat1->id,
            'nomor_surat'      => '095/PM/PROTIC/V/2026',
            'hal'              => 'Peminjaman Tempat dan Perlengkapan',
            'tanggal_kegiatan' => '2026-05-22'
        ]);

        SuratKeluar::create([
            'id_kategori'      => $kat3->id,
            'nomor_surat'      => '003/PNC/PROTIC/IV/2026',
            'hal'              => 'Permohonan Dana Operasional Kampus',
            'tanggal_kegiatan' => '2026-04-15'
        ]);
    }
}
