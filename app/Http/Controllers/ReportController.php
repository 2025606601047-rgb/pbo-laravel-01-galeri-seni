<?php

namespace App\Http\Controllers;

use App\Services\AuctionService;
use App\Services\ReportService;

class ReportController extends Controller
{
    public function index(ReportService $reports, AuctionService $auctions)
    {
        $auctions->closeExpired();

        return view('reports.index', $reports->sales());
    }
}
