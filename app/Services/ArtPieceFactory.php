<?php

namespace App\Services;

use App\Domain\ArtPiece;
use App\Domain\AuctionLot;
use App\Domain\Bid as DomainBid;
use App\Models\Auction;
use App\Domain\PaintingArt;
use App\Domain\SculptureArt;
use App\Models\Artwork;

/** Menjembatani Eloquent Model -> objek Domain (Materi 12). */
class ArtPieceFactory
{
    public static function fromModel(Artwork $artwork, float $currentBid = 0, bool $open = false): ArtPiece
    {
        $artistName = $artwork->artist->name;

        if ($artwork->type === 'sculpture') {
            return new SculptureArt(
                $artwork->title, $artistName, (int) $artwork->year, (float) $artwork->starting_price,
                (float) $artwork->weight_kg, (string) $artwork->material, $currentBid, $open
            );
        }

        return new PaintingArt(
            $artwork->title, $artistName, (int) $artwork->year, (float) $artwork->starting_price,
            (float) $artwork->width_cm, (float) $artwork->height_cm, (string) $artwork->medium, $currentBid, $open
        );
    }

    /** Model Auction -> objek domain AuctionLot (berisi ArtPiece + daftar Bid). */
    public static function lotFromModel(Auction $auction): AuctionLot
    {
        $auction->loadMissing('artwork.artist', 'bids.user');

        $open = $auction->status === 'open' && ! $auction->isExpired();
        $piece = self::fromModel($auction->artwork, (float) $auction->current_price, $open);
        $lot = new AuctionLot($piece, $auction->ends_at, $open);

        foreach ($auction->bids as $bid) {
            $lot->loadBid(new DomainBid($bid->user->name, (float) $bid->amount, $bid->created_at));
        }

        return $lot;
    }
}
