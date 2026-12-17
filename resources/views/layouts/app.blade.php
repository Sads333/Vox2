<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <link rel="icon" href="{{ asset('images/vox.png') }}" type="image/png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'VOX' }} — VOX</title>
    @vite(['resources/css/app.css', 'resources/css/proposal-follow.css', 'resources/js/app.js'])
</head>
<body class="app-shell vox-app-shell">
    {{ $slot }}
</body>
</html>
