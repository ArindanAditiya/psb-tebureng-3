<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPembayaran extends Model
{
    protected $table = 'riwayat_pembayarans';

    protected $fillable = [
        'pendaftaran_ulang_id',
        'nominal',
        'tunggakan',
        'tanggal_pembayaran',
        'status_konfirmasi',
        'bukti_path',
        'bukti_name',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
            'tunggakan' => 'integer',
        ];
    }

    public function pendaftaranUlang(): BelongsTo
    {
        return $this->belongsTo(PendaftaranUlang::class, 'pendaftaran_ulang_id');
    }
}
