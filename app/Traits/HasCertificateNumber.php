<?php

namespace App\Traits;

use Illuminate\Support\Str;

/**
 * Materi 10 - Trait: perilaku reusable untuk membuat nomor sertifikat keaslian.
 */
trait HasCertificateNumber
{
    public function generateCertificateNumber(string $prefix = 'ART'): string
    {
        return sprintf('%s-%s-%s', $prefix, date('Y'), strtoupper(Str::random(8)));
    }
}
