<?php

namespace App\Services;

use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;

class TicketmasterService
{
    private string $apiKey;

    private string $baseUrl = 'https://app.ticketmaster.com/discovery/v2';

    public function __construct()
    {
        $this->apiKey = (string) config('services.ticketmaster.key');

        if (empty($this->apiKey)) {
            throw new \InvalidArgumentException('Ticketmaster API key is not configured.');
        }
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array<int, array<string, mixed>>|array{events: array<int, array<string, mixed>>, totalPages: int}
     */
    public function searchEvents(array $params = [], bool $returnPage = false): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/events", array_merge(
                ['apikey' => $this->apiKey],
                $params,
            ));

            $response->throw();

            $data = $response->json();

            $events = $data['_embedded']['events'] ?? [];

            if ($returnPage) {
                $page = $data['page'] ?? [];

                return [
                    'events' => $events,
                    'totalPages' => (int) ($page['totalPages'] ?? 0),
                ];
            }

            return $events;
        } catch (RequestException) {
            return $returnPage ? ['events' => [], 'totalPages' => 0] : [];
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function getEvent(string $id): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/events/{$id}", [
                'apikey' => $this->apiKey,
            ]);

            $response->throw();

            return $response->json() ?? [];
        } catch (RequestException) {
            return [];
        }
    }
}
