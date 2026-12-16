<?php

namespace App\Domain;

use App\Exceptions\AuctionClosedException;
use App\Exceptions\BidTooLowException;
use App\Interfaces\AuctionBiddableInterface;
use InvalidArgumentException;

/**
 * Materi 8 - Abstract class (tidak bisa di-instansiasi langsung).
 * Materi 5 - Encapsulation: properti private/protected + getter/setter.
 * Materi 9 - mengimplementasikan AuctionBiddableInterface.
 */
abstract class ArtPiece implements AuctionBiddableInterface
{
    // Materi 10 - static: penghitung objek domain yang sedang hidup
    private static int $alive = 0;

    private float $startingPrice;

    // Materi 4 - Constructor (inisialisasi state) + Destructor
    public function __construct(
        protected string $title,
        protected string $artistName,
        protected int $year,
        float $startingPrice,
        protected float $currentBid = 0,
        protected bool $auctionOpen = false,
    ) {
        $this->setStartingPrice($startingPrice);
        self::$alive++;
    }

    public function __destruct()
    {
        self::$alive--;
    }

    public static function aliveCount(): int
    {
        return self::$alive;
    }

    // Getter & setter (Encapsulation)
    public function getTitle(): string { return $this->title; }
    public function getArtistName(): string { return $this->artistName; }
    public function getYear(): int { return $this->year; }
    public function getStartingPrice(): float { return $this->startingPrice; }
    public function getCurrentBid(): float { return $this->currentBid; }

    public function setStartingPrice(float $price): void
    {
        if ($price <= 0) {
            throw new InvalidArgumentException('Harga awal harus lebih dari 0.');
        }
        $this->startingPrice = $price;
    }

    // Materi 7 - Polymorphism: tiap child punya perhitungan & deskripsi sendiri
    abstract public function calculateInsuranceValue(): float;

    abstract public function getCategoryLabel(): string;

    public function getDescription(): string
    {
        return sprintf('"%s" oleh %s (%d)', $this->title, $this->artistName, $this->year);
    }

    // Implementasi AuctionBiddableInterface
    public function isBiddable(): bool
    {
        return $this->auctionOpen;
    }

    public function getMinimumNextBid(): float
    {
        if ($this->currentBid <= 0) {
            return $this->startingPrice;
        }

        return $this->currentBid + BidIncrementPolicy::minimumIncrement($this->currentBid);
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
