<?php

namespace Tests\Unit;

use App\Domain\AuctionLot;
use App\Domain\Bid;
use App\Domain\PaintingArt;
use App\Domain\SculptureArt;
use App\Exceptions\AuctionClosedException;
use App\Exceptions\BidTooLowException;
use App\Interfaces\AuctionBiddableInterface;
use DateTimeImmutable;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class AuctionLotTest extends TestCase
{
    private function lot(bool $open = true, string $ends = '+1 day'): AuctionLot
    {
        $piece = new PaintingArt('Senja', 'A', 2020, 1_000_000, 100, 50, 'Minyak');

        return new AuctionLot($piece, new DateTimeImmutable($ends), $open);
    }

    public function test_lot_and_piece_both_implement_interface(): void
    {
        $this->assertInstanceOf(AuctionBiddableInterface::class, $this->lot());
        $this->assertInstanceOf(AuctionBiddableInterface::class, $this->lot()->getPiece());
    }

    public function test_lot_stores_bids_and_tracks_highest(): void
    {
        $lot = $this->lot();
        $lot->addBid(new Bid('Budi', 1_000_000));
        $lot->addBid(new Bid('Sari', 1_300_000));

        $this->assertCount(2, $lot->getBids());
        $this->assertSame('Sari', $lot->getHighestBid()->getBidderName());
    }

    public function test_low_bid_is_rejected(): void
    {
        $lot = $this->lot();
        $lot->addBid(new Bid('Budi', 1_000_000));

        $this->expectException(BidTooLowException::class);
        $lot->addBid(new Bid('Sari', 1_000_000));
    }

    public function test_expired_lot_is_closed(): void
    {
        $this->expectException(AuctionClosedException::class);
        $this->lot(true, '-1 hour')->validateBid(2_000_000);
    }

    public function test_setters_validate_input(): void
    {
        $sculpture = new SculptureArt('Patung', 'B', 2021, 1_000_000, 10, 'Kayu');
        $sculpture->setWeightKg(12.5);
        $this->assertSame(12.5, $sculpture->getWeightKg());

        $this->expectException(InvalidArgumentException::class);
        $sculpture->setWeightKg(0);
    }
}
