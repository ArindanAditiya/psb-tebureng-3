<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PendaftaranAwal extends Model
{
    protected $table = 'pendaftaran_awals';

    protected $fillable = [
        'nama_wali',
        'no_whatsapp',
        'nama_santri',
        'tanggal_lahir',
        'unit_pendidikan',
        'pas_foto_path',
        'pas_foto_name',
    ];

    public function tesSeleksi(): HasOne
    {
        return $this->hasOne(TesSeleksi::class, 'pendaftaran_awal_id');
    }

    public function pendaftaranUlang(): HasOne
    {
        return $this->hasOne(PendaftaranUlang::class, 'pendaftaran_awal_id');
    }
}
