<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformasiPendaftaran extends Model
{
    protected $table = 'informasi_pendaftarans';

    protected $fillable = [
        'judul',
        'periode',
        'jenis',
        'isi_html',
    ];
}
