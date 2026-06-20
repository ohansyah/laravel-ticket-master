<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class EventDetailTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.ticketmaster.key', 'test-key');
    }

    public function test_shows_event_details(): void
    {
        Http::fake([
            'app.ticketmaster.com/*/events/test-id*' => Http::response([
                'name' => 'Big Concert',
                'id' => 'test-id',
                'url' => 'https://www.ticketmaster.com/big-concert',
                'images' => [
                    ['ratio' => '16_9', 'url' => 'https://example.com/img.jpg', 'width' => 640, 'height' => 360],
                ],
                'dates' => [
                    'start' => ['localDate' => '2026-07-15', 'localTime' => '19:30:00'],
                ],
                '_embedded' => [
                    'venues' => [
                        ['name' => 'Madison Square Garden', 'city' => ['name' => 'New York'], 'state' => ['stateCode' => 'NY']],
                    ],
                ],
                'classifications' => [
                    ['segment' => ['name' => 'Music'], 'genre' => ['name' => 'Rock']],
                ],
            ]),
        ]);

        Livewire::test('pages::events.show', ['id' => 'test-id'])
            ->assertSee('Big Concert')
            ->assertSee('Madison Square Garden')
            ->assertSee('New York')
            ->assertSee('Music')
            ->assertSee('Rock')
            ->assertSee('Get tickets');
    }

    public function test_shows_not_found_for_invalid_id(): void
    {
        Http::fake([
            'app.ticketmaster.com/events/invalid*' => Http::response(null, 404),
        ]);

        Livewire::test('pages::events.show', ['id' => 'invalid'])
            ->assertSee('Event not found');
    }
}
