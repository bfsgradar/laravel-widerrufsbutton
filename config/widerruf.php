<?php

return [
    // Name des Unternehmens, erscheint im Formular und in der Eingangsbestätigung
    'shop' => env('WIDERRUF_SHOP', config('app.name')),

    // An diese Adresse geht die interne Meldung über jeden Widerruf. Ohne Wert: MAIL_FROM_ADDRESS
    'mail_to' => env('WIDERRUF_MAIL_TO'),

    // Adresse der Formularseite und Middleware der Routen
    'path' => 'widerruf',
    'middleware' => ['web'],

    // Sprache der Texte: 'de', 'en' oder null für die Sprache der Anwendung
    'locale' => 'de',

    // Eigenes Blade-Layout, z. B. 'layouts.app', und der Name des Abschnitts für den Inhalt.
    // null = mitgelieferte einfache Seite
    'layout' => null,
    'section' => 'content',

    // Zeitzone für Datum und Uhrzeit in Anzeige und Mail
    'timezone' => 'Europe/Berlin',

    // Automatische Mails je IP-Adresse und Stunde. Darüber wird weiter gespeichert, aber nicht mehr automatisch bestätigt.
    'limit' => 10,
];
