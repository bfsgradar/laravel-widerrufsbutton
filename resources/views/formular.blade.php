@extends(config('widerruf.layout') ?: 'widerruf::layout')
@php($t = fn (string $k, array $w = []) => \Bfsgradar\Widerrufsbutton\Texte::t($k, $w))
@section('title', ($fehler ? $t('fehler_titel') : '').$t('titel'))
@section(config('widerruf.section'))
<div class="widerruf-seite" lang="{{ \Bfsgradar\Widerrufsbutton\Texte::sprache() }}">
<style>
.widerruf-seite{max-width:36rem;margin:0 auto;font:1rem/1.5 system-ui,sans-serif;color:#1a1a1a;background:#fff}
.widerruf-seite h1{font-size:1.75rem;line-height:1.25;margin:0 0 1rem}
.widerruf-seite label{display:block;margin-top:1rem;font-weight:600}
.widerruf-seite input,.widerruf-seite textarea{box-sizing:border-box;width:100%;min-height:44px;padding:.5rem;font:inherit;color:inherit;background:#fff;border:1px solid #595959}
.widerruf-seite button{margin-top:1.25rem;min-height:44px;padding:.5rem 1.25rem;font:inherit;font-weight:600;color:#fff;background:#1a56db;border:0;cursor:pointer}
.widerruf-seite .widerruf-fehler,.widerruf-seite .widerruf-fehler a{color:#b00020}
.widerruf-seite :focus-visible{outline:3px solid #1a56db;outline-offset:2px}
</style>
<h1>{{ $t('titel') }}</h1>
@if ($erfolg)
<p role="status">{{ $erfolg }}</p>
@else
<p>{{ $t('einleitung', ['shop' => config('widerruf.shop')]) }}</p>
@if ($stoerung)
<p class="widerruf-fehler" role="alert">{{ $stoerung }}</p>
@endif
@if ($fehler)
<div class="widerruf-fehler" role="alert"><p><strong>{{ $t('fehler_liste') }}</strong></p><ul>@foreach ($fehler as $feld => $text)<li><a href="#widerruf-{{ $feld }}">{{ $text }}</a></li>@endforeach</ul></div>
@endif
<form method="post" action="{{ route('widerruf.absenden') }}" novalidate>
@foreach (['name' => 'name', 'vertrag' => 'off', 'email' => 'email'] as $feld => $auto)
<label for="widerruf-{{ $feld }}">{{ $t($feld) }}</label>
<input id="widerruf-{{ $feld }}" name="{{ $feld }}" type="{{ $feld === 'email' ? 'email' : 'text' }}" value="{{ $daten[$feld] ?? '' }}" autocomplete="{{ $auto }}" required @isset($fehler[$feld]) aria-invalid="true" aria-describedby="widerruf-{{ $feld }}-fehler" @endisset>
@isset($fehler[$feld])
<p class="widerruf-fehler" id="widerruf-{{ $feld }}-fehler">{{ $fehler[$feld] }}</p>
@endisset
@endforeach
<label for="widerruf-umfang">{{ $t('umfang') }}</label>
<textarea id="widerruf-umfang" name="umfang" rows="3">{{ $daten['umfang'] ?? '' }}</textarea>
<div hidden><label for="widerruf-website">{{ $t('leer_lassen') }}</label><input id="widerruf-website" name="website" tabindex="-1" autocomplete="off"></div>
<button type="submit">{{ $t('button') }}</button>
</form>
@endif
</div>
@endsection
