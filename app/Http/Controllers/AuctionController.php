<?php

namespace App\Http\Controllers;

use App\Exceptions\AuctionException;
use App\Models\Artwork;
use App\Models\Auction;
use App\Services\AuctionService;
use Illuminate\Http\Request;

class AuctionController extends Controller
{
    public function __construct(private AuctionService $service)
    {
    }

    public function index(Request $request)
    {
        $this->service->closeExpired();

        $auctions = Auction::with(['artwork.artist', 'winner'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->q, fn ($q, $s) => $q->whereHas('artwork', fn ($w) => $w->where('title', 'like', "%$s%")))
            ->latest()->paginate(10)->withQueryString();

        return view('auctions.index', compact('auctions'));
    }

    public function show(Auction $auction)
    {
        $this->service->closeExpired();
        $auction->refresh()->load(['artwork.artist', 'artwork.certificate', 'bids.user', 'winner']);

        return view('auctions.show', ['auction' => $auction] + $this->service->describe($auction));
    }

    public function create()
    {
        return view('auctions.form', ['artworks' => Artwork::where('status', 'available')->orderBy('title')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['artwork_id' => 'required|exists:artworks,id', 'ends_at' => 'required|date|after:now']);

        try {
            $auction = $this->service->openAuction(Artwork::findOrFail($data['artwork_id']), $data['ends_at']);
        } catch (AuctionException $e) {
            return back()->withErrors(['artwork_id' => $e->getMessage()])->withInput();
        }

        return redirect()->route('auctions.show', $auction)->with('ok', 'Lelang dibuka.');
    }

    public function bid(Request $request, Auction $auction)
    {
        $data = $request->validate(['amount' => 'required|numeric|min:1']);

        try {
            $this->service->placeBid($auction, $request->user(), (float) $data['amount']);
        } catch (AuctionException $e) {
            return back()->withErrors(['amount' => $e->getMessage()])->withInput();
        }

        return back()->with('ok', 'Penawaran berhasil dikirim.');
    }

    public function close(Auction $auction)
    {
        try {
            $this->service->closeAuction($auction);
        } catch (AuctionException $e) {
            return back()->withErrors(['close' => $e->getMessage()]);
        }

        return back()->with('ok', 'Lelang ditutup.');
    }

    public function destroy(Auction $auction)
    {
        if ($auction->status === 'open') {
            $auction->artwork->update(['status' => 'available']);
        }
        $auction->delete();

        return redirect()->route('auctions.index')->with('ok', 'Lelang dihapus.');
    }
}
