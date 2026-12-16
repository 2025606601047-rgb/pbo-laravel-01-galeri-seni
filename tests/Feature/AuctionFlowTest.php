<?php

namespace Tests\Feature;

use App\Exceptions\ArtworkNotAvailableException;
use App\Exceptions\BidTooLowException;
use App\Models\Artist;
use App\Models\Artwork;
use App\Models\Certificate;
use App\Models\User;
use App\Services\AuctionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuctionFlowTest extends TestCase
{
    use RefreshDatabase;

    private function artwork(): Artwork
    {
        $artist = Artist::create(['name' => 'Tester']);

        return Artwork::create([
            'artist_id' => $artist->id, 'title' => 'Uji', 'type' => 'painting', 'year' => 2020,
            'starting_price' => 1_000_000, 'width_cm' => 50, 'height_cm' => 50, 'medium' => 'Akrilik',
        ]);
    }

    public function test_valid_bid_updates_price_and_low_bid_is_rejected(): void
    {
        $service = app(AuctionService::class);
        $user = User::factory()->create();
        $auction = $service->openAuction($this->artwork(), now()->addDay());

        $service->placeBid($auction, $user, 1_000_000);
        $this->assertEquals(1_000_000, $auction->fresh()->current_price);

        $this->expectException(BidTooLowException::class);
        $service->placeBid($auction, $user, 1_000_000);
    }

    public function test_closing_auction_issues_certificate_to_winner(): void
    {
        $service = app(AuctionService::class);
        $user = User::factory()->create();
        $artwork = $this->artwork();
        $auction = $service->openAuction($artwork, now()->addDay());
        $service->placeBid($auction, $user, 1_500_000);

        $service->closeAuction($auction);

        $this->assertSame('sold', $artwork->fresh()->status);
        $this->assertSame($user->id, Certificate::where('artwork_id', $artwork->id)->first()->owner_id);
    }

    public function test_artwork_in_auction_cannot_be_auctioned_again(): void
    {
        $service = app(AuctionService::class);
        $artwork = $this->artwork();
        $service->openAuction($artwork, now()->addDay());

        $this->expectException(ArtworkNotAvailableException::class);
        $service->openAuction($artwork->fresh(), now()->addDay());
    }

    public function test_non_admin_cannot_open_admin_pages(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get('/artists')->assertForbidden();
    }
}
