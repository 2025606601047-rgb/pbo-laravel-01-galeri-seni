<?php

namespace App\Domain;

use DateTimeImmutable;
use DateTimeInterface;
use InvalidArgumentException;

/**
 * Objek domain untuk satu penawaran (dipakai oleh AuctionLot -> relasi antarobjek).
 */
class Bid
{
    private float $amount;

    private DateTimeInterface $placedAt;

    public function __construct(private string $bidderName, float $amount, ?DateTimeInterface $placedAt = null)
    {
        $this->setAmount($amount);
        $this->placedAt = $placedAt ?? new DateTimeImmutable();
    }

    public function getBidderName(): string
    {
        return $this->bidderName;
    }

    public function getAmount(): float
    {
        return $this->amount;
    }

    public function setAmount(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Nilai penawaran harus lebih dari 0.');
        }
        $this->amount = $amount;
    }

    public function getPlacedAt(): DateTimeInterface
    {
        return $this->placedAt;
    }
}
