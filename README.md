# ComplianceScanner

A Laravel 11 API that scans a web page for cookie, analytics and personal data form signals, scores the risk from 0 to 100, and generates Turkish KVKK, privacy and cookie policy drafts.

The output is a technical starting point. It is not legal advice.

## Features

- Three detectors: cookie use, Google Analytics or Tag Manager, and forms that collect an email, phone or name.
- Policy drafts in Markdown: `kvkk`, `gizlilik`, `cerez`.
- Sanctum bearer tokens, per-user ownership checks and rate limits (30 scans per minute).

## SSRF protection

The scanner fetches URLs that users supply, so every request passes these checks:

- Only `http` and `https` are accepted. Private, loopback, link-local, multicast, NAT64 and IPv4-mapped addresses are rejected.
- The connection is pinned to the IP that passed the check, so DNS rebinding has no effect.
- Each redirect target is checked before it is requested. The limit is 3 redirects.
- The transfer is aborted after 5 MB.

## Quick start

PHP 8.2 or newer and Composer 2 are required.

```bash
composer install
cp .env.example .env
php artisan key:generate
php -r "touch('database/database.sqlite');"
php artisan migrate --seed
php artisan serve
```

The seeder creates a local user: `test@example.com` with password `password`. Do not seed a production database.

```bash
curl -X POST http://localhost:8000/api/auth/token \
  -H "Accept: application/json" \
  -d email=test@example.com -d password=password
```

[API.md](API.md) lists all endpoints.

## Tests

```bash
php artisan test
```

## Limits

- One page per scan. JavaScript is not executed and links are not followed.
- Scans run inside the HTTP request. There is no queue.
- There is no registration endpoint.

## License

MIT
