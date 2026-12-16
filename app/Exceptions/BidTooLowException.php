<?php

namespace App\Exceptions;

class BidTooLowException extends AuctionException
{
    public function __construct(float $minimum)
    {
        parent::__construct('Penawaran terlalu rendah. Minimal Rp ' . number_format($minimum, 0, ',', '.'));
    }
}
