<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class EventSearchTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.ticketmaster.key', 'test-key');
    }

    public function test_search_page_renders(): void
    {
        Http::fake([
            'app.ticketmaster.com/*' => Http::response([
                '_embedded' => ['events' => []],
                'page' => ['totalPages' => 0],
            ]),
        ]);

        $this->get(route('events.search'))
            ->assertOk()
            ->assertSee('Search Events');
    }

    public function test_displays_recent_events_on_initial_load(): void
    {
        Http::fake([
            'app.ticketmaster.com/*' => Http::response([
                '_embedded' => [
                    'events' => [
                        ['name' => 'Concert A', 'id' => '1'],
                        ['name' => 'Concert B', 'id' => '2'],
                    ],
                ],
                'page' => ['totalPages' => 1],
            ]),
        ]);

        Livewire::test('pages::events.search')
            ->assertSee('Concert A')
            ->assertSee('Concert B');
    }

    public function test_search_by_keyword(): void
    {
        Http::fake(function ($request) {
            $url = $request->url();

            if (str_contains($url, 'keyword=Rock')) {
                return Http::response([
                    '_embedded' => [
                        'events' => [
                            ['name' => 'Rock Concert', 'id' => '3'],
                        ],
                    ],
                    'page' => ['totalPages' => 1],
                ]);
            }

            return Http::response([
                '_embedded' => ['events' => []],
                'page' => ['totalPages' => 0],
            ]);
        });

        Livewire::test('pages::events.search')
            ->set('keyword', 'Rock')
            ->call('search')
            ->assertSee('Rock Concert');
    }

    public function test_pagination_shows_when_multiple_pages(): void
    {
        Http::fake([
            'app.ticketmaster.com/*' => Http::response([
                '_embedded' => [
                    'events' => [
                        ['name' => 'Event 1', 'id' => '1'],
                    ],
                ],
                'page' => ['totalPages' => 5],
            ]),
        ]);

        Livewire::test('pages::events.search')
            ->assertSee('Page 1 of 5')
            ->assertSee('Next');
    }

    public function test_pagination_previous_disabled_on_first_page(): void
    {
        Http::fake([
            'app.ticketmaster.com/*' => Http::response([
                '_embedded' => [
                    'events' => [
                        ['name' => 'Event 1', 'id' => '1'],
                    ],
                ],
                'page' => ['totalPages' => 3],
            ]),
        ]);

        Livewire::test('pages::events.search')
            ->assertSet('currentPage', 0);
    }

    public function test_navigates_to_next_page(): void
    {
        Http::fake(function ($request) {
            $url = $request->url();

            if (str_contains($url, 'page=1')) {
                return Http::response([
                    '_embedded' => [
                        'events' => [
                            ['name' => 'Page 2 Event', 'id' => '4'],
                        ],
                    ],
                    'page' => ['totalPages' => 3],
                ]);
            }

            return Http::response([
                '_embedded' => [
                    'events' => [
                        ['name' => 'Page 1 Event', 'id' => '1'],
                    ],
                ],
                'page' => ['totalPages' => 3],
            ]);
        });

        Livewire::test('pages::events.search')
            ->call('nextPage')
            ->assertSee('Page 2 Event');
    }

    public function test_shows_empty_state_when_no_results(): void
    {
        Http::fake([
            'app.ticketmaster.com/*' => Http::response([
                '_embedded' => ['events' => []],
                'page' => ['totalPages' => 0],
            ]),
        ]);

        Livewire::test('pages::events.search')
            ->assertSee('No events found');
    }
}
