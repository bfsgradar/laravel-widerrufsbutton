<?php

namespace Bfsgradar\Widerrufsbutton;

use Illuminate\Console\Command;

class WiderrufeCommand extends Command
{
    protected $signature = 'widerruf:liste
        {--offen : Nur Widerrufe ohne verschickte Eingangsbestätigung, Exit-Code 1, wenn es welche gibt}
        {--bestaetigen=* : Eingangsbestätigung für diese ID (erneut) senden}';

    protected $description = 'Eingegangene Widerrufe anzeigen und fehlende Eingangsbestätigungen nachsenden';

    public function handle(): int
    {
        if ($ids = $this->option('bestaetigen')) {
            $code = self::SUCCESS;
            foreach ($ids as $id) {
                $ok = Widerruf::find($id)?->bestaetigen();
                $ok ? $this->info("$id: Eingangsbestätigung gesendet") : $this->error("$id: ".($ok === null ? 'nicht gefunden' : 'Versand gescheitert, siehe Log'));
                $code = $ok ? $code : self::FAILURE;
            }

            return $code;
        }

        $zeilen = Widerruf::query()->when($this->option('offen'), fn ($q) => $q->whereNull('bestaetigt_at'))->latest('eingegangen_at')->limit(200)->get();
        $this->table(['ID', 'Eingang', 'Name', 'Vertrag', 'E-Mail', 'Bestätigung'], $zeilen->map(fn (Widerruf $w) => [
            $w->id, $w->zeitpunkt(), $w->name, $w->vertrag, $w->email,
            $w->bestaetigt_at ? 'gesendet' : ($w->verdacht ? 'offen, bitte prüfen' : 'OFFEN'),
        ]));

        return $this->option('offen') && $zeilen->isNotEmpty() ? self::FAILURE : self::SUCCESS;
    }
}
