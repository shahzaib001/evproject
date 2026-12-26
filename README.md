# EV Charger Near Me

Shows working EV chargers near the visitor, starting in Lahore. Built with Laravel 12.

- **Drivers** see a charger only when our team has confirmed that it works, saved its exact location, and checked it in the last 90 days.
- **The team** logs in at `/login` and works through the call list at `/team`.
- A visitor's location stays in their browser. It is never sent to our server.

See `PLAN.md` for the project plan and `DEPLOY.md` to put it online.

## Run it on a computer

    composer install
    cp .env.example .env
    php artisan key:generate
    php artisan migrate
    php artisan chargers:import
    php artisan team:add you@example.com "Your Name"
    php artisan serve

Run the tests with `php artisan test`.

Charger registrations: NEECA public list, file dated 4 December 2026.
Lahore map positions: OpenStreetMap contributors. They are rough until the team confirms them.
