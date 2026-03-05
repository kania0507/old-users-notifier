=== Old Users Notifier ===
Contributors: kania0507
Tags: inactive users, last login, security, user management
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 8.0
Stable tag: 1.2.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Detect inactive users securely based on last login date or registration date.

== Description ==

Old Users Notifier tracks user login activity and allows administrators to detect inactive accounts.

WordPress core does not store last login information. This plugin securely saves last login timestamps using the wp_login hook.

Features:

- Tracks last login
- Detects users inactive for X days
- Filter by role
- Sort by date
- Admin AJAX (no REST API exposure)
- Daily cron cache
- Secure uninstall cleanup
- No external API calls

== Installation ==

1. Upload plugin folder to /wp-content/plugins/
2. Activate plugin
3. Go to Admin Menu → Old Users Notifier

== Security ==

- Nonce protected AJAX
- Capability checks
- Sanitized input
- Escaped output
- No tracking
- No external connections

== Changelog ==

= 1.2.0 =
- Added admin-ajax filtering
- Added cron cache + cleanup
- Improved security checks