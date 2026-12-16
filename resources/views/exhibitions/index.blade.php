@extends('layouts.app')
@section('title', 'Katalog Pameran')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Katalog Pameran</h3>
    @if(auth()->user()->isAdmin())<a href="{{ route('exhibitions.create') }}" class="btn btn-dark">+ Tambah</a>@endif</div>
<form class="row g-2 mb-3"><div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari pameran..."></div>
    <div class="col-auto"><button class="btn btn-outline-dark">Cari</button></div></form>
@forelse($exhibitions as $e)
<div class="card shadow-sm mb-3"><div class="card-body">
    <div class="d-flex justify-content-between">
        <div><h5 class="mb-0">{{ $e->name }}</h5><small class="text-muted">{{ $e->venue }} | {{ $e->start_date->format('d M Y') }} - {{ $e->end_date->format('d M Y') }}</small></div>
        @if(auth()->user()->isAdmin())<div>
            <a href="{{ route('exhibitions.edit', $e) }}" class="btn btn-sm btn-warning">Edit</a>
            <form method="POST" action="{{ route('exhibitions.destroy', $e) }}" class="d-inline" onsubmit="return confirm('Hapus pameran?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></div>@endif
    </div>
    <p class="mt-2 mb-1">{{ $e->description }}</p>
    @foreach($e->artworks as $a)<span class="badge text-bg-light border">{{ $a->title }} - {{ $a->artist->name }}</span> @endforeach
</div></div>
@empty <p class="text-muted">Belum ada pameran.</p> @endforelse
{{ $exhibitions->links() }}
@endsection
