@extends('layouts.app')
@section('title', 'Form Pameran')
@section('content')
@php $selected = old('artworks', $exhibition->exists ? $exhibition->artworks->pluck('id')->all() : []); @endphp
<h3>{{ $exhibition->exists ? 'Edit' : 'Tambah' }} Katalog Pameran</h3>
<form method="POST" action="{{ $exhibition->exists ? route('exhibitions.update', $exhibition) : route('exhibitions.store') }}" class="card card-body shadow-sm">
    @csrf @if($exhibition->exists) @method('PUT') @endif
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Nama Pameran</label><input name="name" value="{{ old('name', $exhibition->name) }}" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Lokasi</label><input name="venue" value="{{ old('venue', $exhibition->venue) }}" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Mulai</label><input type="date" name="start_date" value="{{ old('start_date', optional($exhibition->start_date)->format('Y-m-d')) }}" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Selesai</label><input type="date" name="end_date" value="{{ old('end_date', optional($exhibition->end_date)->format('Y-m-d')) }}" class="form-control" required></div>
    </div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="2" class="form-control">{{ old('description', $exhibition->description) }}</textarea></div>
    <div class="mb-3"><label class="form-label">Karya yang dipamerkan</label>
        <select name="artworks[]" multiple size="6" class="form-select">
            @foreach($artworks as $a)<option value="{{ $a->id }}" @selected(in_array($a->id, $selected))>{{ $a->title }}</option>@endforeach
        </select><div class="form-text">Tahan Ctrl untuk memilih lebih dari satu.</div></div>
    <div><button class="btn btn-dark">Simpan</button> <a href="{{ route('exhibitions.index') }}" class="btn btn-link">Batal</a></div>
</form>
@endsection
