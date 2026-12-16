<?php

namespace Database\Seeders;

use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Exhibition;
use App\Models\User;
use App\Services\AuctionService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(AuctionService $auctions): void
    {
        User::create(['name' => 'Admin Galeri', 'email' => 'admin@galeri.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Budi Kolektor', 'email' => 'user@galeri.test', 'password' => 'password', 'role' => 'user']);

        $affandi = Artist::create(['name' => 'Raden Wijaya', 'nationality' => 'Indonesia', 'birth_year' => 1975, 'bio' => 'Pelukis ekspresionis kontemporer.']);
        $sari = Artist::create(['name' => 'Sari Anggraini', 'nationality' => 'Indonesia', 'birth_year' => 1982, 'bio' => 'Pematung perunggu dan marmer.']);
        $lee = Artist::create(['name' => 'Daniel Lee', 'nationality' => 'Singapura', 'birth_year' => 1969, 'bio' => 'Pelukis abstrak.']);

        $a1 = Artwork::create(['artist_id' => $affandi->id, 'title' => 'Senja di Pelabuhan', 'type' => 'painting', 'year' => 2019, 'starting_price' => 5_000_000, 'width_cm' => 100, 'height_cm' => 80, 'medium' => 'Cat minyak', 'description' => 'Suasana pelabuhan saat senja.']);
        $a2 = Artwork::create(['artist_id' => $lee->id, 'title' => 'Harmoni Biru', 'type' => 'painting', 'year' => 2021, 'starting_price' => 3_500_000, 'width_cm' => 60, 'height_cm' => 90, 'medium' => 'Akrilik']);
        $a3 = Artwork::create(['artist_id' => $sari->id, 'title' => 'Penari Bayangan', 'type' => 'sculpture', 'year' => 2020, 'starting_price' => 12_000_000, 'weight_kg' => 35, 'material' => 'Perunggu']);
        $a4 = Artwork::create(['artist_id' => $sari->id, 'title' => 'Akar Waktu', 'type' => 'sculpture', 'year' => 2022, 'starting_price' => 4_000_000, 'weight_kg' => 12, 'material' => 'Kayu']);

        $e1 = Exhibition::create(['name' => 'Pameran Nusantara Rupa', 'venue' => 'Galeri Utama', 'start_date' => '2026-12-01', 'end_date' => '2027-01-15', 'description' => 'Pameran karya seniman Asia Tenggara.']);
        $e1->artworks()->attach([$a1->id, $a3->id, $a4->id]);

        $auctions->openAuction($a1, now()->addDays(3));
        $auctions->openAuction($a3, now()->addDays(5));
    }
}
