<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = ['nama_kategori'];

    public function suratKeluars()
    {
        return $this->hasMany(SuratKeluar::class, 'id_kategori');
    }
}
