<?php

use App\Services\TicketmasterService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Search Events')] #[Layout('layouts::public')] class extends Component
{
    public string $keyword = '';

    public array $events = [];

    public int $currentPage = 0;

    public int $totalPages = 0;

    public function mount(TicketmasterService $service): void
    {
        $this->loadEvents($service);
    }

    public function search(TicketmasterService $service): void
    {
        $this->currentPage = 0;
        $this->loadEvents($service);
    }

    public function previousPage(TicketmasterService $service): void
    {
        if ($this->currentPage > 0) {
            $this->currentPage--;
            $this->loadEvents($service);
        }
    }

    public function nextPage(TicketmasterService $service): void
    {
        $this->currentPage++;
        $this->loadEvents($service);
    }

    private function loadEvents(TicketmasterService $service): void
    {
        $params = [
            'size' => 12,
            'page' => $this->currentPage,
            'sort' => 'date,asc',
        ];

        if (filled($this->keyword)) {
            $params['keyword'] = $this->keyword;
        }

        $cacheKey = 'events_search_' . md5(json_encode($params));
        
        $params['startDateTime'] = now()->toIso8601String();
        $data = cache()->remember($cacheKey, 3600, function () use ($service, $params) {
            return $service->searchEvents($params, returnPage: true);
        });

        $this->events = $data['events'];
        $this->totalPages = $data['totalPages'];
    }
}; ?>

<div class="min-h-screen flex flex-col">
    <main class="flex-1 px-6 lg:px-10 py-8 lg:py-12">
        <div class="max-w-6xl mx-auto">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}"
                    class="text-sm text-zinc-400 dark:text-zinc-600 hover:text-zinc-600 dark:hover:text-zinc-400 transition-colors">
                    &larr; Home
                </a>
                <h1 class="text-3xl lg:text-4xl font-medium tracking-tight mt-2 mb-6">
                    Search Events
                </h1>

                <form wire:submit="search" class="max-w-md mx-auto flex gap-3">
                    <flux:input wire:model="keyword" placeholder="Search by keyword..." class="flex-1" />
                    <flux:button type="submit" variant="primary">
                        Search
                    </flux:button>
                </form>
            </div>

            @if (empty($events))
                <div class="text-center py-20">
                    <p class="text-zinc-400 dark:text-zinc-600">No events found.</p>
                </div>
            @else
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($events as $event)
                        <a href="{{ route('events.show', $event['id']) }}" wire:navigate
                            class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 dark:hover:border-zinc-700 transition-colors bg-white dark:bg-zinc-900/50">
                            <div class="aspect-[16/9] overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                                @php
                                    $image = collect($event['images'] ?? [])
                                        ->first(fn ($img) => ($img['ratio'] ?? null) === '16_9');
                                @endphp
                                @if ($image)
                                    <img src="{{ $image['url'] }}" alt="{{ $event['name'] ?? '' }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                        loading="lazy">
                                @endif
                            </div>
                            <div class="flex-1 flex flex-col gap-1.5 p-4">
                                <h2
                                    class="font-medium leading-snug group-hover:text-zinc-600 dark:group-hover:text-zinc-300 transition-colors">
                                    {{ $event['name'] ?? 'Untitled Event' }}
                                </h2>
                                @php
                                    $venue = $event['_embedded']['venues'][0] ?? null;
                                    $date = $event['dates']['start']['localDate'] ?? null;
                                @endphp
                                @if ($date)
                                    <p class="text-sm text-zinc-500 dark:text-zinc-400">
                                        {{ \Carbon\Carbon::parse($date)->format('M j, Y') }}
                                    </p>
                                @endif
                                @if ($venue)
                                    <p class="text-sm text-zinc-400 dark:text-zinc-500 mt-auto pt-1">
                                        {{ $venue['name'] }}
                                        @if ($venue['city']['name'] ?? null)
                                            &middot; {{ $venue['city']['name'] }}
                                        @endif
                                    </p>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($totalPages > 1)
                    <nav class="flex items-center justify-center gap-6 mt-12">
                        <button wire:click="previousPage" @if ($currentPage === 0) disabled @endif
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-zinc-200 dark:border-zinc-800 text-sm transition-colors disabled:opacity-40 disabled:cursor-not-allowed hover:border-zinc-400 dark:hover:border-zinc-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                            Previous
                        </button>

                        <span class="text-sm text-zinc-500 dark:text-zinc-400">
                            Page {{ $currentPage + 1 }} of {{ $totalPages }}
                        </span>

                        <button wire:click="nextPage" @if ($currentPage >= $totalPages - 1) disabled @endif
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full border border-zinc-200 dark:border-zinc-800 text-sm transition-colors disabled:opacity-40 disabled:cursor-not-allowed hover:border-zinc-400 dark:hover:border-zinc-600">
                            Next
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </nav>
                @endif
            @endif
        </div>
    </main>

    <footer class="w-full px-6 lg:px-10 py-5 text-center">
        <p class="text-xs text-zinc-400 dark:text-zinc-600">
            Powered by Ticketmaster Discovery API
        </p>
    </footer>
</div>