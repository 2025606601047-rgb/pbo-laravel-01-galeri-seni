<?php

namespace App\Services;

use App\Models\Certificate;
use App\Traits\HasCertificateNumber;

class CertificateService
{
    use HasCertificateNumber;

    public function issue(int $artworkId, int $ownerId): Certificate
    {
        return Certificate::updateOrCreate(
            ['artwork_id' => $artworkId],
            [
                'owner_id' => $ownerId,
                'certificate_number' => $this->generateCertificateNumber('GALERI'),
                'issued_at' => now(),
            ]
        );
    }
}
