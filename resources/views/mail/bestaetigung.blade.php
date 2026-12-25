@php($t = fn (string $k, array $w = []) => \Bfsgradar\Widerrufsbutton\Texte::t($k, $w))
{!! $t('mail_anrede', ['name' => $widerruf->name]) !!}

{!! $t('mail_eingang', ['zeit' => $widerruf->zeitpunkt()]) !!}

@include('widerruf::mail.angaben')

{!! $t('mail_weiter') !!}

{!! $t('mail_gruss') !!}
{!! config('widerruf.shop') !!}
