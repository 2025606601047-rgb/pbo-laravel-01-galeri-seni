<?php

namespace App\Exceptions;

class ArtworkNotAvailableException extends AuctionException
{
    public function __construct()
    {
        parent::__construct('Karya seni tidak tersedia untuk dilelang (sedang dilelang atau sudah terjual).');
    }
}
