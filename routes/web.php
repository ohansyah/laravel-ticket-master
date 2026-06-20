<?php

use App\Services\TicketmasterService;
use Illuminate\Support\Facades\Route;

Route::get('/', function (TicketmasterService $service) {
    // cache remember 1 hour
    $events = cache()->remember('events', 3600, function () use ($service) {
        return $service->searchEvents([
            'size' => 12,
            'sort' => 'date,asc',
            'startDateTime' => now()->toIso8601ZuluString(),
        ]);
    });

    return view('welcome', ['events' => $events]);
})->name('home');

Route::livewire('events', 'pages::events.search')->name('events.search');
Route::livewire('events/{id}', 'pages::events.show')->name('events.show');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
