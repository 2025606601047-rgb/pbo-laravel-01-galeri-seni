@extends('layouts.app')
@section('title', 'Lelang')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Lelang</h3>
    @if(auth()->user()->isAdmin())<a href="{{ route('auctions.create') }}" class="btn btn-dark">+ Buka Lelang</a>@endif</div>
<form class="row g-2 mb-3">
    <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari karya..."></div>
    <div class="col-md-3"><select name="status" class="form-select"><option value="">Semua status</option>
        <option value="open" @selected(request('status')=='open')>Berlangsung</option><option value="closed" @selected(request('status')=='closed')>Selesai</option></select></div>
    <div class="col-md-2"><button class="btn btn-outline-dark w-100">Filter</button></div>
</form>
<table class="table table-striped bg-white">
    <thead><tr><th>Karya</th><th>Seniman</th><th>Harga Saat Ini</th><th>Berakhir</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($auctions as $a)
        <tr><td>{{ $a->artwork->title }}</td><td>{{ $a->artwork->artist->name }}</td>
        <td>@if($a->status=='closed' && $a->final_price) Rp {{ number_format($a->final_price, 0, ',', '.') }} @elseif($a->current_price > 0) Rp {{ number_format($a->current_price, 0, ',', '.') }} @else <span class="text-muted">Belum ada tawaran</span> @endif</td>
        <td>{{ $a->ends_at->format('d M Y H:i') }}</td>
        <td><span class="badge text-bg-{{ $a->status=='open' ? 'success' : 'secondary' }}">{{ $a->status=='open' ? 'Berlangsung' : 'Selesai' }}</span></td>
        <td class="text-end"><a href="{{ route('auctions.show', $a) }}" class="btn btn-sm btn-dark">Detail</a></td></tr>
    @empty <tr><td colspan="6" class="text-center text-muted">Tidak ada lelang.</td></tr> @endforelse
    </tbody>
</table>
{{ $auctions->links() }}
@endsection
