<?php

namespace App\Support;

class Currency
{
    /**
     * Format angka ke format Rupiah Indonesia tanpa desimal pecahan.
     */
    public static function rupiah(float|int|string|null $amount): string
    {
        $numeric = (float) ($amount ?? 0);

        return 'Rp ' . number_format($numeric, 0, ',', '.');
    }
}
