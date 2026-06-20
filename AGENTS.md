<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

## Package Versions

- php 8.3
- laravel/framework v13
- laravel/fortify v1
- livewire/livewire v4
- livewire/flux v2
- laravel/pint v1
- phpunit/phpunit v12
- tailwindcss v4
- larastan/larastan v3
- laravel/boost v2

## Skills Activation

Domain skills live in `.agents/skills/`. Activate the matching skill when working in that domain.

## Boost MCP Tools

- `database-query` / `database-schema` for read-only DB inspection
- `get-absolute-url` before sharing a URL
- `browser-logs` for frontend JS errors
- `search-docs` before making code changes (pass `packages` array to scope)

## Composer Scripts

- `composer dev` — runs 4 concurrent processes: `php artisan serve`, `queue:listen`, `pail`, `npm run dev`
- `composer test` — runs: `config:clear → lint:check → types:check → php artisan test`
- `composer lint` — `pint --parallel`
- `composer lint:check` — `pint --parallel --test`
- `composer types:check` — `phpstan analyse`
- `composer setup` — full new-dev setup (composer install, .env, key, migrate, npm install+build)
- Post-update runs `php artisan boost:update`

## Architecture

- **Livewire Volt**: Full-page components use `⚡` prefix in `.blade.php` files (PHP + Blade in one file). Component namespace `pages::` maps to `resources/views/pages/`.
- **No HTTP controllers**: Auth is entirely Fortify. Pages are Volt components. Only base `Controller.php` + Fortify action classes exist.
- **Layout namespaces**: `layouts::` → blade layouts, `components::` → blade components.
- **DB**: Local = MySQL (`laravel_ticket_master`), Test = SQLite `:memory:` (see `phpunit.xml`).
- **Session/Queue/Cache**: All configured as `database` driver.
- **Fortify features**: registration, password reset, email verification, 2FA (confirm + confirmPassword).

## Testing

- `TestCase::skipUnlessFortifyHas($feature)` helper skips tests when a Fortify feature is disabled.
- Livewire component tests: `Livewire::test('pages::settings.profile')->set('name', ...)->call('updateProfileInformation')`.
- All feature tests use `RefreshDatabase`.
- Run minimal: `php artisan test --compact --filter=testName`.

## CI

- Matrix: PHP 8.3 / 8.4 / 8.5.
- Flux UI license credentials (`FLUX_USERNAME` / `FLUX_LICENSE_KEY`) required for `composer install`.
- Order: `cp .env.example .env && php artisan key:generate && npm run build && composer types:check && php artisan test`.

## Pint

```bash
vendor/bin/pint --dirty --format agent   # auto-fix before finalizing
composer lint                              # full project lint
```

## Ticketmaster Discovery API v2

- **Root**: `https://app.ticketmaster.com/discovery/v2/`
- **Auth**: API key via `apikey` query param. Keys in `.env` as `TICKETMASTER_KEY`, `TICKETMASTER_SECRET`.
- **Rate limits**: 5,000 calls/day, 5 req/sec. Deep paging: `size × page < 1000`.
- **Sources**: `ticketmaster`, `universe`, `frontgate`, `tmr` (default: all).

| Endpoint | Path |
|---|---|
| Event Search | `GET /events` |
| Event Details | `GET /events/{id}` |
| Event Images | `GET /events/{id}/images` |
| Attraction Search | `GET /attractions` |
| Attraction Details | `GET /attractions/{id}` |
| Venue Search | `GET /venues` |
| Venue Details | `GET /venues/{id}` |
| Classification Search | `GET /classifications` |
| Suggest | `GET /suggest` |

Key query params: `keyword`, `geoPoint`, `radius`/`unit`, `source`, `locale`, `countryCode`, `stateCode`, `classificationName`/`classificationId`, `segmentId`, `genreId`, `subGenreId`, `dmaId`, `marketId`, `attractionId`, `venueId`, `startDateTime`/`endDateTime`, `localStartDateTime`/`localStartEndDateTime`, `onsaleStartDateTime`/`onsaleEndDateTime`, `sort`, `size`/`page`, `includeTBA`/`includeTBD`/`includeTest`, `preferredCountry`.

Response format: HAL+JSON (`_links`, `_embedded`).

</laravel-boost-guidelines>
