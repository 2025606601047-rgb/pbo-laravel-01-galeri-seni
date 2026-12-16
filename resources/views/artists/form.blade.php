@extends('layouts.app')
@section('title', 'Form Seniman')
@section('content')
<h3>{{ $artist->exists ? 'Edit' : 'Tambah' }} Seniman</h3>
<form method="POST" action="{{ $artist->exists ? route('artists.update', $artist) : route('artists.store') }}" class="card card-body shadow-sm">
    @csrf @if($artist->exists) @method('PUT') @endif
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" value="{{ old('name', $artist->name) }}" class="form-control" required></div>
    <div class="row"><div class="col-md-6 mb-3"><label class="form-label">Kebangsaan</label><input name="nationality" value="{{ old('nationality', $artist->nationality) }}" class="form-control"></div>
    <div class="col-md-6 mb-3"><label class="form-label">Tahun Lahir</label><input type="number" name="birth_year" value="{{ old('birth_year', $artist->birth_year) }}" class="form-control"></div></div>
    <div class="mb-3"><label class="form-label">Bio</label><textarea name="bio" rows="3" class="form-control">{{ old('bio', $artist->bio) }}</textarea></div>
    <div><button class="btn btn-dark">Simpan</button> <a href="{{ route('artists.index') }}" class="btn btn-link">Batal</a></div>
</form>
@endsection
