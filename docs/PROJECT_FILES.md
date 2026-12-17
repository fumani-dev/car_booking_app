# Project file guide

This guide describes the files currently used by OpenRoad SA, a fictional PHP and MySQL car rental demo.

## How a page is assembled

The PHP file under `public/` receives the web request. It starts the app, handles the request and database work, then includes an HTML template from `app/views/`. Templates use shared files from `app/views/partials/` for the page header, navigation, footer, car card and booking form.

For example, the homepage request follows this path:

```text
Browser → public/index.php → app/bootstrap.php → config/database.php
                                  ↓
                           app/views/index.php
                                  ↓
                   app/views/partials/*.php
```

## Top-level files and folders

| File or folder | Responsibility |
| --- | --- |
| `.env` | Local Docker settings and database passwords. Keep it private and out of Git. |
| `.env.example` | Template for creating a local `.env`. |
| `.gitignore` | Keeps local credentials, editor files and logs out of Git. |
| `.dockerignore` | Limits which project files enter the Docker build context. |
| `Dockerfile` | Builds the PHP Apache image and enables MySQLi. |
| `docker-compose.yml` | Runs the PHP site and MySQL, maps the local port, and initializes a fresh database volume. |
| `README.md` | Project overview, local setup and demo account instructions. |
| `app/` | PHP application bootstrap, booking operation and HTML views. |
| `config/` | Database connection configuration. |
| `database/` | Fresh-install schema, demo fleet and Docker database permissions. |
| `docs/` | Supporting project and hosting guides. |
| `private/` | Local hosting credentials. Never upload it inside the public web root or commit it. |
| `public/` | Web document root. Only files here should be served directly to visitors. |

## Public PHP pages

| File | Responsibility |
| --- | --- |
| `public/index.php` | Loads cars, applies type and seat filters, groups the results by type, then renders the fleet page. |
| `public/vehicle.php` | Loads one car by ID, displays its detail page, and accepts that page's booking form submission. |
| `public/login.php` | Displays sign-in and sign-up forms, verifies passwords, creates regular customer accounts and starts authenticated sessions. |
| `public/signout.php` | Ends the current session and returns to the homepage. |
| `public/status.php` | Requires a signed-in customer and loads that customer's booking history. |
| `public/admin/dashboard.php` | Requires an admin session and shows booking status counts and pending requests with review actions. |
| `public/admin/summary.php` | Requires an admin session and lists all booking records. |
| `public/admin/booking_action.php` | Checks approve, decline or returned actions and updates booking status and inventory in a transaction. |
| `public/admin/analytics.php` | Summarizes booking statuses, bookings over the last 30 days and booking demand by car. |
| `public/admin/returns.php` | Lists approved rentals awaiting return and the completed return log. |

## Application files

| File or folder | Responsibility |
| --- | --- |
| `app/bootstrap.php` | Starts the PHP session, provides the shared database connection helper and checks admin access. |
| `app/booking.php` | Validates the requested return date, prevents duplicate same-car requests, and creates pending bookings for signed-in customers. |
| `app/views/index.php` | Homepage markup, car type and seat filters, fleet sections and rental guidance. |
| `app/views/vehicle.php` | Vehicle article, description, price, availability and booking form. |
| `app/views/login.php` | Sign-in and account creation markup. |
| `app/views/analytics.php` | Analytics cards and booking activity charts. |
| `app/views/returns.php` | Switchable awaiting-return list and completed return log. |
| `app/views/bookings.php` | Shared booking table used by customer history and admin pages. Its flags control customer and action columns. |
| `app/views/partials/header.php` | Opens the HTML document, loads shared CSS and JavaScript, and includes navigation. |
| `app/views/partials/navigation.php` | Shared logo and navigation links, with account and admin links shown for the current session. |
| `app/views/partials/footer.php` | Closes the page and displays the demo footer. |
| `app/views/partials/car.php` | One compact fleet card with a link to the vehicle page. |
| `app/views/partials/booking-form.php` | Booking button and messages for success, sign-in requirement and availability. |

## Configuration and database

| File | Responsibility |
| --- | --- |
| `config/database.php` | Reads database settings from the environment or the hosting-only private config file, then opens a MySQLi connection. |
| `database/setup.sql` | Creates the `cars`, `users` and `bookings` tables, adds the demo users, and seeds the fleet and car descriptions. Email identifies accounts uniquely. MySQL runs this automatically only for a fresh Docker volume. |
| `database/003-return-tracking.sql` | Adds requested and actual return dates to an existing bookings table. Run once when upgrading an existing database. |
| `database/004-customer-identity.sql` | Makes email unique and allows customers to share display names. Run once when upgrading an existing database. |
| `scripts/import-sql.sh` | Imports a SQL file into the running Compose database. Defaults to `database/setup.sql`. |
| `database/app-permissions.sh` | Gives the Docker app user only the table permissions the demo needs. |
| `private/openroad-db.php` | Local private database credentials used when environment variables are unavailable. Keep this outside `public/`. |

## Browser assets

| File or folder | Responsibility |
| --- | --- |
| `public/css/style.css` | Shared site styling, homepage, login and vehicle page layouts. |
| `public/css/navigation.css` | Shared responsive navigation styling. |
| `public/css/dashboard.css` | Customer booking table and admin dashboard styling. |
| `public/js/navigation.js` | Mobile menu behavior and sign-out confirmation. |
| `public/js/returns.js` | Switches between the awaiting-return list and return log. |
| `public/images/hero.jpg` | Homepage hero background. |
| `public/images/*.png` | Vehicle images. The filename matches the vehicle name stored in the `cars` table. |

## Guides

| File | Responsibility |
| --- | --- |
| `docs/SETUP.md` | Optional shared hosting instructions. |
| `README.md` | Local setup, demo accounts and links to the project guides. |

## Where to make a change

- Change the homepage's database query or filtering in `public/index.php` and its markup in `app/views/index.php`.
- Change car details in `database/setup.sql` for a fresh install, and update the existing database directly when changing an already-running demo.
- Change the vehicle article in `app/views/vehicle.php`.
- Change booking creation in `app/booking.php` and approval or decline behavior in `public/admin/booking_action.php`.
- Change the shared logo, menu or footer in `app/views/partials/`.
- Change appearance in the matching file under `public/css/`.

Bookings are associated with customers by account ID, and emails identify accounts uniquely. Display names may be shared. Existing databases need the one-time schema updates in `database/003-return-tracking.sql` and `database/004-customer-identity.sql`.

For a local PHP page, use `public/` as the document root. On shared hosting, upload the **contents** of `public/` to `public_html/` and place `app/` and `config/` beside `public_html/`, as described in `SETUP.md`.
