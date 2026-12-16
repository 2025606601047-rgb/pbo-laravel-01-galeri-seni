<?php

namespace App\Http\Controllers;

use App\Models\Certificate;

class CertificateController extends Controller
{
    public function show(Certificate $certificate)
    {
        abort_unless(auth()->user()->isAdmin() || auth()->id() === $certificate->owner_id, 403);

        return view('certificates.show', ['certificate' => $certificate->load('artwork.artist', 'owner')]);
    }
}
