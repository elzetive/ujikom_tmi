<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    protected $table = 'surat_keluar';
    protected $fillable = ['id_kategori', 'nomor_surat', 'hal', 'tanggal_kegiatan'];

    public function kategori()
    {
        return $this->belongsTo (Kategori::class, 'id_kategori');
    }
}
