<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen flex flex-col bg-white dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased">
        <main class="flex-1 px-6 lg:px-10 py-12 lg:py-16">
            <div class="max-w-6xl mx-auto">
                <div class="text-center mb-8">
                    <h1 class="text-4xl lg:text-5xl font-medium tracking-tight mb-3">
                        {{ config('app.name', 'Laravel') }}
                    </h1>
                </div>

                <div class="flex items-center justify-between mb-8">
                    <p class="text-lg text-zinc-500 dark:text-zinc-400">
                        Discover concerts, sports, theatre, and more.
                    </p>
                    <a href="{{ route('events.search') }}" wire:navigate class="text-sm text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-300 transition-colors">
                        Browse all &rarr;
                    </a>
                </div>

                @if (empty($events))
                    <div class="text-center py-20">
                        <p class="text-zinc-400 dark:text-zinc-600">No events available right now.</p>
                    </div>
                @else
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($events as $event)
                            <a
                                href="{{ route('events.show', $event['id']) }}"
                                wire:navigate
                                class="group flex flex-col overflow-hidden rounded-2xl border border-zinc-200 dark:border-zinc-800 hover:border-zinc-300 dark:hover:border-zinc-700 transition-colors bg-white dark:bg-zinc-900/50"
                            >
                                <div class="aspect-[16/9] overflow-hidden bg-zinc-100 dark:bg-zinc-800">
                                    @php
                                        $image = collect($event['images'] ?? [])
                                            ->first(fn ($img) => ($img['ratio'] ?? null) === '16_9');
                                    @endphp
                                    @if ($image)
                                        <img
                                            src="{{ $image['url'] }}"
                                            alt="{{ $event['name'] ?? '' }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                            loading="lazy"
                                        >
                                    @endif
                                </div>
                                <div class="flex-1 flex flex-col gap-1.5 p-4">
                                    <h2 class="font-medium leading-snug group-hover:text-zinc-600 dark:group-hover:text-zinc-300 transition-colors">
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
                @endif
            </div>
        </main>

        <footer class="w-full px-6 lg:px-10 py-5 text-center">
            <p class="text-xs text-zinc-400 dark:text-zinc-600">
                Powered by Ticketmaster Discovery API
            </p>
        </footer>
    </body>
</html>
