@extends('layouts.app')
@section('title', 'Seniman')
@section('content')
<div class="d-flex justify-content-between mb-3"><h3>Seniman</h3><a href="{{ route('artists.create') }}" class="btn btn-dark">+ Tambah</a></div>
<form class="row g-2 mb-3"><div class="col-auto"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama..."></div>
    <div class="col-auto"><button class="btn btn-outline-dark">Cari</button></div></form>
<table class="table table-striped bg-white">
    <thead><tr><th>Nama</th><th>Asal</th><th>Lahir</th><th>Karya</th><th></th></tr></thead>
    <tbody>
    @forelse($artists as $a)
        <tr><td>{{ $a->name }}</td><td>{{ $a->nationality }}</td><td>{{ $a->birth_year }}</td><td>{{ $a->artworks_count }}</td>
        <td class="text-end"><a href="{{ route('artists.edit', $a) }}" class="btn btn-sm btn-warning">Edit</a>
            <form method="POST" action="{{ route('artists.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Hapus seniman beserta karyanya?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form></td></tr>
    @empty <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr> @endforelse
    </tbody>
</table>
{{ $artists->links() }}
@endsection
