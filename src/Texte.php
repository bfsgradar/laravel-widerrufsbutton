<?php

namespace Bfsgradar\Widerrufsbutton;

class Texte
{
    public static function sprache(): string
    {
        $sprache = substr((string) (config('widerruf.locale') ?: app()->getLocale()), 0, 2);

        return trans()->hasForLocale('widerruf::texte.titel', $sprache) ? $sprache : 'de';
    }

    public static function t(string $schluessel, array $werte = []): string
    {
        return (string) trans('widerruf::texte.'.$schluessel, $werte, self::sprache());
    }
}
