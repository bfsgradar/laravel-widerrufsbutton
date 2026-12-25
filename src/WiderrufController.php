<?php

namespace Bfsgradar\Widerrufsbutton;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Mail;
use Throwable;

class WiderrufController
{
    public function formular(Request $request): Response
    {
        $nutzer = $request->user();

        return $this->seite(['daten' => [
            'name' => $this->zeile($nutzer?->name, 100),
            'vertrag' => $this->zeile($request->query('vertrag'), 100),
            'email' => $this->zeile($nutzer?->email, 200),
            'umfang' => '',
        ]]);
    }

    public function absenden(Request $request): Response
    {
        $daten = [
            'name' => $this->zeile($request->input('name'), 100),
            'vertrag' => $this->zeile($request->input('vertrag'), 100),
            'email' => $this->zeile($request->input('email'), 200),
            'umfang' => mb_substr(trim(preg_replace('/[\x00-\x09\x0b-\x1f\x7f]+/', ' ', str_replace("\r\n", "\n", $this->text($request->input('umfang'))))), 0, 1000),
        ];

        // Ob es den Vertrag gibt, wird absichtlich nicht geprüft: Ein Tippfehler darf den Widerruf nicht verhindern.
        $fehler = [];
        foreach (['name', 'vertrag'] as $feld) {
            if ($daten[$feld] === '') {
                $fehler[$feld] = Texte::t($feld.'_fehlt');
            }
        }
        if (! filter_var($daten['email'], FILTER_VALIDATE_EMAIL, FILTER_FLAG_EMAIL_UNICODE)) {
            $fehler['email'] = Texte::t('email_fehlt');
        }
        if ($fehler) {
            return $this->seite(compact('daten', 'fehler'), 422);
        }

        // Erst speichern, dann mailen. Honeypot und Limit verwerfen nichts, nur die automatische Mail entfällt.
        try {
            $ip = hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'));
            $zuletzt = Widerruf::where('ip_hash', $ip)->where('eingegangen_at', '>', now()->subHour())->count();
            $widerruf = Widerruf::create($daten + [
                'eingegangen_at' => now(),
                'ip_hash' => $ip,
                'verdacht' => $this->text($request->input('website')) !== '' || $zuletzt >= config('widerruf.limit'),
            ]);
        } catch (Throwable $e) {
            report($e);

            return $this->seite(['daten' => $daten, 'stoerung' => Texte::t('stoerung')], 500);
        }

        $bestaetigt = ! $widerruf->verdacht && $widerruf->bestaetigen();
        // Fehler in der internen Meldung oder in Ihren Listenern ändern nichts an der Antwort für den Kunden.
        try {
            $an = config('widerruf.mail_to') ?: config('mail.from.address');
            Mail::to($an)->send(new Nachricht($widerruf, 'intern', Texte::t($bestaetigt ? 'intern_betreff' : 'intern_betreff_offen', ['vertrag' => $widerruf->vertrag])));
        } catch (Throwable $e) {
            report($e);
        }
        try {
            event(new WiderrufEingegangen($widerruf));
        } catch (Throwable $e) {
            report($e);
        }

        return $this->seite(['erfolg' => Texte::t('eingegangen', ['zeit' => $widerruf->zeitpunkt()]).' '
            .Texte::t($bestaetigt ? 'mail_unterwegs' : 'mail_folgt', ['email' => $widerruf->email])]);
    }

    private function seite(array $werte, int $status = 200): Response
    {
        $werte += ['daten' => [], 'fehler' => [], 'erfolg' => null, 'stoerung' => null];

        return response()->view('widerruf::formular', $werte, $status)->header('Cache-Control', 'no-store, private');
    }

    private function text(mixed $wert): string
    {
        return is_string($wert) ? mb_scrub($wert) : '';
    }

    private function zeile(mixed $wert, int $laenge): string
    {
        return mb_substr(trim(preg_replace('/[\x00-\x1f\x7f]+/', ' ', $this->text($wert))), 0, $laenge);
    }
}
