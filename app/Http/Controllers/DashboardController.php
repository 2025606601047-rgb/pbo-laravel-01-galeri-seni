<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Auction;
use App\Models\Bid;
use App\Services\AuctionService;

class DashboardController extends Controller
{
    public function index(AuctionService $service)
    {
        $service->closeExpired();

        return view('dashboard', [
            'artists' => Artist::count(),
            'artworks' => Artwork::count(),
            'openAuctions' => Auction::where('status', 'open')->count(),
            'sold' => Artwork::where('status', 'sold')->count(),
            'revenue' => Auction::where('status', 'closed')->sum('final_price'),
            'latestBids' => Bid::with(['user', 'auction.artwork'])->latest()->take(5)->get(),
            'myBids' => auth()->user()->bids()->with('auction.artwork')->latest()->take(5)->get(),
        ]);
    }
}
