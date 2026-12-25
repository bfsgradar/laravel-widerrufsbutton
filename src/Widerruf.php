<?php

namespace Bfsgradar\Widerrufsbutton;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Throwable;

class Widerruf extends Model
{
    protected $table = 'widerrufe';

    protected $guarded = [];

    protected $casts = ['eingegangen_at' => 'datetime', 'bestaetigt_at' => 'datetime', 'verdacht' => 'boolean'];

    /** Zeitpunkt des Eingangs für Anzeige und Mail, z. B. „25.12.2026 um 21:30 Uhr“ */
    public function zeitpunkt(): string
    {
        return $this->eingegangen_at->copy()->setTimezone(config('widerruf.timezone'))->format(Texte::t('datumsformat'));
    }

    /** Schickt die Eingangsbestätigung sofort. false, wenn der Versand scheitert; der Widerruf bleibt gespeichert. */
    public function bestaetigen(): bool
    {
        try {
            Mail::to($this->email)->send(new Nachricht($this, 'bestaetigung', Texte::t('mail_betreff', ['vertrag' => $this->vertrag])));
        } catch (Throwable $e) {
            report($e);

            return false;
        }
        $this->forceFill(['bestaetigt_at' => now()])->save();

        return true;
    }
}
