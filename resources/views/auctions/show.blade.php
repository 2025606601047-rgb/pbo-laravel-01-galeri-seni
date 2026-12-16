@extends('layouts.app')
@section('title', $auction->artwork->title)
@section('content')
<div class="row g-3">
    <div class="col-md-7"><div class="card shadow-sm"><div class="card-body">
        <h3>{{ $auction->artwork->title }}</h3>
        <p class="text-muted">{{ $description }}</p>
        <p>{{ $auction->artwork->description }}</p>
        <ul class="list-unstyled mb-0">
            <li>Harga awal: <strong>Rp {{ number_format($auction->artwork->starting_price, 0, ',', '.') }}</strong></li>
            <li>Harga tertinggi saat ini: <strong>{{ $auction->current_price > 0 ? 'Rp '.number_format($auction->current_price, 0, ',', '.') : 'belum ada' }}</strong></li>
            <li>Estimasi nilai asuransi: Rp {{ number_format($insurance, 0, ',', '.') }}</li>
            <li>Berakhir: {{ $auction->ends_at->format('d M Y H:i') }}</li>
        </ul>
    </div></div>

    @if($auction->status == 'closed')
        <div class="card shadow-sm mt-3"><div class="card-body">
            <h5>Lelang Selesai</h5>
            @if($auction->winner)
                <p>Pemenang: <strong>{{ $auction->winner->name }}</strong> - Rp {{ number_format($auction->final_price, 0, ',', '.') }}</p>
                @if($auction->artwork->certificate && (auth()->user()->isAdmin() || auth()->id() == $auction->winner_id))
                    <a href="{{ route('certificates.show', $auction->artwork->certificate) }}" class="btn btn-success">Lihat Sertifikat Keaslian</a>
                @endif
            @else <p class="text-muted mb-0">Tidak ada penawaran. Karya kembali tersedia.</p> @endif
        </div></div>
    @endif
    </div>

    <div class="col-md-5">
        @if($biddable)
        <div class="card shadow-sm mb-3"><div class="card-body">
            <h5>Ajukan Penawaran</h5>
            <form method="POST" action="{{ route('auctions.bid', $auction) }}">@csrf
                <input type="number" name="amount" value="{{ old('amount', $minimumBid) }}" min="{{ $minimumBid }}" class="form-control mb-2" required>
                <div class="form-text mb-2">Minimal: Rp {{ number_format($minimumBid, 0, ',', '.') }}</div>
                <button class="btn btn-dark w-100">Kirim Penawaran</button>
            </form>
        </div></div>
        @endif
        @if(auth()->user()->isAdmin() && $auction->status == 'open')
        <form method="POST" action="{{ route('auctions.close', $auction) }}" class="mb-3">@csrf <button class="btn btn-warning w-100">Tutup Lelang Sekarang</button></form>
        @endif
        @if(auth()->user()->isAdmin())
        <form method="POST" action="{{ route('auctions.destroy', $auction) }}" class="mb-3" onsubmit="return confirm('Hapus lelang ini?')">@csrf @method('DELETE')<button class="btn btn-outline-danger w-100">Hapus Lelang</button></form>
        @endif
        <div class="card shadow-sm"><div class="card-header">Riwayat Penawaran</div>
            <ul class="list-group list-group-flush">
            @forelse($auction->bids as $b)
                <li class="list-group-item d-flex justify-content-between"><span>{{ $b->user->name }}</span><strong>Rp {{ number_format($b->amount, 0, ',', '.') }}</strong></li>
            @empty <li class="list-group-item text-muted">Belum ada penawaran.</li> @endforelse
            </ul></div>
    </div>
</div>
@endsection
