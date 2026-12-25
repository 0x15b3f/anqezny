# Running the test suite

The project ships with 36 feature tests under `tests/Feature`. They boot the real application, hit the real routes and use the seeded data, so a green run means the pages, the auth flows and the rescue-request flows still work end to end.

## What the tests cover

| File | Covers |
| --- | --- |
| `AuthTest` | customer and provider registration, the provider pending-until-approved rule, login, the name in the header, role gates, guest redirects |
| `FlowsTest` | public pages with real data, booking a service, a parts inquiry, a rescue request and its assignment, complaints and reviews, provider status updates, admin approval, the assistant |
| `LocationSharingTest` | the GPS coordinates a rescue request saves, requests without a location, out-of-range coordinates, the OpenStreetMap picker, and the map link on the customer, provider and admin pages |
| `NearbyCentersTest` | every seeded place has coordinates, the centers page, the "nearest" sort and its fallbacks, the provider page and the services map |
| `PasswordResetTest` | the forgot-password link, unknown emails, the stored token hash, the mail-less fallback, a valid token, a reused token, an expired token |

## Run them

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan test
```

Or a single file, or a single test:

```bash
php artisan test tests/Feature/NearbyCentersTest.php
php artisan test --filter=test_nearest_filter_orders_results_by_distance_from_visitor
```

## What you need, and what you do not

- The suite runs on SQLite in memory (`phpunit.xml` sets `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`), so it never touches the MySQL database in `.env`.
- Each test refreshes the schema and seeds it, so no `php artisan migrate` step is needed before running the suite.
- Mail, queues, cache and sessions are set to the in-memory drivers in `phpunit.xml`, so nothing is sent or queued.
- You still need PHP 8.2+ with the extensions the README lists, and Composer 2.

## Adding a test

Put it in `tests/Feature`, extend `Tests\TestCase`, and use the factories under `database/factories` for the accounts you need. Assert on the rendered page with `assertSee` when the test is about what the user sees, and on the database with `assertDatabaseHas` when it is about what was saved.
