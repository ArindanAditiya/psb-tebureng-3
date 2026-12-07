<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaPendaftaran extends Model
{
    protected $table = 'biaya_pendaftarans';

    protected $fillable = [
        'periode',
        'untuk',
        'nominal',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
        ];
    }

    public static function formatRupiah(int $nominal): string
    {
        return 'Rp ' . number_format(max(0, $nominal), 0, ',', '.');
    }

    public static function parseRupiah(string|int $value): int
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $value);

        return $digits !== '' ? (int) $digits : 0;
    }

    public static function currentRegulerNominal(): int
    {
        $row = static::query()
            ->where('untuk', 'like', '%ulang%')
            ->orderByDesc('periode')
            ->first();

        return $row?->nominal ?? 2000000;
    }
}
