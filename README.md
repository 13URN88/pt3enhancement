# Final Enhancement

For a fresh checkout, copy `core/database.example.php` to `core/database.php` and set the MySQL database name, username, and password for your environment. The filled-in configuration stays local.

Create `core/turnstile.php` with the `TURNSTILE_SITE_KEY`, `TURNSTILE_SECRET`, and `TURNSTILE_HOSTNAME` constants for the host serving Enhancement. Keep this file with the deployment configuration.
