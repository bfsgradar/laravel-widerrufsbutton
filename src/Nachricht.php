<?php

namespace Bfsgradar\Widerrufsbutton;

use Illuminate\Mail\Mailable;

/** Bewusst ohne ShouldQueue: Scheitert der Versand, soll der Kunde keine falsche Zusage sehen. */
class Nachricht extends Mailable
{
    public function __construct(public Widerruf $widerruf, public string $vorlage, string $betreff)
    {
        $this->subject($betreff);
    }

    public function build(): static
    {
        return $this->text('widerruf::mail.'.$this->vorlage);
    }
}
