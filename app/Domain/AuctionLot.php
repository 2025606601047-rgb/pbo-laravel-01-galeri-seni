<?php

namespace App\Domain;

use App\Exceptions\AuctionClosedException;
use App\Exceptions\BidTooLowException;
use App\Interfaces\AuctionBiddableInterface;
use DateTimeInterface;

/**
 * Relasi antarobjek (materi 12): satu AuctionLot MEMILIKI satu ArtPiece dan banyak Bid.
 * Interface (materi 9): implementasi kedua dari AuctionBiddableInterface (selain ArtPiece).
 */
class AuctionLot implements AuctionBiddableInterface
{
    /** @var Bid[] */
    private array $bids = [];

    public function __construct(
        private ArtPiece $piece,
        private DateTimeInterface $endsAt,
        private bool $open = true,
    ) {
    }

    public function getPiece(): ArtPiece
    {
        return $this->piece;
    }

    public function getEndsAt(): DateTimeInterface
    {
        return $this->endsAt;
    }

    /** @return Bid[] */
    public function getBids(): array
    {
        return $this->bids;
    }

    public function addBid(Bid $bid): void
    {
        $this->validateBid($bid->getAmount());
        $this->bids[] = $bid;
    }

    /** Memuat penawaran lama dari database tanpa validasi ulang. */
    public function loadBid(Bid $bid): void
    {
        $this->bids[] = $bid;
    }

    public function getHighestBid(): ?Bid
    {
        $highest = null;
        foreach ($this->bids as $bid) {
            if ($highest === null || $bid->getAmount() > $highest->getAmount()) {
                $highest = $bid;
            }
        }

        return $highest;
    }

    // --- AuctionBiddableInterface ---
    public function isBiddable(): bool
    {
        return $this->open && $this->endsAt->getTimestamp() > time();
    }

    public function getMinimumNextBid(): float
    {
        $highest = $this->getHighestBid();
        if ($highest === null) {
            return $this->piece->getStartingPrice();
        }

        return $highest->getAmount() + BidIncrementPolicy::minimumIncrement($highest->getAmount());
    }

    public function validateBid(float $amount): void
    {
        if (! $this->isBiddable()) {
            throw new AuctionClosedException();
        }
        if ($amount < $this->getMinimumNextBid()) {
            throw new BidTooLowException($this->getMinimumNextBid());
        }
    }
}
