<?php

namespace Tests\Feature;

use App\Services\TicketmasterService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TicketmasterServiceTest extends TestCase
{
    private TicketmasterService $service;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.ticketmaster.key', 'test-api-key');

        $this->service = app(TicketmasterService::class);
    }

    public function test_returns_events_array_on_successful_response(): void
    {
        Http::fake([
            'app.ticketmaster.com/*' => Http::response([
                '_embedded' => [
                    'events' => [
                        ['name' => 'Concert A', 'id' => '1'],
                        ['name' => 'Concert B', 'id' => '2'],
                    ],
                ],
            ]),
        ]);

        $events = $this->service->searchEvents(['countryCode' => 'US', 'size' => 10]);

        $this->assertCount(2, $events);
        $this->assertEquals('Concert A', $events[0]['name']);
    }

    public function test_returns_empty_array_on_api_failure(): void
    {
        Http::fake([
            'app.ticketmaster.com/*' => Http::response(null, 500),
        ]);

        $events = $this->service->searchEvents();

        $this->assertIsArray($events);
        $this->assertEmpty($events);
    }

    public function test_returns_empty_array_when_no_events_in_response(): void
    {
        Http::fake([
            'app.ticketmaster.com/*' => Http::response(['_embedded' => []]),
        ]);

        $events = $this->service->searchEvents();

        $this->assertIsArray($events);
        $this->assertEmpty($events);
    }

    public function test_passes_query_parameters_correctly(): void
    {
        Http::fake(function ($request) {
            $this->assertStringContainsString('countryCode=CA', $request->url());
            $this->assertStringContainsString('size=5', $request->url());
            $this->assertStringContainsString('apikey=test-api-key', $request->url());

            return Http::response(['_embedded' => ['events' => []]]);
        });

        $this->service->searchEvents(['countryCode' => 'CA', 'size' => 5]);
    }

    public function test_throws_when_api_key_is_missing(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        config()->set('services.ticketmaster.key', '');

        app(TicketmasterService::class);
    }
}
