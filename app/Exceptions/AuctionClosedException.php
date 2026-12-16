<?php

namespace App\Exceptions;

class AuctionClosedException extends AuctionException
{
    public function __construct(string $message = 'Lelang sudah ditutup atau waktunya habis.')
    {
        parent::__construct($message);
    }
}
