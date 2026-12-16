<?php

namespace Tests\Unit;

use App\Domain\ArtPiece;
use App\Domain\BidIncrementPolicy;
use App\Domain\PaintingArt;
use App\Domain\SculptureArt;
use App\Exceptions\AuctionClosedException;
use App\Exceptions\BidTooLowException;
use PHPUnit\Framework\TestCase;

class ArtPieceTest extends TestCase
{
    public function test_child_classes_are_polymorphic(): void
    {
        $painting = new PaintingArt('Senja', 'A', 2020, 1_000_000, 100, 50, 'Minyak');
        $sculpture = new SculptureArt('Patung', 'B', 2021, 1_000_000, 10, 'Perunggu');

        $this->assertInstanceOf(ArtPiece::class, $painting);
        $this->assertNotEquals($painting->calculateInsuranceValue(), $sculpture->calculateInsuranceValue());
        $this->assertSame('Lukisan', $painting->getCategoryLabel());
        $this->assertSame('Patung', $sculpture->getCategoryLabel());
    }

    public function test_bid_too_low_throws_exception(): void
    {
        $piece = new PaintingArt('Senja', 'A', 2020, 1_000_000, 100, 50, 'Minyak', 0, true);

        $this->expectException(BidTooLowException::class);
        $piece->validateBid(500_000);
    }

    public function test_closed_auction_throws_exception(): void
    {
        $piece = new PaintingArt('Senja', 'A', 2020, 1_000_000, 100, 50, 'Minyak', 0, false);

        $this->expectException(AuctionClosedException::class);
        $piece->validateBid(2_000_000);
    }

    public function test_minimum_next_bid_uses_increment_policy(): void
    {
        $piece = new PaintingArt('Senja', 'A', 2020, 1_000_000, 100, 50, 'Minyak', 2_000_000, true);

        $this->assertSame((float) (2_000_000 + BidIncrementPolicy::minimumIncrement(2_000_000)), $piece->getMinimumNextBid());
    }
}
