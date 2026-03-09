# Old Users Notifier

Secure WordPress plugin for detecting inactive users.

## Features

Tracks last login using wp_login hook

Detects inactive users by configurable days

Role filtering

Date sorting

Admin AJAX (no REST API dependency)

Modern React-based admin interface

## Security

Nonce protected endpoints

Capability checks

WordPress API only

No external requests

No tracking

## Performance

Daily cron cache
Optimized queries for typical WordPress installations

For very large installations (100k+ users), consider implementing a dedicated indexed table for login timestamps.

## License

GPLv2 or later

---

TO RUN:

> composer dump-autoload
> npm install 
> npm run build



