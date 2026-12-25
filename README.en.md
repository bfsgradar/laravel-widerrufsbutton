# EU withdrawal button for Laravel

Since 19 June 2026, traders in the EU who let consumers conclude distance contracts online have to offer an electronic withdrawal function ([Directive (EU) 2023/2673](https://eur-lex.europa.eu/eli/dir/2023/2673/oj), new Article 11a of Directive 2011/83/EU; in Germany § 356a BGB). This covers shops, and also many SaaS plans, courses and memberships sold to consumers. This package adds it to Laravel 11, 12 and 13 (PHP 8.2+, MIT).

*[Deutsche Fassung](README.md)*

## Install

```sh
composer require bfsgradar/laravel-widerrufsbutton
php artisan migrate
php artisan vendor:publish --tag=widerruf-config
```

Set `'locale' => 'en'` in `config/widerruf.php` (the default is German; `null` follows the app locale). You can also change `'path'` there. Then add the link to the footer of **every** page:

```blade
<x-widerruf::link />
```

`.env`: `WIDERRUF_SHOP` is your company name, `WIDERRUF_MAIL_TO` receives a notice for each withdrawal.

## What you get

- a form that works without an account, with labelled fields, linked error messages and a status message (no axe findings at 320 and 1280 px)
- a `widerrufe` table with the server time of each withdrawal
- an acknowledgement email with content, date and time
- the event `Bfsgradar\Widerrufsbutton\WiderrufEingegangen` to update your orders
- `php artisan widerruf:liste --offen`: lists withdrawals without an acknowledgement, exit code 1 if there are any; `--bestaetigen=ID` sends it again

Use your own layout with `'layout'` and `'section'`, or publish `widerruf-views` and `widerruf-lang`.

Class, table and option names are German: *Widerruf* = withdrawal, *Vertrag* = contract, *offen* = open, *bestätigen* = confirm.

## Design decisions

- **Store first, then mail.** If the mailer fails, the withdrawal is kept and the page does not promise an email that never left.
- **The mail is not queued,** so the page knows whether it was sent.
- **No CSRF check on submit.** Otherwise a customer whose session expired gets a 419 instead of a withdrawal. The form needs no login and does nothing on behalf of an account.
- **Unknown order numbers are accepted.** A typo must not block a withdrawal.
- **Suspected spam is stored, not dropped.** The honeypot and the limit (10 per IP address and hour) only stop the automatic email. Review these entries promptly. Behind a proxy, configure `trustProxies`.

Tested on 25 December 2026 with Laravel 11.57 and 13.49. Laravel 12 is allowed but was not tested separately.

## Other languages

The wording of the directive in all 24 official EU languages is in [labels.json](https://github.com/bfsgradar/widerrufsbutton/blob/main/README.en.md). National law can require different words.

This is a technical template without warranty, not legal advice. Maintained by [BFSG-Radar](https://bfsgradar.de/?utm_source=github), a German accessibility checker for online shops.
