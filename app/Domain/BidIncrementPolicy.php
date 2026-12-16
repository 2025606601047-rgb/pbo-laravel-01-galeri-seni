<?php

namespace App\Domain;

/**
 * Materi 10 - Final class + static method: aturan kenaikan minimum tidak boleh diwarisi.
 */
final class BidIncrementPolicy
{
    public static function minimumIncrement(float $currentPrice): float
    {
        return match (true) {
            $currentPrice < 1_000_000 => 50_000,
            $currentPrice < 10_000_000 => 250_000,
            default => 1_000_000,
        };
    }
}
