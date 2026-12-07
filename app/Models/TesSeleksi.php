<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TesSeleksi extends Model
{
    protected $table = 'tes_seleksis';

    protected $fillable = [
        'pendaftaran_awal_id',
        'membaca',
        'hafalan',
        'menulis',
        'pengetahuan',
        'status',
    ];

    public function pendaftaranAwal(): BelongsTo
    {
        return $this->belongsTo(PendaftaranAwal::class, 'pendaftaran_awal_id');
    }

    public static function evaluateStatus(?int $membaca, ?int $hafalan, ?int $menulis, ?int $pengetahuan): string
    {
        $scores = [$membaca, $hafalan, $menulis, $pengetahuan];
        if (in_array(null, $scores, true)) {
            return 'Belum dinilai';
        }

        $avg = array_sum($scores) / 4;
        $minScore = min($scores);

        if ($avg >= 95 && $minScore >= 90) {
            return 'Lulus dengan sempurna';
        }

        if ($avg >= 70 && $minScore >= 60) {
            return 'Lulus tes';
        }

        return 'Tidak lulus';
    }
}
