@extends('layouts.app')
@section('title', 'Karya Seni')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Karya Seni</h3>
    @if(auth()->user()->isAdmin())<a href="{{ route('artworks.create') }}" class="btn btn-dark">+ Tambah</a>@endif</div>
<form class="row g-2 mb-3">
    <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul..."></div>
    <div class="col-md-2"><select name="type" class="form-select"><option value="">Semua jenis</option>
        <option value="painting" @selected(request('type')=='painting')>Lukisan</option><option value="sculpture" @selected(request('type')=='sculpture')>Patung</option></select></div>
    <div class="col-md-2"><select name="status" class="form-select"><option value="">Semua status</option>
        @foreach(['available'=>'Tersedia','in_auction'=>'Dilelang','sold'=>'Terjual'] as $k=>$v)<option value="{{ $k }}" @selected(request('status')==$k)>{{ $v }}</option>@endforeach</select></div>
    <div class="col-md-3"><select name="artist_id" class="form-select"><option value="">Semua seniman</option>
        @foreach($artists as $a)<option value="{{ $a->id }}" @selected(request('artist_id')==$a->id)>{{ $a->name }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-outline-dark w-100">Filter</button></div>
</form>
<table class="table table-striped bg-white">
    <thead><tr><th>Judul</th><th>Seniman</th><th>Jenis</th><th>Tahun</th><th>Harga Awal</th><th>Status</th><th></th></tr></thead>
    <tbody>
    @forelse($artworks as $a)
        <tr><td>{{ $a->title }}</td><td>{{ $a->artist->name }}</td><td>{{ $a->type == 'painting' ? 'Lukisan' : 'Patung' }}</td><td>{{ $a->year }}</td>
        <td>Rp {{ number_format($a->starting_price, 0, ',', '.') }}</td>
        <td><span class="badge text-bg-{{ ['available'=>'success','in_auction'=>'warning','sold'=>'secondary'][$a->status] }}">{{ $a->status }}</span></td>
        <td class="text-end">@if(auth()->user()->isAdmin())
            <a href="{{ route('artworks.edit', $a) }}" class="btn btn-sm btn-warning">Edit</a>
            <form method="POST" action="{{ route('artworks.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Hapus karya ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        @endif</td></tr>
    @empty <tr><td colspan="7" class="text-center text-muted">Tidak ada data.</td></tr> @endforelse
    </tbody>
</table>
{{ $artworks->links() }}
@endsection
