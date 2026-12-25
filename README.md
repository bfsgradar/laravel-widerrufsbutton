# Widerrufsbutton für Laravel (§ 356a BGB)

Elektronische Widerrufsfunktion für Shops, SaaS, Kurse und Abos auf Laravel: Footer-Link „Vertrag widerrufen“, barrierefreies Formular, Speicherung mit Zeitstempel, sofortige Eingangsbestätigung per E-Mail. Für Laravel 11, 12 und 13, PHP ab 8.2, MIT-Lizenz. *[English summary below](#english)*

## Einbauen

```sh
composer require bfsgradar/laravel-widerrufsbutton
php artisan migrate
```

Dann den Link in den Footer **jeder** Seite setzen:

```blade
<x-widerruf::link />
```

Das Formular liegt unter `/widerruf`. In der `.env`:

```ini
WIDERRUF_SHOP="Ihr Unternehmen"
WIDERRUF_MAIL_TO=service@ihr-shop.de   # interne Meldung, sonst MAIL_FROM_ADDRESS
```

Der Link ist ab Werk als Button hervorgehoben, weil ein grauer Textlink zwischen AGB und Impressum [bereits abgemahnt wurde](https://bfsgradar.de/ratgeber/widerrufsbutton-onlineshop?utm_source=github#hervorheben). Mit `class` oder `style` ersetzen Sie die Gestaltung.

## Anpassen

```sh
php artisan vendor:publish --tag=widerruf-config   # Layout, Pfad, Sprache, Limit
php artisan vendor:publish --tag=widerruf-views    # Formular und Mails
php artisan vendor:publish --tag=widerruf-lang     # Texte, z. B. „Kundennummer“ statt „Bestell- oder Vertragsnummer“
```

- **Eigenes Layout:** `'layout' => 'layouts.app'` und bei Bedarf `'section'`. Layouts als Blade-Komponente (`{{ $slot }}`): Views veröffentlichen und das Formular einsetzen.
- **Vorausfüllen:** `route('widerruf', ['vertrag' => $order->number])`. Name und E-Mail angemeldeter Nutzer sind eingetragen, änderbar bleibt alles.
- **Bestellung markieren:** Auf das Ereignis `Bfsgradar\Widerrufsbutton\WiderrufEingegangen` hören; es enthält den gespeicherten Widerruf.
- **Hinter einem Proxy:** In Laravel `trustProxies` einrichten, sonst zählt das Limit alle Kunden als eine Adresse.

## Offene Fälle überwachen

```sh
php artisan widerruf:liste                     # alle Widerrufe
php artisan widerruf:liste --offen             # ohne Eingangsbestätigung, Exit-Code 1, wenn es welche gibt
php artisan widerruf:liste --bestaetigen=17    # Bestätigung (erneut) senden
```

## Entscheidungen im Code

- **Erst speichern, dann mailen.** Scheitert das Speichern, sieht der Kunde einen Fehler. Scheitert nur die Mail, bleibt der Widerruf erhalten, und die Seite verspricht keine Mail, die nicht kommt.
- **Kein Versand über die Queue.** Sonst wüsste die Seite nicht, ob die Bestätigung verschickt wurde.
- **Keine CSRF-Prüfung beim Absenden.** Sonst endet der Widerruf mit Fehler 419, wenn das Formular länger offen war als die Sitzung. Das Formular braucht keine Anmeldung und führt nichts im Namen eines Kontos aus.
- **Unbekannte Nummern werden angenommen.** Ein Tippfehler darf den Widerruf nicht verhindern.
- **Spam-Verdacht löscht nichts.** Honeypot und Limit (10 je IP-Adresse und Stunde) stoppen nur die automatische Mail. **Diese Fälle müssen Sie zeitnah selbst prüfen und bestätigen.**
- **Personenbezogene Daten:** Die Tabelle `widerrufe` gehört in Ihre Datenschutzerklärung und Ihr Löschkonzept. Die IP-Adresse wird nur als Hashwert gespeichert.

## Geprüft

Am 25.12.2026 in neuen Projekten mit Laravel 11.57 und 13.49: Formular, Fehlermeldungen und Erfolgsseite im Browser bei 320 und 1280 px ohne axe-Fund, dazu Mailausfall, Datenbankausfall, abgelaufene Sitzung sowie Config-, Route- und View-Cache. Laravel 12 ist freigegeben, aber nicht einzeln getestet. Tests: `composer install && composer test`.

Ihre fertige Seite prüft der kostenlose [Widerrufsbutton-Prüfer](https://bfsgradar.de/tools/widerrufsbutton-pruefen?utm_source=github), für localhost und CI gibt es [pruefen.mjs](https://github.com/bfsgradar/widerrufsbutton#selbsttest-für-jeden-shop-localhost-staging-ci). Ob Sie den Button brauchen und was für digitale Angebote gilt, steht im [Ratgeber](https://bfsgradar.de/ratgeber/widerrufsbutton-onlineshop?utm_source=github#digital).

## English

EU withdrawal button (Directive (EU) 2023/2673, Article 11a) for Laravel 11 to 13: footer link, accessible form, timestamped storage and an acknowledgement email. Install as above and set `'locale' => 'en'` in `config/widerruf.php`. German and English texts are included. National law can require different words; the wording of the directive in all 24 EU languages is in [labels.json](https://github.com/bfsgradar/widerrufsbutton/blob/main/README.en.md).

## Hinweis

Technische Vorlage ohne Gewähr und keine Rechtsberatung. Texte und Ablauf stimmen Sie mit Ihrem Rechtstexte-Anbieter ab. In Österreich gilt § 13a FAGG; dort heißt das Widerrufsrecht Rücktrittsrecht, passen Sie die Texte über `widerruf-lang` an.

Gepflegt von [BFSG-Radar](https://bfsgradar.de/?utm_source=github). Fehler bitte als Issue melden.
