# Optional shared hosting

Before deploying a version that collects return dates, apply [the return tracking SQL](../database/003-return-tracking.sql) to the existing database once. It gives older bookings a return date one day after they were created.

To allow duplicate customer display names on an existing database, apply [the customer identity SQL](../database/004-customer-identity.sql) once. This changes the unique account identifier to email. Resolve any duplicate email addresses first so the unique email index can be added.

## Deploy on HostAfrica shared hosting

Upload the **contents** of `public/` to the domain's `public_html/`. Place `app/` and `config/` alongside `public_html/` in the same domain directory. PHP must be able to read both directories. Before a public deployment, remove the demo `INSERT IGNORE INTO users` statement from the SQL you import and delete any existing demo accounts. For a fresh database, select it in phpMyAdmin and import [database/setup.sql](../database/setup.sql). Keep the SQL file, deployment ZIP, and local `.env` outside the web root.

For the DirectAdmin layout `/home/YOUR_ACCOUNT/domains/YOUR_DOMAIN/public_html`, create `/home/YOUR_ACCOUNT/private/openroad-db.php` in File Manager. Set its permissions to `0600` if PHP runs as your hosting account. Use the database hostname, full database name, and dedicated database username from your hosting panel.

```php
<?php

return [
    'DB_HOST' => 'localhost',
    'DB_NAME' => 'YOUR_ACCOUNT_database',
    'DB_USER' => 'YOUR_ACCOUNT_dbuser',
    'DB_PASSWORD' => 'REPLACE_WITH_PRODUCTION_PASSWORD',
];
```

Include `'DB_PORT' => 3306` in the array if you need to specify the port explicitly. The loader uses the environment when all four required variables are set and otherwise looks for this private file.
