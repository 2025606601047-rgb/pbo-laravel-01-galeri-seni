@extends('layouts.app')
@section('title', 'Buka Lelang')
@section('content')
<h3>Buka Lelang Baru</h3>
<form method="POST" action="{{ route('auctions.store') }}" class="card card-body shadow-sm">@csrf
    <div class="mb-3"><label class="form-label">Karya Seni (yang tersedia)</label>
        <select name="artwork_id" class="form-select" required>
            @foreach($artworks as $a)<option value="{{ $a->id }}" @selected(old('artwork_id')==$a->id)>{{ $a->title }} - Rp {{ number_format($a->starting_price, 0, ',', '.') }}</option>@endforeach
        </select></div>
    <div class="mb-3"><label class="form-label">Waktu Berakhir</label><input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" class="form-control" required></div>
    <div><button class="btn btn-dark">Buka Lelang</button> <a href="{{ route('auctions.index') }}" class="btn btn-link">Batal</a></div>
</form>
@endsection
