@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h3 class="mb-3">Dashboard</h3>
<div class="row g-3 mb-4">
    @foreach([['Seniman', $artists], ['Karya Seni', $artworks], ['Lelang Aktif', $openAuctions], ['Karya Terjual', $sold]] as [$label, $value])
    <div class="col-6 col-md-3"><div class="card shadow-sm text-center"><div class="card-body">
        <div class="text-muted small">{{ $label }}</div><div class="fs-2 fw-bold">{{ $value }}</div>
    </div></div></div>
    @endforeach
</div>
<div class="alert alert-secondary">Total nilai penjualan: <strong>Rp {{ number_format($revenue, 0, ',', '.') }}</strong></div>
<div class="row g-3">
    <div class="col-md-6"><div class="card shadow-sm"><div class="card-header">Penawaran Terbaru</div>
        <ul class="list-group list-group-flush">
        @forelse($latestBids as $b)
            <li class="list-group-item">{{ $b->user->name }} menawar <strong>Rp {{ number_format($b->amount, 0, ',', '.') }}</strong> untuk
                <a href="{{ route('auctions.show', $b->auction) }}">{{ $b->auction->artwork->title }}</a></li>
        @empty <li class="list-group-item text-muted">Belum ada penawaran.</li> @endforelse
        </ul></div></div>
    <div class="col-md-6"><div class="card shadow-sm"><div class="card-header">Penawaran Saya</div>
        <ul class="list-group list-group-flush">
        @forelse($myBids as $b)
            <li class="list-group-item">Rp {{ number_format($b->amount, 0, ',', '.') }} -
                <a href="{{ route('auctions.show', $b->auction) }}">{{ $b->auction->artwork->title }}</a></li>
        @empty <li class="list-group-item text-muted">Kamu belum menawar.</li> @endforelse
        </ul></div></div>
</div>
@endsection
