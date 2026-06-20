<?php

use App\Services\TicketmasterService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Event Details')] #[Layout('layouts::public')] class extends Component {
    public array $event = [];

    public bool $notFound = false;

    public function mount(string $id, TicketmasterService $service): void
    {
        $data = $service->getEvent($id);

        if (empty($data)) {
            $this->notFound = true;

            return;
        }

        $this->event = $data;
    }
}; ?>

<div class="min-h-screen flex flex-col">
    <header class="w-full px-6 lg:px-10 py-5">
    @if (Route::has('login'))
        <nav class="flex items-center justify-end gap-4 text-sm">
            @auth
                <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 rounded-full border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 dark:hover:border-zinc-600 transition-colors">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="hover:text-zinc-500 dark:hover:text-zinc-400 transition-colors">
                    Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-full border border-zinc-200 dark:border-zinc-800 hover:border-zinc-400 dark:hover:border-zinc-600 transition-colors">
                        Register
                    </a>
                @endif
            @endauth
        </nav>
    @endif
</header>

<main class="flex-1 px-6 lg:px-10 py-8 lg:py-12">
    <div class="max-w-4xl mx-auto">
        <a href="{{ route('events.search') }}" wire:navigate class="inline-flex items-center gap-1.5 text-sm text-zinc-400 dark:text-zinc-600 hover:text-zinc-600 dark:hover:text-zinc-400 transition-colors mb-8">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Back to events
        </a>

        @if ($notFound)
            <div class="text-center py-20">
                <p class="text-zinc-400 dark:text-zinc-600">Event not found.</p>
            </div>
        @else
            @php
                $image = collect($this->event['images'] ?? [])
                    ->first(fn ($img) => ($img['ratio'] ?? null) === '16_9');
                $venue = $this->event['_embedded']['venues'][0] ?? null;
                $date = $this->event['dates']['start']['localDate'] ?? null;
                $time = $this->event['dates']['start']['localTime'] ?? null;
                $classification = $this->event['classifications'][0] ?? null;
                $segment = $classification['segment']['name'] ?? null;
                $genre = $classification['genre']['name'] ?? null;
            @endphp

            @if ($image)
                <div class="aspect-[16/9] overflow-hidden rounded-2xl bg-zinc-100 dark:bg-zinc-800 mb-8">
                    <img
                        src="{{ $image['url'] }}"
                        alt="{{ $this->event['name'] ?? '' }}"
                        class="w-full h-full object-cover"
                    >
                </div>
            @endif

            <h1 class="text-3xl lg:text-4xl font-medium tracking-tight mb-6">
                {{ $this->event['name'] ?? 'Untitled Event' }}
            </h1>

            <div class="grid gap-6 sm:grid-cols-2 mb-8">
                @if ($date)
                    <div>
                        <p class="text-xs font-medium text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1">Date</p>
                        <p class="text-zinc-900 dark:text-zinc-100">
                            {{ \Carbon\Carbon::parse($date)->format('l, F j, Y') }}
                            @if ($time)
                                <span class="text-zinc-500 dark:text-zinc-400">at {{ \Carbon\Carbon::parse($time)->format('g:i A') }}</span>
                            @endif
                        </p>
                    </div>
                @endif

                @if ($venue)
                    <div>
                        <p class="text-xs font-medium text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1">Venue</p>
                        <p class="text-zinc-900 dark:text-zinc-100">{{ $venue['name'] }}</p>
                        @if ($venue['city']['name'] ?? null)
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $venue['city']['name'] }}
                                @if ($venue['state']['stateCode'] ?? null)
                                    , {{ $venue['state']['stateCode'] }}
                                @endif
                            </p>
                        @endif
                    </div>
                @endif

                @if ($segment || $genre)
                    <div>
                        <p class="text-xs font-medium text-zinc-400 dark:text-zinc-500 uppercase tracking-wider mb-1">Category</p>
                        <p class="text-zinc-900 dark:text-zinc-100">
                            {{ collect([$segment, $genre])->filter()->join(' / ') }}
                        </p>
                    </div>
                @endif
            </div>

            @if ($this->event['url'] ?? null)
                <a
                    href="{{ $this->event['url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-900 hover:bg-zinc-800 dark:hover:bg-zinc-200 transition-colors text-sm font-medium"
                >
                    Get tickets
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
                    </svg>
                </a>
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
