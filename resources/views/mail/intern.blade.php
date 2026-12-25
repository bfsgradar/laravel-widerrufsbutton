@php($t = fn (string $k, array $w = []) => \Bfsgradar\Widerrufsbutton\Texte::t($k, $w))
{!! $widerruf->zeitpunkt() !!}

@include('widerruf::mail.angaben')

@unless ($widerruf->bestaetigt_at)
{!! $t('intern_offen', ['id' => $widerruf->id]) !!}
@endunless
