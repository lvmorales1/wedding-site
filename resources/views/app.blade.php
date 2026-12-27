<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @php($previewTitle = config('wedding.couple').' · '.\Illuminate\Support\Carbon::parse(config('wedding.date'))->locale('pt_BR')->translatedFormat('j \d\e F \d\e Y'))
        @php($previewDescription = 'Festa de casamento em '.config('wedding.city').'. Programação, local, cardápio, dress code e lista de presentes.')
        <meta name="description" content="{{ $previewDescription }}">
        <meta property="og:type" content="website">
        <meta property="og:locale" content="pt_BR">
        <meta property="og:site_name" content="{{ config('wedding.couple') }}">
        <meta property="og:title" content="{{ $previewTitle }}">
        <meta property="og:description" content="{{ $previewDescription }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('og.jpg') }}">
        <meta property="og:image:type" content="image/jpeg">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta name="twitter:card" content="summary_large_image">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @inertiaHead
    </head>
    <body>
        @inertia
    </body>
</html>
