@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<h3 class="mb-3">Laporan Penjualan Lelang</h3>
<div class="alert alert-success">Total pendapatan: <strong>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</strong> dari {{ $sales->count() }} karya terjual.</div>
<h5>Rekap per Seniman</h5>
<table class="table table-striped bg-white mb-4">
    <thead><tr><th>Seniman</th><th>Jumlah Karya</th><th>Pendapatan</th></tr></thead>
    <tbody>@foreach($perArtist as $a)<tr><td>{{ $a->name }}</td><td>{{ $a->artworks_count }}</td><td>Rp {{ number_format($a->revenue, 0, ',', '.') }}</td></tr>@endforeach</tbody>
</table>
<h5>Daftar Penjualan</h5>
<table class="table table-striped bg-white">
    <thead><tr><th>Karya</th><th>Seniman</th><th>Pemenang</th><th>Harga Akhir</th></tr></thead>
    <tbody>@forelse($sales as $s)<tr><td>{{ $s->artwork->title }}</td><td>{{ $s->artwork->artist->name }}</td><td>{{ $s->winner->name }}</td><td>Rp {{ number_format($s->final_price, 0, ',', '.') }}</td></tr>
    @empty <tr><td colspan="4" class="text-center text-muted">Belum ada penjualan.</td></tr>@endforelse</tbody>
</table>
@endsection
