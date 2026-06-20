# Ticket Master

A Laravel-based event discovery app powered by the [Ticketmaster Discovery API v2](https://developer.ticketmaster.com/products-and-docs/apis/discovery-api/v2/).

Built on the [Laravel Livewire Starter Kit](https://github.com/laravel/livewire-starter-kit) — Laravel 13, Livewire 4 Volt, Flux UI 2, TailwindCSS 4, and Fortify auth.

## Features

- **Event Search** — Browse and search events with pagination
- **Event Details** — View event info, venue, date/time, category, and images
- **Ticketmaster Integration** — Live data from the Discovery API
- **Authentication** — Registration, login, email verification, password reset, 2FA
- **Profile Management** — Update name, email, password, appearance settings

## Requirements

- PHP 8.3+
- Node 22+
- Composer 2
- MySQL 8.0+ (or SQLite for development)
- A [Ticketmaster Developer Account](https://developer.ticketmaster.com/) with API key

## Setup

```bash
cp .env.example .env
# Edit .env with your database credentials and Ticketmaster API key

composer setup
# This runs: composer install, key:generate, migrate, npm install, npm run build
```

### Ticketmaster API Key

1. Register at https://developer.ticketmaster.com/
2. Create an app to get your API key and secret
3. Add them to `.env`:

```
TICKETMASTER_KEY=your_api_key_here
TICKETMASTER_SECRET=your_api_secret_here
```

## Development

```bash
composer dev
```

Runs 4 processes concurrently: `php artisan serve`, `queue:listen`, `pail`, and `vite`.

## Testing

```bash
composer test
```

Runs: `pint --test → phpstan → php artisan test`.

Run a single test:

```bash
php artisan test --compact --filter=testName
```

## Code Style

```bash
composer lint        # auto-fix with Pint
composer types:check # PHPStan level 7
```

## Architecture

- **Livewire Volt** — Full-page components in `resources/views/pages/` with `⚡` prefix (PHP + Blade in one file)
- **No HTTP controllers** — Auth via Fortify, pages via Volt
- **Component namespaces** — `pages::` → `resources/views/pages/`, `layouts::` → blade layouts
- **API layer** — `app/Services/TicketmasterService.php` wraps Discovery API v2 endpoints
