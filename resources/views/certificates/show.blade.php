@extends('layouts.app')
@section('title', 'Sertifikat Keaslian')
@section('content')
<div class="card border-dark border-3 shadow mx-auto text-center" style="max-width:700px"><div class="card-body p-5">
    <h2 class="mb-1">SERTIFIKAT KEASLIAN</h2>
    <p class="text-muted">Nomor: {{ $certificate->certificate_number }}</p>
    <hr>
    <p class="mb-1">Dengan ini dinyatakan bahwa karya</p>
    <h3>"{{ $certificate->artwork->title }}"</h3>
    <p>karya <strong>{{ $certificate->artwork->artist->name }}</strong> ({{ $certificate->artwork->year }})</p>
    <p class="mb-1">adalah asli dan kini dimiliki oleh</p>
    <h4>{{ $certificate->owner->name }}</h4>
    <p class="text-muted mt-4 mb-0">Diterbitkan: {{ $certificate->issued_at->format('d F Y') }}</p>
</div></div>
@endsection
