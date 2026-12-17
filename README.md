# OpenRoad SA

A fictional car rental demo built with PHP and MySQL. Use sample details when signing up. Bookings stay in the demo database.

## Run locally

Install Docker with the Compose plugin. If you do not have a local `.env` yet, copy the template.

```sh
cp .env.example .env
chmod 600 .env
openssl rand -hex 24
openssl rand -hex 24
```

Set `DB_PASSWORD` and `MYSQL_ROOT_PASSWORD` to the two independently generated values. Use letters, digits, and underscores for `DB_NAME` and `DB_USER`. Keep `.env` local. Keep the current credentials if you already have a MySQL volume.

```sh
docker compose up --build -d
```

Open [OpenRoad SA](http://localhost:8080). The demo listens on this computer only. If port 8080 is busy, set `APP_PORT` in `.env`, rerun Compose and use that port in the links below. MySQL creates the database, seeds the fleet, and grants the app account access to the tables it uses when it initializes a fresh volume.

To stop the services, run:

```sh
docker compose down
```

The `mysql_data` volume preserves data between runs. MySQL runs `database/setup.sql` and `database/app-permissions.sh` only when initializing an empty volume. Editing the seed file does not update an existing database.

Use `sh scripts/import-sql.sh` to import `database/setup.sql` into the running Compose database, or pass a SQL file path to import another file. For an existing database, apply [the return tracking update](database/003-return-tracking.sql) once before deploying this version with `sh scripts/import-sql.sh database/003-return-tracking.sql`. Existing bookings receive a default return date one day after their booking timestamp. The return tracking update is a one-time migration.

For an existing database, apply [the customer identity update](database/004-customer-identity.sql) once to allow customers to share a display name while keeping email unique. When upgrading from the older schema, run migrations `003` then `004`, once each.

## Try the booking flow

The local demo includes two accounts. Remove these accounts before making the site public.

| Email | Password | Role |
| --- | --- | --- |
| `admin@test.com` | `admin123` | Admin |
| `demo@test.com` | `demo123` | Client |

1. [Log in](http://localhost:8080/login.php) as the client, choose **View Car**, then **Book Now**.
2. Sign out and log in as the admin to review the request on the [dashboard](http://localhost:8080/admin/dashboard.php).
3. Sign back in as the client to check [My bookings](http://localhost:8080/status.php).

## Where to make changes

- `public/` contains each page’s PHP logic, styles, images and scripts.
- `app/views/` contains the matching HTML templates. The customer and admin pages share `bookings.php`. Shared elements live in `partials/`.
- `app/bootstrap.php` starts sessions and provides the database and admin helpers.
- `app/booking.php` handles requests submitted from the vehicle page.
- `public/admin/dashboard.php` shows booking status counts and pending booking actions.
- `public/admin/analytics.php` summarizes booking statuses, recent activity and demand by car.
- `public/admin/returns.php` lists approved rentals awaiting return and the completed return log.
- `database/setup.sql` creates the demo fleet. Connection settings are loaded by `config/database.php`.

To change the fleet filters, start with [public/index.php](public/index.php) and [its template](app/views/index.php).

See the [project file guide](docs/PROJECT_FILES.md) for a file-by-file explanation and request flow. Optional shared hosting instructions are in [docs/SETUP.md](docs/SETUP.md).

## Checks

Run `docker compose config -q` with your local environment configured to validate Compose. Use the booking flow above for database integration testing.
# car_booking_app
# car_booking_app
# car_booking_app
# car_booking_app
