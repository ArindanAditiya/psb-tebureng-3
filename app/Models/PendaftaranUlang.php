<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PendaftaranUlang extends Model
{
    protected $table = 'pendaftaran_ulangs';

    protected $fillable = [
        'pendaftaran_awal_id',
        'nama_wali',
        'no_whatsapp',
        'nama_santri',
        'tanggal_lahir',
        'unit_pendidikan',
        'ktp_path',
        'ktp_name',
        'kk_path',
        'kk_name',
        'pas_foto_path',
        'pas_foto_name',
        'akta_path',
        'akta_name',
        'ijazah_path',
        'ijazah_name',
        'bukti_pembayaran_path',
        'bukti_pembayaran_name',
        'status_konfirmasi',
        'status_pembayaran',
    ];

    public function pendaftaranAwal(): BelongsTo
    {
        return $this->belongsTo(PendaftaranAwal::class, 'pendaftaran_awal_id');
    }

    public function riwayatPembayaran(): HasMany
    {
        return $this->hasMany(RiwayatPembayaran::class, 'pendaftaran_ulang_id');
    }
}
