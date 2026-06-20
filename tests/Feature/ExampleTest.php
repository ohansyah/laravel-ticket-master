<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_page_returns_a_successful_response(): void
    {
        config()->set('services.ticketmaster.key', 'test-key');

        Http::fake([
            'app.ticketmaster.com/*' => Http::response([
                '_embedded' => [
                    'events' => [
                        [
                            'name' => 'Test Event',
                            'id' => 'Z7r9jZ1AdOkQ',
                            'url' => 'https://www.ticketmaster.com/test',
                            'images' => [
                                ['ratio' => '16_9', 'url' => 'https://example.com/img.jpg', 'width' => 640, 'height' => 360],
                            ],
                            'dates' => [
                                'start' => ['localDate' => '2026-07-15', 'localTime' => '19:30:00'],
                            ],
                            '_embedded' => [
                                'venues' => [
                                    ['name' => 'Test Venue', 'city' => ['name' => 'Test City']],
                                ],
                            ],
                        ],
                    ],
                ],
            ]),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Test Event');
        $response->assertSee('Test Venue');
    }

    public function test_home_page_handles_empty_events_gracefully(): void
    {
        config()->set('services.ticketmaster.key', 'test-key');

        Http::fake([
            'app.ticketmaster.com/*' => Http::response([], 500),
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('No events available right now');
    }
}
