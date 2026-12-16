@extends('layouts.app')
@section('title', 'Form Karya Seni')
@section('content')
<h3>{{ $artwork->exists ? 'Edit' : 'Tambah' }} Karya Seni</h3>
<form method="POST" action="{{ $artwork->exists ? route('artworks.update', $artwork) : route('artworks.store') }}" class="card card-body shadow-sm">
    @csrf @if($artwork->exists) @method('PUT') @endif
    <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Judul</label><input name="title" value="{{ old('title', $artwork->title) }}" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Seniman</label><select name="artist_id" class="form-select" required>
            @foreach($artists as $a)<option value="{{ $a->id }}" @selected(old('artist_id', $artwork->artist_id)==$a->id)>{{ $a->name }}</option>@endforeach</select></div>
        <div class="col-md-4 mb-3"><label class="form-label">Jenis</label><select name="type" id="type" class="form-select">
            <option value="painting" @selected(old('type', $artwork->type)=='painting')>Lukisan</option><option value="sculpture" @selected(old('type', $artwork->type)=='sculpture')>Patung</option></select></div>
        <div class="col-md-4 mb-3"><label class="form-label">Tahun</label><input type="number" name="year" value="{{ old('year', $artwork->year) }}" class="form-control" required></div>
        <div class="col-md-4 mb-3"><label class="form-label">Harga Awal (Rp)</label><input type="number" name="starting_price" value="{{ old('starting_price', $artwork->starting_price) }}" class="form-control" required></div>
    </div>
    <div id="painting" class="row">
        <div class="col-md-4 mb-3"><label class="form-label">Lebar (cm)</label><input type="number" step="0.01" name="width_cm" value="{{ old('width_cm', $artwork->width_cm) }}" class="form-control"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Tinggi (cm)</label><input type="number" step="0.01" name="height_cm" value="{{ old('height_cm', $artwork->height_cm) }}" class="form-control"></div>
        <div class="col-md-4 mb-3"><label class="form-label">Medium</label><input name="medium" value="{{ old('medium', $artwork->medium) }}" class="form-control" placeholder="Cat minyak, akrilik..."></div>
    </div>
    <div id="sculpture" class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Berat (kg)</label><input type="number" step="0.01" name="weight_kg" value="{{ old('weight_kg', $artwork->weight_kg) }}" class="form-control"></div>
        <div class="col-md-6 mb-3"><label class="form-label">Material</label><input name="material" value="{{ old('material', $artwork->material) }}" class="form-control" placeholder="Perunggu, marmer, kayu..."></div>
    </div>
    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="description" rows="3" class="form-control">{{ old('description', $artwork->description) }}</textarea></div>
    <div><button class="btn btn-dark">Simpan</button> <a href="{{ route('artworks.index') }}" class="btn btn-link">Batal</a></div>
</form>
<script>
    const t = document.getElementById('type');
    function sync() {
        document.getElementById('painting').style.display = t.value === 'painting' ? '' : 'none';
        document.getElementById('sculpture').style.display = t.value === 'sculpture' ? '' : 'none';
    }
    t.addEventListener('change', sync); sync();
</script>
@endsection
