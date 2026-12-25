@php($t = fn (string $k, array $w = []) => \Bfsgradar\Widerrufsbutton\Texte::t($k, $w))
{!! $t('mail_inhalt') !!}
- {!! $t('mail_name') !!}: {!! $widerruf->name !!}
- {!! $t('mail_vertrag') !!}: {!! $widerruf->vertrag !!}
- {!! $t('mail_email') !!}: {!! $widerruf->email !!}
- {!! $t('mail_umfang') !!}: {!! $widerruf->umfang ?: $t('mail_alles') !!}
