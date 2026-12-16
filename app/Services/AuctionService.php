<?php

namespace App\Services;

use App\Exceptions\ArtworkNotAvailableException;
use App\Exceptions\AuctionClosedException;
use App\Models\Artwork;
use App\Models\Auction;
use App\Models\Bid;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Materi 13 - Service Layer: seluruh logika bisnis lelang ada di sini.
 */
class AuctionService
{
    public function __construct(private CertificateService $certificates)
    {
    }

    public function openAuction(Artwork $artwork, \DateTimeInterface $endsAt): Auction
    {
        if ($artwork->status !== 'available') {
            throw new ArtworkNotAvailableException();
        }

        return DB::transaction(function () use ($artwork, $endsAt) {
            $artwork->update(['status' => 'in_auction']);

            return Auction::create([
                'artwork_id' => $artwork->id,
                'ends_at' => $endsAt,
                'status' => 'open',
                'current_price' => 0,
            ]);
        });
    }

    public function placeBid(Auction $auction, User $user, float $amount): Bid
    {
        return DB::transaction(function () use ($auction, $user, $amount) {
            $auction = Auction::with(['artwork.artist', 'bids.user'])->lockForUpdate()->findOrFail($auction->id);

            $lot = ArtPieceFactory::lotFromModel($auction);
            $lot->validateBid($amount); // bisa melempar custom exception

            $bid = Bid::create(['auction_id' => $auction->id, 'user_id' => $user->id, 'amount' => $amount]);
            $auction->update(['current_price' => $amount]);

            return $bid;
        });
    }

    /** Data tampilan detail lelang, dihitung lewat objek domain (controller tidak menyentuh domain). */
    public function describe(Auction $auction): array
    {
        $lot = ArtPieceFactory::lotFromModel($auction);
        $piece = $lot->getPiece();

        return [
            'description' => $piece->getDescription(),
            'insurance' => $piece->calculateInsuranceValue(),
            'minimumBid' => $lot->getMinimumNextBid(),
            'biddable' => $lot->isBiddable(),
        ];
    }

    public function closeAuction(Auction $auction): Auction
    {
        if ($auction->status === 'closed') {
            throw new AuctionClosedException('Lelang sudah ditutup.');
        }

        return DB::transaction(function () use ($auction) {
            $top = $auction->bids()->reorder('amount', 'desc')->first();

            if ($top) {
                $auction->update(['status' => 'closed', 'winner_id' => $top->user_id, 'final_price' => $top->amount]);
                $auction->artwork->update(['status' => 'sold']);
                $this->certificates->issue($auction->artwork_id, $top->user_id);
            } else {
                $auction->update(['status' => 'closed']);
                $auction->artwork->update(['status' => 'available']);
            }

            return $auction->fresh();
        });
    }

    /** Fitur unik: lelang yang waktunya habis ditutup otomatis + sertifikat diterbitkan. */
    public function closeExpired(): int
    {
        $count = 0;
        Auction::where('status', 'open')->where('ends_at', '<=', now())->get()
            ->each(function (Auction $a) use (&$count) {
                $this->closeAuction($a);
                $count++;
            });

        return $count;
    }
}
