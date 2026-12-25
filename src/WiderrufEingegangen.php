<?php

namespace Bfsgradar\Widerrufsbutton;

/** Wird nach dem Speichern ausgelöst, z. B. um die Bestellung in Ihrer Anwendung zu markieren. */
class WiderrufEingegangen
{
    public function __construct(public Widerruf $widerruf) {}
}
