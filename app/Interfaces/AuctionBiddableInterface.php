<?php

namespace App\Interfaces;

/**
 * Materi 9 - Interface: kontrak perilaku untuk objek yang bisa dilelang.
 */
interface AuctionBiddableInterface
{
    public function isBiddable(): bool;

    public function getMinimumNextBid(): float;

    /** @throws \App\Exceptions\AuctionException */
    public function validateBid(float $amount): void;
}
