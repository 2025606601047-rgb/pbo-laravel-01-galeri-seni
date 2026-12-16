<?php

namespace App\Services;

use App\Models\Artist;
use App\Models\Auction;

class ReportService
{
    public function sales(): array
    {
        $closed = Auction::with(['artwork.artist', 'winner'])->where('status', 'closed')->whereNotNull('winner_id')->latest()->get();

        return [
            'sales' => $closed,
            'totalRevenue' => $closed->sum('final_price'),
            'perArtist' => Artist::withCount('artworks')->get()->map(function ($artist) use ($closed) {
                $artist->revenue = $closed->filter(fn ($a) => $a->artwork->artist_id === $artist->id)->sum('final_price');

                return $artist;
            }),
        ];
    }
}
