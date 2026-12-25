<!doctype html>
<html lang="{{ \Bfsgradar\Widerrufsbutton\Texte::sprache() }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') – {{ config('widerruf.shop') }}</title>
</head>
<body style="margin:0;background:#fff">
<main style="padding:1.5rem">@yield(config('widerruf.section'))</main>
</body>
</html>
